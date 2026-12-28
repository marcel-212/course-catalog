@props(['course', 'lesson', 'isCompleted', 'currentIndex', 'totalLessons'])

<div class="p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <span class="text-sm text-gray-500">
            Lekcja {{ $currentIndex + 1 }} z {{ $totalLessons }}
        </span>

        @if ($isCompleted)
            <span class="inline-flex items-center gap-2 text-sm text-green-700 bg-green-50 px-3 py-1.5 rounded-full">
                <x-heroicon-s-check-circle class="w-5 h-5" />
                Ukończono
            </span>
        @endif
    </div>

    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4 flex flex-wrap items-center gap-3">
        {{ $lesson->title }}

        @if ($course->requiredLessons->contains('id', $lesson->id))
            <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-1 rounded bg-amber-50 text-amber-700">
                <x-heroicon-o-academic-cap class="w-4 h-4" />
                Wymagana do certyfikatu
            </span>
        @endif
    </h2>

    <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-8">
        <span class="inline-flex items-center gap-1">
            <x-heroicon-o-clock class="w-4 h-4" />
            {{ $lesson->estimated_time }} min
        </span>
    </div>

    {{-- Treść lekcji --}}
    <div class="lesson-content">
        {!! $lesson->content !!}
    </div>

    {{-- Oznaczanie ukończenia --}}
    @include('forms.lessons.lesson-completion', [
        'course' => $course,
        'lesson' => $lesson,
        'isCompleted' => $isCompleted,
    ])
</div>
