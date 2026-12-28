<form
    action="{{ route('courses.destroy', $course) }}"
    method="POST"
    onsubmit="return confirm('Czy na pewno chcesz zarchiwizować ten kurs?')"
>
    @csrf
    @method('DELETE')

    <x-ui.button type="submit" variant="warning" size="sm" class="w-full">
        Archiwizuj kurs
    </x-ui.button>
</form>
