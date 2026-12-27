<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">{{ $event->title }}</h1>
            <p class="mt-2 text-sm text-gray-500">{{ $event->organization?->org_name }}</p>
        </div>

        @include('event-proposals._flash')

        <section class="grid gap-5 rounded-xl bg-white shadow-sm ring-1 ring-gray-200 p-6 sm:grid-cols-3">
            <div><p class="text-sm text-gray-500">Venue</p><p class="font-semibold">{{ $event->venue }}</p></div>
            <div><p class="text-sm text-gray-500">Schedule</p><p class="font-semibold">{{ $event->start_at->format('M d, Y g:i A') }} – {{ $event->end_at->format('M d, Y g:i A') }}</p></div>
            <div><p class="text-sm text-gray-500">Status</p><p class="font-semibold">{{ ucfirst($event->status) }}</p></div>
            @foreach (['present', 'late', 'excused', 'absent'] as $status)
                <div><p class="text-sm text-gray-500">{{ ucfirst($status) }}</p><p class="text-2xl font-bold">{{ $event->{$status.'_count'} }}</p></div>
            @endforeach
        </section>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('events.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold">← All events</a>
            @if (Route::has('attendances.index'))
                <a href="{{ route('attendances.index', ['event_id' => $event->event_id]) }}" class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Manage attendance</a>
            @endif
            @if (auth()->user()->isAdmin())
                <a href="{{ route('events.edit', $event) }}" class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Edit event</a>
                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event?');">
                    @csrf @method('DELETE')
                    <button class="rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-700">Delete</button>
                </form>
            @endif
        </div>

        <section class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="px-5 py-3">Attendee</th><th class="px-5 py-3">Student no.</th><th class="px-5 py-3">Status</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($attendances as $attendance)
                        <tr><td class="px-5 py-3">{{ $attendance->attendee_name }}</td><td class="px-5 py-3">{{ $attendance->student_no }}</td><td class="px-5 py-3">{{ ucfirst($attendance->status) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-8 text-center text-gray-500">No attendance recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-4">{{ $attendances->links() }}</div>
        </section>
    </div>
</x-app-layout>
