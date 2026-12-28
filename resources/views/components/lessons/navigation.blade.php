@props(['course', 'previousLesson', 'nextLesson'])

<div class="bg-gray-50 border-t border-gray-200 p-5 flex items-center justify-between gap-4">

    <div>
        @if ($previousLesson)
            <x-ui.button
                :href="route('lessons.show', [$course, $previousLesson])"
                variant="secondary"
                size="sm"
                icon="heroicon-o-arrow-left"
            >
                Poprzednia: {{ $previousLesson->title }}
            </x-ui.button>
        @endif
    </div>

    <div>
        @if ($nextLesson)
            <x-ui.button
                :href="route('lessons.show', [$course, $nextLesson])"
                variant="primary"
                size="sm"
                icon="heroicon-o-arrow-right"
                icon-position="end"
            >
                Następna: {{ $nextLesson->title }}
            </x-ui.button>
        @else
            <span class="text-sm text-green-700 font-medium">
                Ostatnia lekcja
            </span>
        @endif
    </div>

</div>
