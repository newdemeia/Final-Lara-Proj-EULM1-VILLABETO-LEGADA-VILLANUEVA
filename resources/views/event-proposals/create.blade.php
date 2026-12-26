<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('event-proposals.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← Back to proposals</a>
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">New Event Proposal</h1>
            <p class="mt-2 text-sm text-gray-500">Submit an activity for administrator review.</p>
        </div>
        @include('event-proposals._flash')
        <form method="POST" action="{{ route('event-proposals.store') }}" class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
            @csrf
            @include('event-proposals._form', ['buttonLabel' => 'Submit proposal'])
        </form>
    </div>
</x-app-layout>
