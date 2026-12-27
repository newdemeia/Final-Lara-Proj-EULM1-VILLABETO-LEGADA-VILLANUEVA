<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            OrgTrack Administrator Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-indigo-600">
                    ORGANIZATION MANAGEMENT SYSTEM
                </p>

                <h1 class="mt-2 text-2xl font-bold text-gray-900">
                    Welcome, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-2 text-gray-600">
                    Manage your organization's members, events, and attendance
                    records from one place.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Module 01</p>
                    <h3 class="mt-2 text-lg font-bold text-gray-900">
                        Members
                    </h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Manage organization member records.
                    </p>
                    <span class="mt-4 inline-block text-sm text-gray-400">
                        Coming next
                    </span>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Module 02</p>
                    <h3 class="mt-2 text-lg font-bold text-gray-900">
                        Events
                    </h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Create and manage organization events.
                    </p>
                    <span class="mt-4 inline-block text-sm text-gray-400">
                        Coming next
                    </span>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Module 03</p>
                    <h3 class="mt-2 text-lg font-bold text-gray-900">
                        Attendance
                    </h3>
                    <p class="mt-2 text-sm text-gray-600">
                        Record and review event attendance.
                    </p>
                    <span class="mt-4 inline-block text-sm text-gray-400">
                        Coming next
                    </span>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">
                    Administrator Access
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    You are signed in as
                    <strong>{{ auth()->user()->email }}</strong>.
                    Admin-only actions will be protected by server-side
                    authorization.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
