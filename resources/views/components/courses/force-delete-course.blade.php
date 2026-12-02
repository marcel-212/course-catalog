<form
    action="{{ route('courses.forceDestroy', $course->id) }}"
    method="POST"
    onsubmit="return confirm('UWAGA! Kurs zostanie trwale usunięty. Tej operacji nie można cofnąć. Czy kontynuować?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="w-full px-4 py-2.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 font-medium transition"
    >
        Usuń trwale
    </button>
</form>