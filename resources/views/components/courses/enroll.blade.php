@if (auth()->user()->courses()->where('courses.id', $course->id)->exists())
    <p class="text-green-600 font-medium">
        Jesteś zapisany na ten kurs.
    </p>
@else
    <form action="{{ route('courses.enroll', $course) }}" method="POST">
        @csrf

        <button type="submit"
            class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium transition">
            Zapisz się na kurs
        </button>
    </form>
@endif