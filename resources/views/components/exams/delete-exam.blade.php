@props(['course', 'exam'])

<form
    method="POST"
    action="{{ route('exams.destroy', [$course, $exam]) }}"
    onsubmit="return confirm('Czy na pewno chcesz usunąć ten egzamin?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-2 py-1.5 text-sm font-bold text-orange-700 bg-orange-50 border border-orange-600 hover:bg-orange-100 active:bg-orange-200 rounded-lg transition-colors duration-200"
    >
        Archiwizuj
    </button>
</form>