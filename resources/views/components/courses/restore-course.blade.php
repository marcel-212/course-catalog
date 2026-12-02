<form
    action="{{ route('courses.restore', $course) }}"
    method="POST"
    onsubmit="return confirm('Czy na pewno chcesz przywrócić ten kurs?')"
>
    @csrf
    @method('PATCH')

    <button
        type="submit"
        class="w-full px-4 py-2.5 rounded-lg bg-green-100 hover:bg-green-200 text-green-800 font-medium transition"
    >
        Przywróć kurs
    </button>
</form>