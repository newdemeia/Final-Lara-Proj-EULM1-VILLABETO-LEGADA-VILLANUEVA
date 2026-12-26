@if (auth()->user()->isAdmin() && !$proposal->event_exists)
    <form method="POST" action="{{ route('event-proposals.destroy', $proposal) }}"
          onsubmit="return confirm('Delete this event proposal? This action cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
            Delete
        </button>
    </form>
@endif
