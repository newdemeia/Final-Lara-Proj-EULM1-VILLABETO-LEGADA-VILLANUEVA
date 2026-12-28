<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $user->org_id !== null, 403,
            'Your account is not assigned to an organization.');

        $filters = $request->validate([
            'org_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(Event::STATUSES)],
        ]);

        $events = Event::visibleTo($user)
            ->with('organization')
            ->withCount($this->attendanceCounts())
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when(
                $user->isAdmin() ? ($filters['org_id'] ?? null) : null,
                fn ($query, $id) => $query->where('org_id', $id)
            )
            ->orderByDesc('start_at')
            ->paginate(10)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'organizations' => $user->isAdmin() ? Organization::orderBy('org_name')->get() : collect(),
        ]);
    }

    public function show(Request $request, Event $event): View
    {
        abort_unless(
            $request->user()->canAccessOrganization($event->org_id),
            403,
            'You do not have permission to access this organization event.'
        );

        return view('events.show', [
            'event' => $event->load('organization')->loadCount($this->attendanceCounts()),
            'attendances' => $event->attendances()->orderBy('attendee_name')->paginate(25),
        ]);
    }

    public function edit(Event $event): View
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $event->update($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'status' => ['required', Rule::in(Event::STATUSES)],
        ]));

        return redirect()->route('events.show', $event)->with('success', 'Event updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->attendances()->exists()) {
            return back()->with('error', 'This event has attendance records. Mark it cancelled instead.');
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }

    /** total_count plus one <status>_count per attendance status. */
    private function attendanceCounts(): array
    {
        return [
            'attendances as total_count',
            'attendances as present_count' => fn ($query) => $query->where('status', 'present'),
            'attendances as late_count' => fn ($query) => $query->where('status', 'late'),
            'attendances as excused_count' => fn ($query) => $query->where('status', 'excused'),
            'attendances as absent_count' => fn ($query) => $query->where('status', 'absent'),
        ];
    }
}
