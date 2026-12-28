
@props(['course', 'exams'])

@php
    $user = auth()->user();
    $canManageCourse = $user->can('manageContent', $course);

    $isEnrolled = $canManageCourse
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
            Egzaminy
        </h2>

        <span class="text-sm text-gray-500">
            {{ $exams->count() }}
            {{ \App\Services\PolishPlural::format($exams->count(), 'egzamin', 'egzaminy', 'egzaminów') }}
        </span>
    </div>

    @if (!$isEnrolled)
        {{-- Widok dla osób niezapisanych --}}
        <x-courses.exam-skeleton />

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
                <x-exams.card
                    :course="$course"
                    :exam="$exam"
                    :completedLessonIds="$completedLessonIds"
                    :passedExamIds="$passedExamIds"
                    :canManageCourse="$canManageCourse"
                />
            @endforeach
        </div>

    @endif

</section>
