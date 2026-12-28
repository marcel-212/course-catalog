<form
    method="POST"
    action="{{ route('exams.force-destroy', [$course, $exam]) }}"
    onsubmit="return confirm('Czy na pewno chcesz trwale usunąć ten egzamin? Tej operacji nie można cofnąć.')"
>
    @csrf
    @method('DELETE')

    <x-ui.button type="submit" variant="danger" size="sm" class="w-full">
        Usuń trwale
    </x-ui.button>
</form>
