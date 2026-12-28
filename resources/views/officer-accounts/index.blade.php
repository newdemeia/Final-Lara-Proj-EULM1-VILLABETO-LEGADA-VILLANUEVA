<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">Officer Accounts</h1>
            <p class="mt-2 text-sm text-gray-500">Link each registered account to the organization it may access. Officers register first, then you assign them here.</p>
        </div>

        @include('event-proposals._flash')

        <section class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="px-5 py-3">Account</th><th class="px-5 py-3">Organization</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-5 py-3"><div class="font-semibold">{{ $user->name }}</div><div class="text-xs text-gray-500">{{ $user->email }}</div></td>
                            <td class="px-5 py-3">
                                <form method="POST" action="{{ route('officer-accounts.update', $user) }}" class="flex flex-wrap gap-2">
                                    @csrf @method('PATCH')
                                    <select name="org_id" aria-label="Organization for {{ $user->name }}" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                                        <option value="">Not assigned</option>
                                        @foreach ($organizations as $organization)
                                            <option value="{{ $organization->org_id }}" @selected($user->org_id == $organization->org_id)>{{ $organization->org_name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-5 py-10 text-center text-gray-500">No officer accounts have registered yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-4">{{ $users->links() }}</div>
        </section>
    </div>
</x-app-layout>
