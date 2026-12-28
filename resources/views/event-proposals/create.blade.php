<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">
                Submit Event Proposal
            </h2>

            <a href="{{ route('event-proposals.index') }}"
               class="text-sm text-gray-600 hover:text-gray-900">
                Back to Proposals
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <h3 class="mb-2 text-lg font-semibold text-gray-900">
                New Event Proposal
            </h3>

            <p class="mb-6 text-sm text-gray-600">
                Enter the proposed event details for review.
            </p>

            @include('event-proposals._flash')

            @include('event-proposals._form', [
                'buttonLabel' => 'Submit Proposal',
            ])
        </div>
    </div>
</x-app-layout>
