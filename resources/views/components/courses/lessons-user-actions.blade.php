
@props([
    'course',
    'lesson',
    'isCompleted',
    'isLocked',
    'isAdmin',
])

<div class="flex-shrink-0 lg:w-40">

    @if ($isAdmin)

        <a href="{{ route('lessons.show', [$course, $lesson]) }}"
           class="flex items-center justify-center gap-1.5 w-full px-2.5 py-1.5 rounded-lg border border-indigo-600 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 active:bg-indigo-200 text-sm font-semibold transition-colors duration-200">
            <x-heroicon-o-play-circle class="w-4 h-4" />
            Przejdź do lekcji
        </a>

    @elseif ($isLocked)

        <span class="flex items-center justify-center gap-1.5 w-full px-2 py-1.5 rounded-lg border border-gray-300 bg-gray-50 text-gray-500 text-sm font-semibold cursor-not-allowed">
            <x-heroicon-o-lock-closed class="w-4 h-4" />
            Ukończ poprzednią
        </span>

    @elseif ($isCompleted)

        <a href="{{ route('lessons.show', [$course, $lesson]) }}"
           class="flex items-center justify-center gap-1.5 w-full px-2 py-1.5 rounded-lg border border-green-600 bg-green-50 text-green-700 hover:bg-green-100 active:bg-green-200 text-sm font-semibold transition-colors duration-200">
            <x-heroicon-s-check-circle class="w-4 h-4" />
            Ukończone
        </a>

    @else

        <a href="{{ route('lessons.show', [$course, $lesson]) }}"
           class="flex items-center justify-center gap-1.5 w-full px-2 py-1.5 rounded-lg border border-indigo-600 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 active:bg-indigo-200 text-sm font-semibold transition-colors duration-200">
            <x-heroicon-o-play-circle class="w-4 h-4" />
            Przejdź do lekcji
        </a>

    @endif

</div>
