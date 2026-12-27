<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventProposalRequest;
use App\Http\Requests\ReviewEventProposalRequest;
use App\Models\Event;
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

        $user = $request->user();

        abort_unless(
            $user->isAdmin() || $user->org_id !== null,
            403,
            'Your account is not assigned to an organization.'
        );

        $proposals = EventProposal::query()
            ->with('organization')
            ->withExists('event')
            ->when(!$user->isAdmin(), fn ($query) => $query->where('org_id', $user->org_id))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%")
                        ->orWhereHas('organization', fn ($org) => $org->where('org_name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when(
                $user->isAdmin() ? ($filters['org_id'] ?? null) : null,
                fn ($query, $orgId) => $query->where('org_id', $orgId)
            )
            ->orderByDesc('proposal_id')
            ->paginate(10)
            ->withQueryString();

        $organizations = $this->organizations($user->isAdmin() ? null : (int) $user->org_id);

        return view('event-proposals.index', compact('proposals', 'organizations'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user->isAdmin() || $user->org_id !== null,
            403,
            'Your account is not assigned to an organization.'
        );

        return view('event-proposals.create', [
            'proposal' => new EventProposal(),
            'organizations' => $this->organizations(
                $user->isAdmin() ? null : (int) $user->org_id
            ),
        ]);
    }

    public function store(EventProposalRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $data['org_id'] = $user->isAdmin()
            ? $data['org_id']
            : $user->org_id;

        $proposal = EventProposal::create([
            ...$data,
            'status' => EventProposal::PENDING,
        ]);

        return redirect()->route('event-proposals.show', $proposal)
            ->with('success', 'Event proposal submitted successfully.');
    }

    public function show(Request $request, EventProposal $eventProposal): View
    {
        $this->ensureCanAccess($request, $eventProposal);

        $proposal = $eventProposal
            ->load(['organization', 'reviewer', 'event'])
            ->loadExists('event');

        return view('event-proposals.show', compact('proposal'));
    }

    public function edit(Request $request, EventProposal $eventProposal): View
    {
        $this->ensureCanAccess($request, $eventProposal);
        $this->ensureEditable($eventProposal);

        $user = $request->user();

        return view('event-proposals.edit', [
            'proposal' => $eventProposal,
            'organizations' => $this->organizations(
                $user->isAdmin() ? null : (int) $user->org_id
            ),
        ]);
    }

    public function update(
        EventProposalRequest $request,
        EventProposal $eventProposal
    ): RedirectResponse {
        $user = $request->user();

        DB::transaction(function () use ($request, $eventProposal, $user) {
            $proposal = EventProposal::query()
                ->lockForUpdate()
                ->findOrFail($eventProposal->getKey());

            $this->ensureCanAccess($request, $proposal);
            $this->ensureEditable($proposal);

            $data = $request->validated();
            $data['org_id'] = $user->isAdmin()
                ? $data['org_id']
                : $user->org_id;

            $proposal->update([
                ...$data,
                'status' => EventProposal::PENDING,
                'reviewed_by' => null,
                'remarks' => null,
                'reviewed_at' => null,
            ]);
        });

        return redirect()->route('event-proposals.show', $eventProposal)
            ->with('success', 'Event proposal updated and ready for review.');
    }

    public function review(
        ReviewEventProposalRequest $request,
        EventProposal $eventProposal
    ): RedirectResponse {
        $reviewer = LcoAdmin::where('username', $request->user()->email)->first();

        if (!$reviewer) {
            return back()->with(
                'error',
                'Your administrator account is not linked to an LCO administrator.'
            );
        }

        $updated = DB::transaction(function () use ($eventProposal, $request, $reviewer) {
            $proposal = EventProposal::query()
                ->lockForUpdate()
                ->findOrFail($eventProposal->getKey());

            if (
                $proposal->status !== EventProposal::PENDING
                || $proposal->event()->exists()
            ) {
                return false;
            }

            $proposal->update([
                'status' => $request->validated('status'),
                'remarks' => $request->validated('remarks'),
                'reviewed_by' => $reviewer->admin_id,
                'reviewed_at' => now(),
            ]);

            if ($proposal->status === EventProposal::APPROVED) {
                Event::createFromProposal(
                    $proposal,
                    $request->validated('start_time'),
                    $request->validated('end_time')
                );
            }

            return true;
        });

        return redirect()->route('event-proposals.show', $eventProposal)
            ->with(
                $updated ? 'success' : 'error',
                $updated
                    ? 'Proposal review saved successfully.'
                    : 'Only pending proposals without a linked event may be reviewed.'
            );
    }

    /** For proposals approved before events were created automatically. */
    public function schedule(EventProposal $eventProposal): RedirectResponse
    {
        $event = DB::transaction(function () use ($eventProposal) {
            $proposal = EventProposal::query()->lockForUpdate()->findOrFail($eventProposal->getKey());

            if ($proposal->status !== EventProposal::APPROVED || $proposal->event()->exists()) {
                return null;
            }

            return Event::createFromProposal($proposal);
        });

        return $event
            ? redirect()->route('events.edit', $event)->with('success', 'Event created. Check the schedule below.')
            : back()->with('error', 'Only approved proposals without an event can be scheduled.');
    }

    public function destroy(EventProposal $eventProposal): RedirectResponse
    {
        if ($eventProposal->event()->exists()) {
            return back()->with(
                'error',
                'A proposal linked to an event cannot be deleted.'
            );
        }

        try {
            $eventProposal->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with(
                'error',
                'This proposal cannot be deleted because it has related records.'
            );
        }

        return redirect()->route('event-proposals.index')
            ->with('success', 'Event proposal deleted successfully.');
    }

    private function ensureCanAccess(
        Request $request,
        EventProposal $proposal
    ): void {
        $user = $request->user();

        abort_unless(
            $user->isAdmin()
                || (
                    $user->org_id !== null
                    && (int) $user->org_id === (int) $proposal->org_id
                ),
            403,
            'You do not have permission to access this organization proposal.'
        );
    }

    private function ensureEditable(EventProposal $proposal): void
    {
        abort_unless(
            in_array(
                $proposal->status,
                [EventProposal::PENDING, EventProposal::REJECTED],
                true
            ) && !$proposal->event()->exists(),
            403,
            'Only pending or rejected proposals without a linked event may be edited.'
        );
    }

    private function organizations(?int $orgId = null)
    {
        return Organization::query()
            ->when($orgId !== null, fn ($query) => $query->where('org_id', $orgId))
            ->orderBy('org_name')
            ->get(['org_id', 'org_name', 'status']);
    }
}
