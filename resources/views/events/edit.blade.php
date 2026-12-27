<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">Edit Event</h1>
            <p class="mt-2 text-sm text-gray-500">{{ $event->organization?->org_name }}</p>
        </div>

        @include('event-proposals._flash')

        <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-4 rounded-xl bg-white shadow-sm ring-1 ring-gray-200 p-6">
            @csrf @method('PUT')
            <label class="block text-sm font-semibold text-gray-700">Title
                <input type="text" name="title" required value="{{ old('title', $event->title) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </label>
            <label class="block text-sm font-semibold text-gray-700">Venue
                <input type="text" name="venue" required value="{{ old('venue', $event->venue) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </label>
            <label class="block text-sm font-semibold text-gray-700">Starts
                <input type="datetime-local" name="start_at" required value="{{ old('start_at', $event->start_at->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </label>
            <label class="block text-sm font-semibold text-gray-700">Ends
                <input type="datetime-local" name="end_at" required value="{{ old('end_at', $event->end_at->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </label>
            <label class="block text-sm font-semibold text-gray-700">Status
                <select name="status" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    @foreach (\App\Models\Event::STATUSES as $status)
                        <option value="{{ $status }}" @selected(old('status', $event->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Save event</button>
            <a href="{{ route('events.show', $event) }}" class="ml-3 text-sm font-semibold text-gray-600">Cancel</a>
        </form>
    </div>
</x-app-layout>
