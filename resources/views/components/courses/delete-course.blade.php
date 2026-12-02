<form
    action="{{ route('courses.destroy', $course) }}"
    method="POST"
    onsubmit="return confirm('Czy na pewno chcesz zarchiwizować ten kurs?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-4 py-2.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 font-medium transition"
    >
        Archiwizuj kurs
    </button>
</form>