<form method="POST" action="{{ $action }}" class="delete-form inline" data-confirm="{{ $confirmation }}">
    @csrf
    @method('DELETE')
    <button type="submit" aria-label="{{ $label }}"
            class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 transition cursor-pointer">
        Delete
    </button>
</form>
