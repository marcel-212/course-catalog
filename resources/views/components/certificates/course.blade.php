@props(['course'])

@php
    $isCompleted = app(\App\Services\CourseCompletionService::class)
        ->isCompleted(auth()->user(), $course);
@endphp

@if($isCompleted)
    <x-ui.button
        :href="route('courses.certificate', $course)"
        variant="warning"
        size="sm"
        icon="heroicon-o-document-arrow-down"
    >
        Pobierz certyfikat
    </x-ui.button>
@endif
