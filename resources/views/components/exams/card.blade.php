
@props([
    'course',
    'exam',
    'completedLessonIds',
    'passedExamIds',
    'canManageCourse' => false,
])

@php
    $user = auth()->user();

    $isCompleted = in_array(
        (int) $exam->id,
        $passedExamIds
    );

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

    $requirementsMet = $requiredLessonsCompleted && $requiredExamsCompleted;

    $isAvailable = $user->isAdmin() || ($requirementsMet && ! $user->isInstructor());

    $isLocked = !$isCompleted && !$isAvailable;
@endphp

<div class="flex justify-between flex-1 min-w-[240px] max-w-full border rounded-xl p-3
    {{ $isCompleted
        ? 'border-green-200 bg-green-50/50'
        : ($isLocked
            ? 'border-gray-200 bg-gray-50'
            : 'border-indigo-200 bg-indigo-50/30') }}">

    <div>
        <div class="flex items-start justify-between gap-3">

            <div class="flex items-center gap-3 min-w-0">
                <x-exams.status-icon
                    :is-completed="$isCompleted"
                    :is-locked="$isLocked"
                />

                <h3 class="font-semibold text-gray-900 break-words">
                    {{ $exam->title }}
                </h3>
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

        <x-exams.requirements
            :is-locked="$isLocked"
            :required-lessons-completed="$requiredLessonsCompleted"
            :required-exams-completed="$requiredExamsCompleted"
        />
        
        {{-- Przycisk użytkownika --}}
        @unless ($canManageCourse && ! $user->isAdmin())
            <x-exams.exam-button
                :course="$course"
                :exam="$exam"
                :is-completed="$isCompleted"
                :is-locked="$isLocked"
            />
        @endunless
    </div>

    {{-- Akcje administratorów --}}
    <div class="flex flex-col gap-2">
        @if ($canManageCourse)
            @include('forms.exams.exam-form', [
                'course' => $course,
                'exam' => $exam,
            ])
            @if ($exam->trashed())
                @include('forms.exams.exam-restore', [
                    'course' => $course,
                    'exam' => $exam,
                ])
            @else
                @include('forms.exams.exam-delete', [
                    'course' => $course,
                    'exam' => $exam,
                ])
            @endif

            @include('forms.exams.exam-force-delete', [
                'course' => $course,
                'exam' => $exam,
            ])
        @endif
    </div>


</div>
