<form
    action="{{ route('lessons.force-delete', [$course, $lesson]) }}"
    method="POST"
    class="flex-1"
    onsubmit="return confirm('Czy na pewno chcesz trwale usunąć tę lekcję? Ta operacja jest nieodwracalna.')"
>
    @csrf
    @method('DELETE')

    <x-ui.button type="submit" variant="danger" size="sm" class="w-full">
        Usuń trwale
    </x-ui.button>
</form>
