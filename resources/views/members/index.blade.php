<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-green-900">Members</h1>
            <p class="mt-2 text-sm text-gray-500">{{ auth()->user()->isAdmin() ? 'Member lists of all organizations.' : 'Your organization’s member list.' }}</p>
        </div>

        @include('event-proposals._flash')

        <form method="POST" action="{{ route('members.store') }}" class="flex flex-wrap gap-3 rounded-xl bg-white shadow-sm ring-1 ring-gray-200 p-4">
            @csrf
            @if (auth()->user()->isAdmin())
                <select name="org_id" required aria-label="Organization" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">Choose organization</option>
                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->org_id }}" @selected((string) old('org_id', request('org_id')) === (string) $organization->org_id)>{{ $organization->org_name }}</option>
                    @endforeach
                </select>
            @endif
            <input name="student_no" required maxlength="255" value="{{ old('student_no') }}" placeholder="Student number" aria-label="Student number" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            <input name="full_name" required maxlength="255" value="{{ old('full_name') }}" placeholder="Full name" aria-label="Full name" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            <button class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Add member</button>
        </form>

        @if (auth()->user()->isAdmin())
            <form method="GET" class="flex flex-wrap gap-3">
                <select name="org_id" aria-label="Organization" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600" >
                    <option value="">All organizations</option>
                    @foreach ($organizations as $organization)
                        <option value="{{ $organization->org_id }}" @selected((string) request('org_id') === (string) $organization->org_id)>{{ $organization->org_name }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Filter</button>
            </form>
        @endif

        <section class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
            <p class="px-5 py-3 text-sm text-gray-500">{{ $members->total() }} member(s)</p>
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Student no.</th><th class="px-5 py-3">Organization</th><th class="px-5 py-3"></th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($members as $member)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $member->full_name }}</td>
                            <td class="px-5 py-3">{{ $member->student_no }}</td>
                            <td class="px-5 py-3">{{ $member->organization?->org_name }}</td>
                            <td class="px-5 py-3 text-right">
                                <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('Remove this member?');">
                                    @csrf @method('DELETE')
                                    <button class="font-semibold text-red-600 hover:underline">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-gray-500">No members yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-4">{{ $members->links() }}</div>
        </section>
    </div>
</x-app-layout>
