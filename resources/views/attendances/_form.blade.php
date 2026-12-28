<form action="{{ isset($attendance) ? route('attendances.update', $attendance->attendance_id) : route('attendances.store') }}"
      method="POST"
      class="space-y-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">

    @csrf

    @if (isset($attendance))
        @method('PUT')
    @endif

    {{-- Event --}}
    <div>
        <label for="event_id" class="mb-1 block text-sm font-semibold text-gray-700">
            Event
        </label>

        <select name="event_id" id="event_id" required
                class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            <option value="">Select an event</option>

            @foreach ($events as $event)
                <option value="{{ $event->event_id }}"
                    @selected((string) old('event_id', $attendance->event_id ?? '') === (string) $event->event_id)>
                    {{ $event->title }}
                </option>
            @endforeach
        </select>

        @error('event_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Recorded By --}}
    <div>
        <label for="recorded_by" class="mb-1 block text-sm font-semibold text-gray-700">
            Recorded By
        </label>

        <select name="recorded_by" id="recorded_by" required
                class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            <option value="">Select an account</option>

            @foreach ($accounts as $account)
                <option value="{{ $account->account_id }}"
                    @selected((string) old('recorded_by', $attendance->recorded_by ?? '') === (string) $account->account_id)>
                    {{ $account->username }}
                </option>
            @endforeach
        </select>

        @error('recorded_by')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Student Number --}}
    <div>
        <label for="student_no" class="mb-1 block text-sm font-semibold text-gray-700">
            Student Number
        </label>

        <input type="text" name="student_no" id="student_no"
               value="{{ old('student_no', $attendance->student_no ?? '') }}"
               maxlength="255" required
               class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

        @error('student_no')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Attendee Name --}}
    <div>
        <label for="attendee_name" class="mb-1 block text-sm font-semibold text-gray-700">
            Attendee Name
        </label>

        <input type="text" name="attendee_name" id="attendee_name"
               value="{{ old('attendee_name', $attendance->attendee_name ?? '') }}"
               maxlength="255" required
               class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

        @error('attendee_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Time In --}}
    <div>
        <label for="time_in" class="mb-1 block text-sm font-semibold text-gray-700">
            Time In
        </label>

        <input type="datetime-local" name="time_in" id="time_in"
               value="{{ old('time_in', isset($attendance->time_in) ? $attendance->time_in->format('Y-m-d\TH:i') : '') }}"
               class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

        @error('time_in')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Time Out --}}
    <div>
        <label for="time_out" class="mb-1 block text-sm font-semibold text-gray-700">
            Time Out
        </label>

        <input type="datetime-local" name="time_out" id="time_out"
               value="{{ old('time_out', isset($attendance->time_out) ? $attendance->time_out->format('Y-m-d\TH:i') : '') }}"
               class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

        @error('time_out')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Status --}}
    <div>
        <label for="status" class="mb-1 block text-sm font-semibold text-gray-700">
            Attendance Status
        </label>

        <select name="status" id="status" required
                class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            @foreach (['present', 'absent', 'late', 'excused'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $attendance->status ?? 'present') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Buttons --}}
    <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">
        <button type="submit"
                class="rounded-lg bg-green-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-900">
            {{ isset($attendance) ? 'Update Attendance' : 'Save Attendance' }}
        </button>

        <a href="{{ route('attendances.index') }}"
           class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
            Cancel
        </a>
    </div>

</form>