@if (auth()->user()->courses()->where('courses.id', $course->id)->exists())
    <p class="text-green-600 font-medium">
        Jesteś zapisany na ten kurs.
    </p>
@else
    <form action="{{ route('courses.enroll', $course) }}" method="POST">
        @csrf

        <x-ui.button type="submit" variant="primary" size="md">
            Zapisz się na kurs
        </x-ui.button>
    </form>
@endif
