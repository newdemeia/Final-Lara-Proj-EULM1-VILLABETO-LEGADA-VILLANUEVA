
<div class="space-y-5">
    <div>
        <label for="org_name" class="mb-1 block text-sm font-medium text-gray-700">
            Organization name <span class="text-red-500">*</span>
        </label>

        <input
            id="org_name"
            name="org_name"
            type="text"
            value="{{ old('org_name', $organization->org_name ?? '') }}"
            required
            maxlength="255"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Enter organization name"
        >

        @error('org_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-gray-700">
            Description
        </label>

        <textarea
            id="description"
            name="description"
            rows="4"
            maxlength="2000"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Describe the organization and its purpose"
        >{{ old('description', $organization->description ?? '') }}</textarea>

        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">

        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
            Organization status <span class="text-red-500">*</span>
        </label>


        <select
            id="status"
            name="status"
            required
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
            <option value="pending" @selected(old('status', $organization->status ?? 'pending') === 'pending')>
                Pending
            </option>
            <option value="approved" @selected(old('status', $organization->status ?? 'pending') === 'approved')>
                Approved
            </option>
            <option value="rejected" @selected(old('status', $organization->status ?? 'pending') === 'rejected')>
                Rejected
            </option>
        </select>

        @error('status')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap gap-3 border-t border-gray-200 pt-5">
        <button
            type="submit"
            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
        >
            {{ $submitLabel ?? 'Save Organization' }}
        </button>

        <a
            href="{{ route('organizations.index') }}"
            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
        >
            Cancel
        </a>
    </div>
</div>
