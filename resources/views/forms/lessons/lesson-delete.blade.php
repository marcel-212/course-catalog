<form
    action="{{ route('lessons.destroy', [$course, $lesson]) }}"
    method="POST"
    class="flex-1"
    onsubmit="return confirm('Czy na pewno chcesz zarchiwizować tę lekcję?')"
>
    @csrf
    @method('DELETE')

    <x-ui.button type="submit" variant="warning" size="sm" class="w-full">
        Archiwizuj
    </x-ui.button>
</form>
