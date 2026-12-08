<form
    action="{{ route('lessons.forceDelete', [$course, $lesson]) }}"
    method="POST"
    class="flex-1"
    onsubmit="return confirm('Czy na pewno chcesz trwale usunąć tę lekcję? Ta operacja jest nieodwracalna.')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-2.5 py-1.5 text-xs font-semibold
               text-red-700 bg-white border-2 border-red-600
               hover:bg-red-50 active:bg-red-200
               rounded-lg transition-colors duration-200"
    >
        Usuń trwale
    </button>
</form>