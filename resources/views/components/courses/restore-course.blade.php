<form
    action="{{ route('courses.restore', $course) }}"
    method="POST"
    onsubmit="return confirm('Czy na pewno chcesz przywrócić ten kurs?')"
>
    @csrf
    @method('PATCH')

    <button
        type="submit"
        class="w-full px-2 py-1.5 rounded-lg bg-green-50 hover:bg-green-100 text-green-800 font-bold text-sm border border-green-500 font-medium transition"
    >
        Przywróć kurs
    </button>
</form>