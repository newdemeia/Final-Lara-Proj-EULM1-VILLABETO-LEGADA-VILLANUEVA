<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit Attendance Record
            </h2>

            <a href="{{ route('attendances.show', $attendance->attendance_id) }}"
               class="text-sm font-medium text-gray-600 hover:text-gray-900">
                Back to Attendance Details
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900">
                    Update Student Attendance
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    Update the attendance information below and save your changes.
                </p>
            </div>

            @include('event-proposals._flash')

            @include('attendances._form', [
                'attendance' => $attendance,
                'events' => $events,
            ])
        </div>
    </div>
</x-app-layout>
