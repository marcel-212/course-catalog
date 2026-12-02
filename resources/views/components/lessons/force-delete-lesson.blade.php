<form
    action="{{  route('lessons.forceDelete', [$course, $lesson]) }}"
    method="POST"
    class="flex-1"
    onsubmit="return confirm('Czy na pewno chcesz trwale usunąć tę lekcję? Ta operacja jest nieodwracalna.')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-3 py-2 text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition"
    >
        Usuń trwale
    </button>
</form>