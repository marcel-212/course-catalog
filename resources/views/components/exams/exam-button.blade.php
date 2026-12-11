@props(['course', 'exam', 'isCompleted', 'isLocked'])

<div class="mt-4">
    @if ($isCompleted)
        <a
            route="{{ route('exams.show', [$course, $exam]) }}"
            class="flex items-center justify-center gap-1.5 w-full px-2 py-1.5 rounded-lg border border-green-600 bg-white text-green-700 hover:bg-green-50 active:bg-green-200 text-sm font-semibold transition-colors duration-200">
            <x-heroicon-s-check-circle class="w-4 h-4" />
            Ukończony
        </a>
    @elseif ($isLocked)
        <span
            class="flex items-center justify-center gap-1.5 w-full px-2 py-1.5 rounded-lg border border-gray-300 bg-white text-gray-500 text-sm font-semibold cursor-not-allowed">
            <x-heroicon-o-lock-closed class="w-4 h-4" />
            Zablokowany
        </span>
    @else
        <a
            href="{{ route('exams.show', [$course, $exam]) }}"
            class="inline-flex  gap-1.5 items-center px-2 py-1.5 text-sm font-bold border border-indigo-700 text-indigo-700 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors duration-200"
        >            
            <x-heroicon-o-play-circle class="w-4 h-4" />
            Rozpocznij egzamin
        </a>
    @endif
</div>