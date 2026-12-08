
@props(['course', 'exams'])

@php
    $user = auth()->user();

    $isEnrolled = $user->isAdmin()
        || $user->courses()->where('courses.id', $course->id)->exists();

    if ($isEnrolled) {
        // Ukończone lekcje użytkownika
        $completedLessonIds = $user->lessons()
            ->wherePivot('completed', true)
            ->pluck('lessons.id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        // Egzaminy, które użytkownik zdał
        $passedExamIds = $user->examAttempts()
            ->where('passed', true)
            ->whereNotNull('completed_at')
            ->pluck('exam_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->toArray();

        // Pobranie wymagań dla wszystkich egzaminów
        $exams->loadMissing([
            'requiredLessons',
            'requiredExams',
        ]);
    } else {
        $completedLessonIds = [];
        $passedExamIds = [];
    }
@endphp

<section class="mt-6 w-full bg-white rounded-xl shadow-sm border border-gray-200 p-6">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-900">
            Egzaminy kursu
        </h2>

        <span class="text-sm text-gray-500">
            {{ $exams->count() }}
            {{ $exams->count() === 1 ? 'egzamin' : 'egzaminów' }}
        </span>
    </div>

    @if (!$isEnrolled)

        {{-- Widok dla osób niezapisanych --}}
        <div class="relative overflow-hidden rounded-xl">

            <div class="flex flex-wrap gap-4 blur-sm select-none pointer-events-none"
                 aria-hidden="true">

                @foreach (['Egzamin podstawowy', 'Egzamin końcowy', 'Test wiedzy'] as $index => $title)
                    <div class="flex-1 min-w-[220px] border border-gray-200 rounded-xl p-5">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600">
                                <x-heroicon-o-academic-cap class="w-6 h-6" />
                            </span>

                            <span class="font-semibold text-gray-900">
                                {{ $title }}
                            </span>
                        </div>

                        <div class="h-3 w-2/3 rounded bg-gray-200 mb-3"></div>
                        <div class="h-3 w-1/2 rounded bg-gray-200"></div>

                        <div class="mt-5 h-10 rounded-lg bg-gray-200"></div>
                    </div>
                @endforeach

            </div>

            <div class="absolute inset-0 flex items-center justify-center bg-white/70 p-6">
                <div class="max-w-md text-center">

                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                        <x-heroicon-o-lock-closed class="h-7 w-7" />
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Egzaminy są zablokowane
                    </h3>

                    <p class="mt-2 text-sm text-gray-600">
                        Zapisz się na kurs, aby uzyskać dostęp do egzaminów i sprawdzić swoją wiedzę.
                    </p>

                </div>
            </div>

        </div>

    @elseif ($exams->isEmpty())

        <div class="py-10 text-center">
            <p class="text-gray-500">
                Ten kurs nie ma jeszcze żadnych egzaminów.
            </p>
        </div>

    @else

        {{-- Lista egzaminów --}}
        <div class="flex flex-wrap gap-4">

            @foreach ($exams as $exam)

                @php
                    $isCompleted = in_array(
                        (int) $exam->id,
                        $passedExamIds
                    );

                    // Wymagania uwzględniają tylko aktywne rekordy.
                    // Relacje Eloquent automatycznie pomijają SoftDeletes.
                    $requiredLessonsCompleted = $exam->requiredLessons->every(
                        fn ($requiredLesson) => in_array(
                            (int) $requiredLesson->id,
                            $completedLessonIds
                        )
                    );

                    $requiredExamsCompleted = $exam->requiredExams->every(
                        fn ($requiredExam) => in_array(
                            (int) $requiredExam->id,
                            $passedExamIds
                        )
                    );

                    $requirementsMet = $requiredLessonsCompleted
                        && $requiredExamsCompleted;

                    $isAvailable = $user->isAdmin()
                        || $requirementsMet;

                    $isLocked = !$isCompleted && !$isAvailable;
                @endphp

                <div class="flex flex-col justify-between flex-1 min-w-[240px] max-w-full border rounded-xl p-5
                    {{ $isCompleted
                        ? 'border-green-200 bg-green-50/50'
                        : ($isLocked
                            ? 'border-gray-200 bg-gray-50'
                            : 'border-indigo-200 bg-indigo-50/30') }}">

                    <div>
                        <div class="flex items-start justify-between gap-3">

                            <div class="flex items-center gap-3 min-w-0">
                                <span class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-lg
                                    {{ $isCompleted
                                        ? 'bg-green-100 text-green-700'
                                        : ($isLocked
                                            ? 'bg-gray-200 text-gray-500'
                                            : 'bg-indigo-100 text-indigo-700') }}">

                                    @if ($isCompleted)
                                        <x-heroicon-s-check-circle class="w-6 h-6" />
                                    @elseif ($isLocked)
                                        <x-heroicon-o-lock-closed class="w-6 h-6" />
                                    @else
                                        <x-heroicon-o-academic-cap class="w-6 h-6" />
                                    @endif

                                </span>

                                <h3 class="font-semibold text-gray-900 break-words">
                                    {{ $exam->title }}
                                </h3>

                                @if (auth()->user()->isAdmin())
                                    <x-exams.create-exam
                                        :course="$course"
                                        :exam="$exam"/>
                                @endif
                            </div>

                        </div>

                        @if ($exam->description)
                            <p class="mt-3 text-sm text-gray-600">
                                {{ $exam->description }}
                            </p>
                        @endif

                        <p class="mt-3 text-xs text-gray-500">
                            Próg zaliczenia: {{ $exam->passing_percentage }}%
                        </p>

                        @if ($isLocked)
                            <div class="mt-3 text-xs text-gray-500">
                                @if (!$requiredLessonsCompleted)
                                    <p>
                                        <x-heroicon-o-lock-closed class="inline w-3.5 h-3.5 mr-1" />
                                        Wymagane ukończenie lekcji
                                    </p>
                                @endif

                                @if (!$requiredExamsCompleted)
                                    <p class="mt-1">
                                        <x-heroicon-o-lock-closed class="inline w-3.5 h-3.5 mr-1" />
                                        Wymagane zaliczenie wcześniejszych egzaminów
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="mt-5">

                        @if ($isCompleted)
                            <a href="{{ route('exams.show', [$course, $exam]) }}"
                               class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg bg-green-100 text-green-700 hover:bg-green-200 text-sm font-medium transition">
                                <x-heroicon-s-check-circle class="w-5 h-5" />
                                Ukończony
                            </a>
                        @elseif ($isLocked)

                            <a href="{{ route('exams.show', [$course, $exam]) }}"
                               class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg bg-gray-200 text-gray-600 hover:bg-gray-300 text-sm font-medium transition">
                                <x-heroicon-o-lock-closed class="w-4 h-4" />
                                Zablokowany
                            </a>

                        @else

                            <a href="{{ route('exams.show', [$course, $exam]) }}"
                               class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 text-sm font-medium transition">
                                <x-heroicon-o-play-circle class="w-5 h-5" />
                                Rozpocznij egzamin
                            </a>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</section>
