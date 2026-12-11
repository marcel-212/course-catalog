<form
    action="{{ route('courses.destroy', $course) }}"
    method="POST"
    onsubmit="return confirm('Czy na pewno chcesz zarchiwizować ten kurs?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-2 py-1.5 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-800 font-bold text-sm border border-orange-500 transition"
    >
        Archiwizuj kurs
    </button>
</form>