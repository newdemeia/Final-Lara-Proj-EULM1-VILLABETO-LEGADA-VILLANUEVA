
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Organization Management
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Manage school organizations and their approval status.
                </p>
            </div>

            <a href="{{ route('organizations.create') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + Add Organization
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-semibold">Please check the following:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <form method="GET" action="{{ route('organizations.index') }}"
                      class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="sm:col-span-2">
                        <label for="search" class="mb-1 block text-sm font-medium text-gray-700">
                            Search organizations
                        </label>
                        <input
                            id="search"
                            name="search"
                            type="text"
                            value="{{ request('search') }}"
                            placeholder="Enter organization name or description"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                            Filter by status
                        </label>
                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">All statuses</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                        </select>
                    </div>

                    <div class="flex gap-2 sm:col-span-3">
                        <button type="submit"
                                class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                            Search
                        </button>

                        <a href="{{ route('organizations.index') }}"
                           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Clear filters
                        </a>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="font-semibold text-gray-900">Organizations</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $organizations->total() }} organization(s) found
                    </p>
                </div>

                @if ($organizations->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Organization
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Status
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Officers / Events
                                    </th>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Created
                                    </th>
                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach ($organizations as $organization)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-5 py-4">
                                            <div class="font-medium text-gray-900">
                                                {{ $organization->org_name }}
                                            </div>
                                            <div class="mt-1 max-w-sm text-sm text-gray-500">
                                                {{ \Illuminate\Support\Str::limit($organization->description ?: 'No description provided.', 90) }}
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4">
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'bg-amber-100 text-amber-800',
                                                    'approved' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800',
                                                ];
                                            @endphp

                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$organization->status] ?? 'bg-gray-100 text-gray-700' }}">
                                                {{ ucfirst($organization->status) }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ $organization->officers_count }} officers
                                            <div class="mt-1 text-gray-400">
                                                {{ $organization->events_count }} events
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                            {{ $organization->created_at?->format('M d, Y') ?? '—' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-right text-sm">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('organizations.show', $organization) }}"
                                                   class="font-medium text-indigo-600 hover:text-indigo-800">
                                                    View
                                                </a>

                                                <a href="{{ route('organizations.edit', $organization) }}"
                                                   class="font-medium text-gray-700 hover:text-gray-900">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('organizations.destroy', $organization) }}"
                                                      onsubmit="return confirm('Are you sure you want to delete this organization?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="font-medium text-red-600 hover:text-red-800">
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

                    <div class="border-t border-gray-200 px-5 py-4">
                        {{ $organizations->links() }}
                    </div>
                @else
                    <div class="px-5 py-12 text-center">
                        <h4 class="font-semibold text-gray-900">No organizations found</h4>
                        <p class="mt-2 text-sm text-gray-500">
                            Add an organization or try changing your search filters.
                        </p>
                        <a href="{{ route('organizations.create') }}"
                           class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Add your first organization
                        </a>
                    </div>
                @endif
            </div>

            <div>
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-medium text-gray-600 hover:text-gray-900">
                    ← Back to dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
