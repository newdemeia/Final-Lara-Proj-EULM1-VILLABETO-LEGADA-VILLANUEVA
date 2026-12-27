
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Organization</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Update Organization Information
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Editing: {{ $organization->org_name }}
                    </p>
                </div>

                <form method="POST" action="{{ route('organizations.update', $organization) }}">
                    @csrf
                    @method('PUT')

                    @include('organizations._form', [
                        'organization' => $organization,
                        'submitLabel' => 'Save Changes'
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
