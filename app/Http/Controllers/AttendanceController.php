<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\OrgAccount;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = $request->validate([
            'event_id' => ['nullable', 'integer'],
            'org_id' => ['nullable', 'integer'],
        ]);

        $attendances = Attendance::query()->visibleTo($user)
            ->with(['event.organization', 'recorder'])
            ->when($filters['event_id'] ?? null, fn ($query, $id) => $query->where('event_id', $id))
            ->when(
                $user->isAdmin() ? ($filters['org_id'] ?? null) : null,
                fn ($query, $id) => $query->whereHas('event', fn ($event) => $event->where('org_id', $id))
            )
            ->orderByDesc('attendance_id')
            ->paginate(10)
            ->withQueryString();

        return view('attendances.index', [
            'attendances' => $attendances,
            'events' => Event::visibleTo($user)->orderByDesc('start_at')->get(),
            'organizations' => $user->isAdmin() ? Organization::orderBy('org_name')->get() : collect(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('attendances.create', ['events' => $this->selectableEvents($request)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $event = Event::findOrFail($data['event_id']);

        Attendance::create([
            ...$data,
            'recorded_by' => OrgAccount::forRecorder($request->user(), $event->org_id)->account_id,
        ]);

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    public function show(Request $request, string $id): View
    {
        $attendance = $this->findAccessible($request, $id);

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Request $request, string $id): View
    {
        $attendance = $this->findAccessible($request, $id);

        return view('attendances.edit', [
            'attendance' => $attendance,
            'events' => $this->selectableEvents($request, $attendance->event_id),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $attendance = $this->findAccessible($request, $id);
        $data = $this->validated($request, $attendance);
        $event = Event::findOrFail($data['event_id']);

        // The original recorder stays, unless the record moves to another organization.
        if ((int) $event->org_id !== (int) $attendance->event->org_id) {
            $data['recorded_by'] = OrgAccount::forRecorder($request->user(), $event->org_id)->account_id;
        }

        $attendance->update($data);

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $this->findAccessible($request, $id)->delete();

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }

    private function findAccessible(Request $request, string $id): Attendance
    {
        $attendance = Attendance::with(['event', 'recorder'])->findOrFail($id);

        abort_unless(
            $request->user()->canAccessOrganization($attendance->event?->org_id),
            403,
            'You do not have permission to access this attendance record.'
        );

        return $attendance;
    }

    /** Cancelled events take no new attendance. */
    private function selectableEvents(Request $request, ?int $currentId = null)
    {
        return Event::visibleTo($request->user())
            ->where(fn ($query) => $query->where('status', '!=', 'cancelled')->orWhere('event_id', $currentId))
            ->orderByDesc('start_at')
            ->get();
    }

    private function validated(Request $request, ?Attendance $attendance = null): array
    {
        $allowed = $this->selectableEvents($request, $attendance?->event_id)->modelKeys();

        return $request->validate([
            'event_id' => ['required', 'integer', Rule::in($allowed)],
            'student_no' => [
                'required', 'string', 'max:255',
                Rule::unique('attendances', 'student_no')
                    ->where('event_id', $request->input('event_id'))
                    ->ignore($attendance?->attendance_id, 'attendance_id'),
            ],
            'attendee_name' => ['required', 'string', 'max:255'],
            'time_in' => ['nullable', 'date'],
            'time_out' => ['nullable', 'date', 'after_or_equal:time_in'],
            'status' => ['required', Rule::in(Attendance::STATUSES)],
        ], [
            'student_no.unique' => 'This student already has an attendance record for this event.',
            'event_id.in' => 'Choose one of the events available to you.',
        ]);
    }
}
