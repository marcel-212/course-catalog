<form
    method="POST"
    action="{{ route('exams.restore', [$course, $exam]) }}"
>
    @csrf
    @method('PATCH')

    <x-ui.button type="submit" variant="success" size="sm" class="w-full" icon="heroicon-o-arrow-path">
        Przywróć egzamin
    </x-ui.button>
</form>
