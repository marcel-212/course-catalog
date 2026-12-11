@props(['course', 'exam'])

<form
    method="POST"
    action="{{ route('exams.restore', [$course, $exam]) }}"
>
    @csrf
    @method('PATCH')

    <button
        type="submit"
        class="w-full px-2 py-1.5 text-sm font-bold text-green-700 bg-green-50 border border-green-600 hover:bg-green-100 active:bg-green-200 rounded-lg transition-colors duration-200"
    >
        <x-heroicon-o-arrow-path class="inline-block w-4 h-4 mr-1" />
        Przywróć egzamin
    </button>
</form>