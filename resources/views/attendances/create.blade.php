<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">
                Record Attendance
            </h2>

            <a href="{{ route('attendances.index') }}"
               class="text-sm text-gray-600 hover:text-gray-900">
                Back to Attendance Records
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <h3 class="mb-2 text-lg font-semibold text-gray-900">
                New Attendance Record
            </h3>

            <p class="mb-6 text-sm text-gray-600">
                Select an event and enter the student's attendance details.
            </p>

            @include('event-proposals._flash')

            @include('attendances._form', [
                'events' => $events,
            ])
        </div>
    </div>
</x-app-layout>
