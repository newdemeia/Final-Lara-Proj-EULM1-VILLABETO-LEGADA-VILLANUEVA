<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Event Proposal
            </h2>

            <a href="{{ route('event-proposals.show', $proposal) }}"
               class="text-sm text-gray-600 hover:text-gray-900">
                Back to Proposal
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <h3 class="mb-2 text-lg font-semibold text-gray-900">
                Update Proposal Details
            </h3>

            <p class="mb-6 text-sm text-gray-600">
                Edit your proposal details and save your changes.
            </p>

            @include('event-proposals._flash')

            @include('event-proposals._form', [
                'proposal' => $proposal,
                'buttonLabel' => 'Save Changes',
            ])
        </div>
    </div>
</x-app-layout>
