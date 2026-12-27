<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('event-proposals.index') }}" class="text-sm font-semibold text-green-800 hover:underline">← Back to proposals</a>
        @include('event-proposals._flash')

        <article class="space-y-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-sm text-gray-500">Proposal #{{ $proposal->proposal_id }}</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-green-900">{{ $proposal->title }}</h1>
                </div>
                @include('event-proposals._status', ['status' => $proposal->status])
            </div>
            <dl class="grid grid-cols-1 gap-5 border-t border-gray-200 pt-6 sm:grid-cols-2">
                <div><dt class="text-sm text-gray-500">Organization</dt><dd class="mt-1 font-semibold text-gray-900">{{ $proposal->organization?->org_name ?? 'Unavailable' }}</dd></div>
                <div><dt class="text-sm text-gray-500">Venue</dt><dd class="mt-1 font-semibold text-gray-900">{{ $proposal->venue }}</dd></div>
                <div><dt class="text-sm text-gray-500">Proposed date</dt><dd class="mt-1 font-semibold text-gray-900">{{ $proposal->proposed_date->format('F d, Y') }}</dd></div>
                <div><dt class="text-sm text-gray-500">Submitted</dt><dd class="mt-1 font-semibold text-gray-900">{{ $proposal->created_at?->format('F d, Y') ?? '—' }}</dd></div>
                <div><dt class="text-sm text-gray-500">Reviewed by</dt><dd class="mt-1 font-semibold text-gray-900">{{ $proposal->reviewer?->full_name ?? 'Awaiting review' }}</dd></div>
                <div><dt class="text-sm text-gray-500">Reviewed at</dt><dd class="mt-1 font-semibold text-gray-900">{{ $proposal->reviewed_at?->format('M d, Y h:i A') ?? '—' }}</dd></div>
            </dl>
            <div class="border-t border-gray-200 pt-5">
                <h2 class="text-sm font-semibold text-gray-700">Review remarks</h2>
                <p class="mt-2 whitespace-pre-line text-gray-700">{{ $proposal->remarks ?: 'No remarks.' }}</p>
            </div>
            @if ($proposal->event_exists)
                <p class="rounded-lg bg-green-50 p-3 text-sm text-green-800">This proposal is linked to an event. It cannot be edited or deleted.
                    @if ($proposal->event)<a class="font-semibold underline" href="{{ route('events.show', $proposal->event) }}">View event</a>@endif
                </p>
            @elseif ($proposal->status === 'approved')
                <p class="rounded-lg bg-green-50 p-3 text-sm text-green-800">Approved and ready for event scheduling.</p>
                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('event-proposals.schedule', $proposal) }}">
                        @csrf
                        <button class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white">Create event</button>
                    </form>
                @endif
            @endif
            <div class="flex flex-wrap gap-3 border-t border-gray-200 pt-5">
                @if (in_array($proposal->status, ['pending', 'rejected']) && !$proposal->event_exists)
                    <a href="{{ route('event-proposals.edit', $proposal) }}" class="rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900">Edit proposal</a>
                @endif
                @include('event-proposals._delete')
            </div>
        </article>

        @if (auth()->user()->isAdmin() && $proposal->status === 'pending' && !$proposal->event_exists)
            <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 sm:p-8">
                <h2 class="text-xl font-bold text-green-900">Review proposal</h2>
                <p class="mt-1 text-sm text-gray-500">Approve this activity or reject it with a reason.</p>
                <form method="POST" action="{{ route('event-proposals.review', $proposal) }}" class="mt-5 space-y-4" id="proposal-review">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="decision" class="mb-1 block text-sm font-semibold text-gray-700">Decision *</label>
                        <select name="status" id="decision" required class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
                            <option value="">Choose decision</option>
                            <option value="approved" @selected(old('status') === 'approved')>Approve</option>
                            <option value="rejected" @selected(old('status') === 'rejected')>Reject</option>
                        </select>
                        @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="remarks" class="mb-1 block text-sm font-semibold text-gray-700">Remarks <span id="remarks-hint" class="font-normal text-gray-500">(required for rejection)</span></label>
                        <textarea id="remarks" name="remarks" maxlength="2000" rows="4" class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('remarks') }}</textarea>
                        @error('remarks') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-wrap gap-4">
                        @foreach (['start_time' => ['Event starts', '09:00'], 'end_time' => ['Event ends', '17:00']] as $name => [$label, $default])
                            <label class="text-sm font-semibold text-gray-700">{{ $label }}
                                <input type="time" name="{{ $name }}" value="{{ old($name, $default) }}" class="mt-1 block rounded-lg border-gray-300">
                                @error($name) <span class="block text-red-600">{{ $message }}</span> @enderror
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="rounded-lg bg-green-800 px-4 py-3 text-sm font-semibold text-white hover:bg-green-900">Save decision</button>
                </form>
                <script>
                    (() => {
                        const decision = document.getElementById('decision');
                        const remarks = document.getElementById('remarks');
                        const update = () => { remarks.required = decision.value === 'rejected'; };
                        decision.addEventListener('change', update);
                        update();
                    })();
                </script>
            </section>
        @endif
    </div>
</x-app-layout>
