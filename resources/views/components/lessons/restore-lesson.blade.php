<form
    action="{{ route('lessons.restore', [$course, $lesson]) }}"
    method="POST"
    class="flex-1"
    onsubmit="return confirm('Czy na pewno chcesz przywrócić tę lekcję?')"
>
    @csrf
    @method('PUT')

    <button
        type="submit"
        class="w-full px-3 py-2 text-sm font-medium text-green-700 bg-green-50 hover:bg-green-100 rounded-lg transition"
    >
        Przywróć
    </button>
</form>