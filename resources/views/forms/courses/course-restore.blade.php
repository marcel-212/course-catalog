<form
    action="{{ route('courses.restore', $course) }}"
    method="POST"
    onsubmit="return confirm('Czy na pewno chcesz przywrócić ten kurs?')"
>
    @csrf
    @method('PATCH')

    <x-ui.button type="submit" variant="success" size="sm" class="w-full">
        Przywróć kurs
    </x-ui.button>
</form>
