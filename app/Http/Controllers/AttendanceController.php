<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $attendances = Attendance::with(['event', 'recorder'])
            ->orderByDesc('attendance_id')
            ->paginate(10);

        return view('attendances.index', compact('attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $events = \App\Models\Event::orderByDesc('event_id')->get();

        $accounts = \App\Models\OrgAccount::where('is_active', true)
            ->orderBy('username')
            ->get();

        return view('attendances.create', compact('events', 'accounts'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,event_id'],
            'recorded_by' => ['required', 'exists:org_accounts,account_id'],
            'student_no' => ['required', 'string', 'max:255'],
            'attendee_name' => ['required', 'string', 'max:255'],
            'time_in' => ['nullable', 'date'],
            'time_out' => ['nullable', 'date', 'after_or_equal:time_in'],
            'status' => ['required', 'in:present,absent,late,excused'],
        ]);

        Attendance::create($validated);

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $attendance = Attendance::with(['event', 'recorder'])
            ->findOrFail($id);

        return view('attendances.show', compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $attendance = Attendance::findOrFail($id);

        $events = \App\Models\Event::orderByDesc('event_id')->get();

        $accounts = \App\Models\OrgAccount::where('is_active', true)
            ->orderBy('username')
            ->get();

        return view('attendances.edit', compact(
            'attendance',
            'events',
            'accounts'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): \Illuminate\Http\RedirectResponse
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,event_id'],
            'recorded_by' => ['required', 'exists:org_accounts,account_id'],
            'student_no' => ['required', 'string', 'max:255'],
            'attendee_name' => ['required', 'string', 'max:255'],
            'time_in' => ['nullable', 'date'],
            'time_out' => ['nullable', 'date', 'after_or_equal:time_in'],
            'status' => ['required', 'in:present,absent,late,excused'],
        ]);

        $attendance->update($validated);

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): \Illuminate\Http\RedirectResponse
    {
        $attendance = Attendance::findOrFail($id);

        $attendance->delete();

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }
}