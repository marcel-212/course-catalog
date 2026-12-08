@props(['course'])

@php
    $enrollment = auth()->user()->courses()
        ->where('courses.id', $course->id)
        ->first();

    $isCompleted = $enrollment && $enrollment->pivot->completed;
@endphp

@if($isCompleted)
    <a
        href="{{ route('courses.certificate', $course) }}"
        class="inline-flex items-center gap-2 px-5 py-2.5
               bg-amber-600 hover:bg-amber-700
               text-white font-semibold rounded-lg
               transition duration-200 shadow-sm"
    >
        <x-heroicon-o-document-arrow-down class="w-5 h-5" />
        Pobierz certyfikat
    </a>
@endif