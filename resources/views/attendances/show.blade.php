<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-green-900">
                    Attendance Details
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    View the complete attendance record.
                </p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('attendances.edit', $attendance->attendance_id) }}"
                   class="rounded-lg bg-green-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-900">
                    Edit Record
                </a>

                <a href="{{ route('attendances.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Back
                </a>
            </div>
        </div>

        {{-- Attendance Information --}}
        <section class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

            <div class="border-b border-gray-200 px-6 py-4">
                <h2 class="font-bold text-gray-900">Student Information</h2>
            </div>

            <div class="grid gap-6 p-6 sm:grid-cols-2">

                <div>
                    <p class="text-sm text-gray-500">Attendee Name</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->attendee_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Student Number</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->student_no }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Event</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->event?->title ?? 'Unavailable' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Venue</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->event?->venue ?? 'Unavailable' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Recorded By</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->recorder?->display_name ?? 'Unavailable' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Attendance Status</p>
                    <p class="mt-1">
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Time In</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->time_in?->format('M d, Y h:i A') ?? 'Not recorded' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Time Out</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->time_out?->format('M d, Y h:i A') ?? 'Not recorded' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Date Created</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->created_at?->format('M d, Y h:i A') ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Last Updated</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $attendance->updated_at?->format('M d, Y h:i A') ?? '—' }}
                    </p>
                </div>

            </div>
        </section>

    </div>
</x-app-layout>
