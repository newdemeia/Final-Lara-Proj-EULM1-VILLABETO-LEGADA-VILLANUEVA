<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-green-900">
                    Attendance Records
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Manage and monitor student attendance for organization events.
                </p>
            </div>

            <a href="{{ route('attendances.create') }}"
               class="rounded-lg bg-green-800 px-4 py-3 text-sm font-semibold text-white hover:bg-green-900">
                + Record Attendance
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-100 p-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" class="flex flex-wrap gap-3 rounded-xl bg-white shadow-sm ring-1 ring-gray-200 p-4">
            @if (auth()->user()->isAdmin())
                <select name="org_id" aria-label="Organization" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600" >
                    <option value="">All organizations</option>
                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->org_id }}" @selected((string) request('org_id') === (string) $organization->org_id)>{{ $organization->org_name }}</option>
                    @endforeach
                </select>
            @endif
            <select name="event_id" aria-label="Event" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                <option value="">All events</option>
                @foreach ($events as $event)
                    <option value="{{ $event->event_id }}" @selected((string) request('event_id') === (string) $event->event_id)>{{ $event->title }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Apply filters</button>
        </form>

        {{-- Attendance Table --}}
        <section class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-bold text-gray-900">Attendance Records</h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $attendances->total() }} attendance record(s) found
                </p>
            </div>

            @if ($attendances->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">

                        <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-5 py-3">Attendee</th>
                                <th class="px-5 py-3">Event</th>
                                <th class="px-5 py-3">Recorded By</th>
                                <th class="px-5 py-3">Time In</th>
                                <th class="px-5 py-3">Time Out</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($attendances as $attendance)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-5 py-4">
                                        <div class="font-semibold text-gray-900">
                                            {{ $attendance->attendee_name }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            {{ $attendance->student_no }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-gray-700">
                                        {{ $attendance->event?->title ?? 'Unavailable' }}
                                    </td>

                                    <td class="px-5 py-4 text-gray-700">
                                        {{ $attendance->recorder?->display_name ?? 'Unavailable' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-gray-700">
                                        {{ $attendance->time_in?->format('M d, Y h:i A') ?? '—' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-gray-700">
                                        {{ $attendance->time_out?->format('M d, Y h:i A') ?? '—' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center justify-end gap-3">

                                            <a href="{{ route('attendances.show', $attendance->attendance_id) }}"
                                               class="font-semibold text-green-800 hover:underline">
                                                View
                                            </a>

                                            <a href="{{ route('attendances.edit', $attendance->attendance_id) }}"
                                               class="font-semibold text-gray-700 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('attendances.destroy', $attendance->attendance_id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this attendance record?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="font-semibold text-red-600 hover:underline">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $attendances->links() }}
                </div>

            @else
                <div class="px-5 py-12 text-center">
                    <p class="font-semibold text-gray-900">
                        No attendance records found
                    </p>
                    <p class="mt-2 text-sm text-gray-500">
                        Start by recording attendance for an organization event.
                    </p>
                    <a href="{{ route('attendances.create') }}"
                       class="mt-4 inline-block font-semibold text-green-800 hover:underline">
                        Record attendance
                    </a>
                </div>
            @endif

        </section>
    </div>
</x-app-layout>
