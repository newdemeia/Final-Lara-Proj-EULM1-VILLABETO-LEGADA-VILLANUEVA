<div class="space-y-5">
    @if ($organizations->isEmpty())
        <p role="alert" class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">No organizations exist yet. Ask an administrator to add one first.</p>
    @endif
    @if (auth()->user()->isAdmin())
    <div>
        <label for="org_id" class="mb-1 block text-sm font-semibold text-gray-700">Organization *</label>
        <select id="org_id" name="org_id" required class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
            <option value="">Select an organization</option>
            @foreach ($organizations as $organization)
                <option value="{{ $organization->org_id }}" @selected((string) old('org_id', $proposal->org_id) === (string) $organization->org_id)>
                    {{ $organization->org_name }}
                </option>
            @endforeach
        </select>
        @error('org_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    @else
        <p class="text-sm text-gray-600">Organization: <strong>{{ $organizations->first()?->org_name }}</strong></p>
    @endif
    <div>
        <label for="title" class="mb-1 block text-sm font-semibold text-gray-700">Event title *</label>
        <input id="title" name="title" required maxlength="255" value="{{ old('title', $proposal->title) }}" placeholder="e.g. Student Leadership Workshop"
               class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="venue" class="mb-1 block text-sm font-semibold text-gray-700">Venue *</label>
        <input id="venue" name="venue" required maxlength="255" value="{{ old('venue', $proposal->venue) }}" placeholder="e.g. University Conference Hall"
               class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
        @error('venue') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="proposed_date" class="mb-1 block text-sm font-semibold text-gray-700">Proposed date *</label>
        <input type="date" id="proposed_date" name="proposed_date" required min="{{ now()->toDateString() }}"
               value="{{ old('proposed_date', $proposal->proposed_date?->format('Y-m-d')) }}"
               class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600">
        @error('proposed_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="flex flex-wrap gap-3 border-t border-gray-200 pt-5">
        <button type="submit" @disabled($organizations->isEmpty())
                class="rounded-lg bg-green-800 px-5 py-3 text-sm font-semibold text-white hover:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50">
            {{ $buttonLabel }}
        </button>
        <a href="{{ route('event-proposals.index') }}" class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50">Cancel</a>
    </div>
</div>
