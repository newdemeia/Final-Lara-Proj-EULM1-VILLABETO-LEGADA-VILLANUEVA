<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-green-900">Event Proposals</h1>
                <p class="mt-2 text-sm text-gray-500">Submit, track, and review proposed organization activities.</p>
            </div>
            <a href="{{ route('event-proposals.create') }}"
               class="rounded-lg bg-green-800 px-4 py-3 text-sm font-semibold text-white hover:bg-green-900">+ New proposal</a>
        </div>

        @include('event-proposals._flash')

        <form method="GET" action="{{ route('event-proposals.index') }}"
              class="grid grid-cols-1 gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200 md:grid-cols-3">
            <div>
                <label for="search" class="mb-1 block text-sm font-semibold text-gray-700">Search</label>
                <input name="search" id="search" value="{{ request('search') }}" maxlength="255"
                       placeholder="Title, venue, or organization"
                       class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </div>
            @if (auth()->user()->isAdmin())
            <div>
                <label for="org_id" class="mb-1 block text-sm font-semibold text-gray-700">Organization</label>
                <select name="org_id" id="org_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">All organizations</option>
                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->org_id }}" @selected((string) request('org_id') === (string) $organization->org_id)>
                            {{ $organization->org_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div>
                <label for="status" class="mb-1 block text-sm font-semibold text-gray-700">Status</label>
                <select name="status" id="status" class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\EventProposal::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-2 md:col-span-3">
                <button type="submit" class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Apply filters</button>
                <a href="{{ route('event-proposals.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">Clear</a>
            </div>
        </form>

        <section class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200" aria-labelledby="proposal-list-title">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 id="proposal-list-title" class="font-bold text-gray-900">Proposal records</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $proposals->total() }} proposal(s) found</p>
            </div>
            @if ($proposals->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3">Proposal</th>
                                <th scope="col" class="px-5 py-3">Organization</th>
                                <th scope="col" class="px-5 py-3">Proposed date</th>
                                <th scope="col" class="px-5 py-3">Status</th>
                                <th scope="col" class="px-5 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($proposals as $proposal)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <a href="{{ route('event-proposals.show', $proposal) }}" class="font-semibold text-green-900 hover:underline">{{ $proposal->title }}</a>
                                        <div class="mt-1 text-xs text-gray-500">{{ $proposal->venue }}</div>
                                    </td>
                                    <td class="px-5 py-4 text-gray-700">{{ $proposal->organization?->org_name ?? 'Unavailable' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-700">{{ $proposal->proposed_date->format('M d, Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">@include('event-proposals._status', ['status' => $proposal->status])</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center justify-end gap-3">
                                            <a class="font-semibold text-green-800 hover:underline" href="{{ route('event-proposals.show', $proposal) }}">View</a>
                                            @if (in_array($proposal->status, ['pending', 'rejected']) && !$proposal->event_exists)
                                                <a class="font-semibold text-gray-700 hover:underline" href="{{ route('event-proposals.edit', $proposal) }}">Edit</a>
                                            @endif
                                            @include('event-proposals._delete')
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-200 px-5 py-4">{{ $proposals->links() }}</div>
            @else
                <div class="px-5 py-12 text-center">
                    <p class="font-semibold text-gray-900">No proposals found</p>
                    <p class="mt-2 text-sm text-gray-500">Change your filters or submit a new event proposal.</p>
                    <a class="mt-4 inline-block font-semibold text-green-800 hover:underline" href="{{ route('event-proposals.create') }}">Create proposal</a>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
