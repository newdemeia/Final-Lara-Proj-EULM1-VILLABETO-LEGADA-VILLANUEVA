
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">Organization Details</h2>

            <a href="{{ route('organizations.edit', $organization) }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Edit Organization
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
  <div>
                        <p class="text-sm font-medium text-gray-500">Organization name</p>
                        <h3 class="mt-1 text-2xl font-bold text-gray-900">
                            {{ $organization->org_name }}
                        </h3>
                    </div>
                        <h3 class="mt-1 text-2xl font-bold text-gray-900">
                            {{ $organization->org_name }}
                        </h3>
                    </div>

                    <span class="rounded-full px-3 py-1 text-sm font-semibold
                        {{ $organization->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $organization->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                        {{ $organization->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($organization->status) }}
                    </span>
                </div>

                <div class="mt-6 border-t border-gray-200 pt-6">
                    <p class="text-sm font-medium text-gray-500">Description</p>
                    <p class="mt-2 whitespace-pre-line text-gray-800">
                        {{ $organization->description ?: 'No description provided.' }}
                    </p>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 border-t border-gray-200 pt-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-500">LCO Administrator</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $organization->admin?->full_name ?? 'Not available' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Date Created</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $organization->created_at?->format('F d, Y h:i A') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Officer accounts</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $organization->users->pluck('name')->join(', ') ?: 'None assigned' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Members</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $organization->members_count }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Events</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $organization->events_count }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Proposals</p>
                        <p class="mt-1 font-medium text-gray-900">{{ $organization->event_proposals_count }}</p>
                    </div>

                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('organizations.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    ← Back to Organizations
                </a>

                <form method="POST"
                      action="{{ route('organizations.destroy', $organization) }}"
                      onsubmit="return confirm('Are you sure you want to delete this organization?');">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Delete Organization
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
