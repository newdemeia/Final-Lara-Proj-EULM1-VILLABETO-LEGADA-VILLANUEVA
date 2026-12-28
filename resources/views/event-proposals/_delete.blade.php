@if (
    !$proposal->event_exists
    && (
        auth()->user()->isAdmin()
        || in_array($proposal->status, ['pending', 'rejected'])
    )
)
    <form
        method="POST"
        action="{{ route('event-proposals.destroy', $proposal) }}"
        class="inline"
        onsubmit="return confirm('Are you sure you want to delete this event proposal?');"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="font-semibold text-red-700 hover:underline"
        >
            Delete
        </button>
    </form>
@endif
