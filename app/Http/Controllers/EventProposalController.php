<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventProposalRequest;
use App\Http\Requests\ReviewEventProposalRequest;
use App\Models\EventProposal;
use App\Models\LcoAdmin;
use App\Models\Organization;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventProposalController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(EventProposal::STATUSES)],
            'org_id' => ['nullable', 'integer', 'exists:organizations,org_id'],
        ]);

        $proposals = EventProposal::query()
            ->with('organization')
            ->withExists('event')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%")
                        ->orWhereHas('organization', fn ($org) => $org->where('org_name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['org_id'] ?? null, fn ($query, $orgId) => $query->where('org_id', $orgId))
            ->orderByDesc('proposal_id')
            ->paginate(10)
            ->withQueryString();

        $organizations = $this->organizations();

        return view('event-proposals.index', compact('proposals', 'organizations'));
    }

    public function create(): View
    {
        return view('event-proposals.create', [
            'proposal' => new EventProposal(),
            'organizations' => $this->organizations(),
        ]);
    }

    public function store(EventProposalRequest $request): RedirectResponse
    {
        $proposal = EventProposal::create([
            ...$request->validated(),
            'status' => EventProposal::PENDING,
        ]);

        return redirect()->route('event-proposals.show', $proposal)
            ->with('success', 'Event proposal submitted successfully.');
    }

    public function show(EventProposal $eventProposal): View
    {
        $proposal = $eventProposal->load(['organization', 'reviewer'])->loadExists('event');

        return view('event-proposals.show', compact('proposal'));
    }

    public function edit(EventProposal $eventProposal): View
    {
        $this->ensureEditable($eventProposal);

        return view('event-proposals.edit', [
            'proposal' => $eventProposal,
            'organizations' => $this->organizations(),
        ]);
    }

    public function update(EventProposalRequest $request, EventProposal $eventProposal): RedirectResponse
    {
        DB::transaction(function () use ($request, $eventProposal) {
            $proposal = EventProposal::query()->lockForUpdate()->findOrFail($eventProposal->getKey());
            $this->ensureEditable($proposal);

            // Changes to a rejected proposal resubmit it for review.
            $proposal->update([
                ...$request->validated(),
                'status' => EventProposal::PENDING,
                'reviewed_by' => null,
                'remarks' => null,
                'reviewed_at' => null,
            ]);
        });

        return redirect()->route('event-proposals.show', $eventProposal)
            ->with('success', 'Event proposal updated and ready for review.');
    }

    public function review(ReviewEventProposalRequest $request, EventProposal $eventProposal): RedirectResponse
    {
        $reviewer = LcoAdmin::where('username', $request->user()->email)->first();

        if (!$reviewer) {
            return back()->with('error', 'Your administrator account is not linked to an LCO administrator.');
        }

        $updated = DB::transaction(function () use ($eventProposal, $request, $reviewer) {
            $proposal = EventProposal::query()->lockForUpdate()->findOrFail($eventProposal->getKey());

            if ($proposal->status !== EventProposal::PENDING || $proposal->event()->exists()) {
                return false;
            }

            $proposal->update([
                'status' => $request->validated('status'),
                'remarks' => $request->validated('remarks'),
                'reviewed_by' => $reviewer->admin_id,
                'reviewed_at' => now(),
            ]);

            return true;
        });

        return redirect()->route('event-proposals.show', $eventProposal)
            ->with($updated ? 'success' : 'error', $updated
                ? 'Proposal review saved successfully.'
                : 'Only pending proposals without a linked event may be reviewed.');
    }

    public function destroy(EventProposal $eventProposal): RedirectResponse
    {
        if ($eventProposal->event()->exists()) {
            return back()->with('error', 'A proposal linked to an event cannot be deleted.');
        }

        try {
            $eventProposal->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'This proposal cannot be deleted because it has related records.');
        }

        return redirect()->route('event-proposals.index')
            ->with('success', 'Event proposal deleted successfully.');
    }

    private function ensureEditable(EventProposal $proposal): void
    {
        abort_unless(
            in_array($proposal->status, [EventProposal::PENDING, EventProposal::REJECTED], true)
                && !$proposal->event()->exists(),
            403,
            'Only pending or rejected proposals without a linked event may be edited.'
        );
    }

    private function organizations()
    {
        return Organization::query()->orderBy('org_name')->get(['org_id', 'org_name', 'status']);
    }
}
