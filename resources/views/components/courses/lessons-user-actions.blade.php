
@props([
    'course',
    'lesson',
    'isCompleted',
    'isLocked',
    'isAdmin',
])

<div class="flex-shrink-0 lg:w-40">

    @if ($isAdmin)

        <x-ui.button
            :href="route('lessons.show', [$course, $lesson])"
            variant="primary"
            size="sm"
            icon="heroicon-o-play-circle"
            class="w-full"
        >
            Przejdź do lekcji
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
            Ukończ poprzednią
        </x-ui.button>

    @elseif ($isCompleted)

        <x-ui.button
            :href="route('lessons.show', [$course, $lesson])"
            variant="success"
            size="sm"
            icon="heroicon-s-check-circle"
            class="w-full"
        >
            Ukończone
        </x-ui.button>

    @else

        <x-ui.button
            :href="route('lessons.show', [$course, $lesson])"
            variant="primary"
            size="sm"
            icon="heroicon-o-play-circle"
            class="w-full"
        >
            Przejdź do lekcji
        </x-ui.button>

    @endif

</div>
