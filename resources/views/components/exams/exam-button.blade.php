@props(['course', 'exam', 'isCompleted', 'isLocked'])

<div class="mt-4">
    @if ($isCompleted)
        <x-ui.button
            :href="route('exams.show', [$course, $exam])"
            variant="success"
            size="sm"
            icon="heroicon-s-check-circle"
            class="w-full"
        >
            Ukończony
        </x-ui.button>
    @elseif ($isLocked)
        <x-ui.button
            type="button"
            variant="secondary"
            size="sm"
            icon="heroicon-o-lock-closed"
            class="w-full"
            disabled
        >
            Zablokowany
        </x-ui.button>
    @else
        <x-ui.button
            :href="route('exams.show', [$course, $exam])"
            variant="primary"
            size="sm"
            icon="heroicon-o-play-circle"
            class="w-full"
        >
            Rozpocznij egzamin
        </x-ui.button>
    @endif
</div>
