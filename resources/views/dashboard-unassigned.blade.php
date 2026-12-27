<x-app-layout>
    <div class="mx-auto max-w-2xl rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-200">
        <h1 class="text-2xl font-bold text-green-900">Waiting for organization assignment</h1>
        <p class="mt-3 text-sm text-gray-600">
            Your account ({{ auth()->user()->email }}) is not linked to an organization yet.
            Ask the LCO Administrator to assign it, then reload this page.
        </p>
    </div>
</x-app-layout>
