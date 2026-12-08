@props(['course', 'previousLesson', 'nextLesson'])

<div class="bg-gray-50 border-t border-gray-200 p-5 flex items-center justify-between gap-4">

    <div>
        @if ($previousLesson)
            <a href="{{ route('lessons.show', [$course, $previousLesson]) }}"
               class="inline-flex flex-col text-left">

                <span class="text-xs text-gray-500">
                    Poprzednia lekcja
                </span>

                <span class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                    ← {{ $previousLesson->title }}
                </span>
            </a>
        @endif
    </div>

    <div>
        @if ($nextLesson)
            <a href="{{ route('lessons.show', [$course, $nextLesson]) }}"
               class="inline-flex flex-col text-right">

                <span class="text-xs text-gray-500">
                    Następna lekcja
                </span>

                <span class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                    {{ $nextLesson->title }} →
                </span>
            </a>
        @else
            <span class="text-sm text-green-700 font-medium">
                Ostatnia lekcja
            </span>
        @endif
    </div>

</div>