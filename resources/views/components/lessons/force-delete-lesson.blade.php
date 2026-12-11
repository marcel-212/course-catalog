<form
    action="{{ route('lessons.force-delete', [$course, $lesson]) }}"
    method="POST"
    class="flex-1"
    onsubmit="return confirm('Czy na pewno chcesz trwale usunąć tę lekcję? Ta operacja jest nieodwracalna.')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-2 py-1.5 text-sm font-bold
               text-red-700 bg-red-50 border border-red-600
               hover:bg-red-100 active:bg-red-200
               rounded-lg transition-colors duration-200"
    >
        Usuń trwale
    </button>
</form>