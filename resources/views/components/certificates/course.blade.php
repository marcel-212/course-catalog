@props(['course'])

@php
    $isCompleted = app(\App\Services\CourseCompletionService::class)
        ->isCompleted(auth()->user(), $course);
@endphp

@if($isCompleted)
    <a
        href="{{ route('courses.certificate', $course) }}"
        class="inline-flex items-center gap-2 px-2 py-1.5
               bg-amber-100 hover:bg-amber-200
               font-bold rounded-lg text-md text-amber-700
               transition duration-200 shadow-sm border border-amber-700"
    >
        <x-heroicon-o-document-arrow-down class="w-5 h-5" />
        Pobierz certyfikat
    </a>
@endif

@if($isCompleted)
    <a
        href="{{ route('courses.certificate', $course) }}"
        class="inline-flex items-center gap-2 px-2 py-1.5
               bg-amber-100 hover:bg-amber-200
               font-bold rounded-lg text-md text-amber-700
               transition duration-200 shadow-sm border border-amber-700"
    >
        <x-heroicon-o-document-arrow-down class="w-5 h-5" />
        Pobierz certyfikat
    </a>
@endif