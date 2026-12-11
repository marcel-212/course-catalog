@props(['course'])

@php
    $user = auth()->user();

    // Wymagane, aktywne lekcje
    $requiredLessons = $course->requiredLessons;
    $totalLessons = $requiredLessons->count();

    $completedLessons = $user->lessons()
        ->whereIn('lessons.id', $requiredLessons->pluck('id'))
        ->wherePivot('completed', true)
        ->count();

    $lessonProgress = $totalLessons > 0
        ? round(($completedLessons / $totalLessons) * 100)
        : 0;

    // Wymagane, aktywne egzaminy
    $requiredExams = $course->requiredExams;
    $totalExams = $requiredExams->count();

    $passedExams = \App\Models\ExamAttempt::query()
        ->where('user_id', $user->id)
        ->whereIn('exam_id', $requiredExams->pluck('id'))
        ->where('passed', true)
        ->whereNotNull('completed_at')
        ->distinct('exam_id')
        ->count('exam_id');

    $examProgress = $totalExams > 0
        ? round(($passedExams / $totalExams) * 100)
        : 0;
@endphp

<div class="mt-6 space-y-5 p-3 bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

    {{-- Postęp lekcji --}}
    <div>
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-semibold text-gray-700">
                Lekcje
            </span>

            <span class="text-sm font-semibold text-gray-600">
                {{ $completedLessons }} / {{ $totalLessons }}
                ({{ $lessonProgress }}%)
            </span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-2.5">
            <div
                class="bg-indigo-600 h-2.5 rounded-full transition-all duration-300"
                style="width: {{ $lessonProgress }}%"
            ></div>
        </div>
    </div>

    {{-- Postęp egzaminów --}}
    <div>
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-semibold text-gray-700">
                Egzaminy
            </span>

            <span class="text-sm font-semibold text-gray-600">
                {{ $passedExams }} / {{ $totalExams }}
                ({{ $examProgress }}%)
            </span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-2.5">
            <div
                class="bg-green-600 h-2.5 rounded-full transition-all duration-300"
                style="width: {{ $examProgress }}%"
            ></div>
        </div>
    </div>

</div>