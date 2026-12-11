<form
    action="{{ route('courses.forceDestroy', $course->id) }}"
    method="POST"
    onsubmit="return confirm('UWAGA! Kurs zostanie trwale usunięty. Tej operacji nie można cofnąć. Czy kontynuować?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-2 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 font-bold text-red-700 text-sm border border-red-500 transition"
    >
        Usuń trwale
    </button>
</form>