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
        class="w-full px-2 py-1.5 text-sm font-bold text-green-700 bg-green-50 border border-green-600 hover:bg-green-100 active:bg-green-200 rounded-lg transition-colors duration-200"
    >
        Przywróć
    </button>
</form>