<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('event-proposals.show', $proposal) }}" class="text-sm font-semibold text-green-800 hover:underline">← Back to proposal</a>
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">Edit Event Proposal</h1>
            <p class="mt-2 text-sm text-gray-500">Update the event information and submit it for review.</p>
        </div>
        @include('event-proposals._flash')
        <form method="POST" action="{{ route('event-proposals.update', $proposal) }}" class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
            @csrf
            @method('PUT')
            @include('event-proposals._form', ['buttonLabel' => 'Save changes'])
        </form>
    </div>
</x-app-layout>
