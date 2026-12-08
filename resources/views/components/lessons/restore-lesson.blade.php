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
        class="w-full px-2.5 py-1.5 text-xs font-semibold text-green-700 bg-white border-2 border-green-600 hover:bg-green-50 active:bg-green-200 rounded-lg transition-colors duration-200"
    >
        Przywróć
    </button>
</form>