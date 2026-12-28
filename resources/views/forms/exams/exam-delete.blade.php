<form
    method="POST"
    action="{{ route('exams.destroy', [$course, $exam]) }}"
    onsubmit="return confirm('Czy na pewno chcesz usunąć ten egzamin?')"
>
    @csrf
    @method('DELETE')

    <x-ui.button type="submit" variant="warning" size="sm" class="w-full">
        Archiwizuj
    </x-ui.button>
</form>
