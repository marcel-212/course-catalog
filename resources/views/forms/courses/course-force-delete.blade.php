<form
    action="{{ route('courses.forceDestroy', $course->id) }}"
    method="POST"
    onsubmit="return confirm('UWAGA! Kurs zostanie trwale usunięty. Tej operacji nie można cofnąć. Czy kontynuować?')"
>
    @csrf
    @method('DELETE')

    <x-ui.button type="submit" variant="danger" size="sm" class="w-full">
        Usuń trwale
    </x-ui.button>
</form>
