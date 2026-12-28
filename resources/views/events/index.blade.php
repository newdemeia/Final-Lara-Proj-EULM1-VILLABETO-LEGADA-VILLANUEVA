<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">Events</h1>
            <p class="mt-2 text-sm text-gray-500">{{ auth()->user()->isAdmin() ? 'Events of every organization, with attendance.' : 'Your organization’s approved events and their attendance.' }}</p>
        </div>

        @include('event-proposals._flash')

        <form method="GET" class="flex flex-wrap gap-3 rounded-xl bg-white shadow-sm ring-1 ring-gray-200 p-4">
            @if (auth()->user()->isAdmin())
                <select name="org_id" aria-label="Organization" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600" >
                    <option value="">All organizations</option>
                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->org_id }}" @selected((string) request('org_id') === (string) $organization->org_id)>{{ $organization->org_name }}</option>
                    @endforeach
                </select>
            @endif
            <select name="status" aria-label="Status" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                <option value="">All statuses</option>
                @foreach (\App\Models\Event::STATUSES as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Apply filters</button>
        </form>

        <section class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr><th class="px-5 py-3">Event</th><th class="px-5 py-3">Organization</th><th class="px-5 py-3">Schedule</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Present / Late / Excused / Absent</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($events as $event)
                        <tr>
                            <td class="px-5 py-4"><a class="font-semibold text-green-900 hover:underline" href="{{ route('events.show', $event) }}">{{ $event->title }}</a><div class="text-xs text-gray-500">{{ $event->venue }}</div></td>
                            <td class="px-5 py-4">{{ $event->organization?->org_name }}</td>
                            <td class="whitespace-nowrap px-5 py-4">{{ $event->start_at->format('M d, Y g:i A') }}</td>
                            <td class="px-5 py-4">{{ ucfirst($event->status) }}</td>
                            <td class="px-5 py-4">{{ $event->present_count }} / {{ $event->late_count }} / {{ $event->excused_count }} / {{ $event->absent_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-gray-500">No events yet. They appear when a proposal is approved.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-4">{{ $events->links() }}</div>
        </section>
    </div>
</x-app-layout>
