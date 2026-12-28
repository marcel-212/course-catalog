<form
    action="{{ route('lessons.restore', [$course, $lesson]) }}"
    method="POST"
    class="flex-1"
    onsubmit="return confirm('Czy na pewno chcesz przywrócić tę lekcję?')"
>
    @csrf
    @method('PUT')

    <x-ui.button type="submit" variant="success" size="sm" class="w-full">
        Przywróć
    </x-ui.button>
</form>
