<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $organizations = Organization::query()
            ->with('admin')
            ->withCount(['users as officers_count', 'events'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($q) use ($search) {
                    $q->where('org_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('organizations.index', compact('organizations'));
    }

    public function create(): View
    {
        return view('organizations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'org_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $admin = \App\Models\LcoAdmin::where(
            'username',
            $request->user()->email
        )->first();

        if (!$admin) {
            return back()
                ->withInput()
                ->withErrors([
                    'org_name' => 'No matching LCO administrator record was found. We need to link your Laravel admin account before creating organizations.',
                ]);
        }

        Organization::create([
            'org_name' => $validated['org_name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'admin_id' => $admin->admin_id,
        ]);

        return redirect()
            ->route('organizations.index')
            ->with('success', 'Organization created successfully.');
    }

    public function show(Organization $organization): View
    {
        $organization->load(['admin', 'users'])->loadCount(['members', 'events', 'eventProposals']);

        return view('organizations.show', compact('organization'));
    }

    public function edit(Organization $organization): View
    {
        return view('organizations.edit', compact('organization'));
    }

    public function update(
        Request $request,
        Organization $organization
    ): RedirectResponse {
        $validated = $request->validate([
            'org_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $organization->update($validated);

        return redirect()
            ->route('organizations.index')
            ->with('success', 'Organization updated successfully.');
    }

    public function destroy(Organization $organization): RedirectResponse
    {
        try {
            $organization->delete();
        } catch (QueryException $exception) {
            report($exception);

            return redirect()
                ->route('organizations.index')
                ->with('error', 'This organization cannot be deleted because it has related records.');
        }

        return redirect()
            ->route('organizations.index')
            ->with('success', 'Organization deleted successfully.');
    }
}
