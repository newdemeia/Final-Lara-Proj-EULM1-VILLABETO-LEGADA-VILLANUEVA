<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- Page Header --}}
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">
                Record Attendance
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Add a student's attendance record for an organization event.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 p-4 text-sm text-red-700">
                <p class="font-semibold">Please correct the following errors:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Attendance Form --}}
        @include('attendances._form')

    </div>
</x-app-layout>