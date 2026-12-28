@props(['course', 'progress', 'completedCount', 'totalLessons'])

<div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
        <div>
            <x-ui.button
                :href="route('courses.show', $course)"
                variant="ghost"
                size="sm"
                icon="heroicon-o-arrow-left"
            >
                Powrót do kursu
            </x-ui.button>

            <h1 class="text-xl font-bold text-gray-900 mt-1">
                {{ $course->title }}
            </h1>
        </div>

        <span class="text-sm font-semibold text-gray-600">
            {{ $progress }}% ukończono
        </span>
    </div>

    <div class="w-full bg-gray-200 rounded-full h-2.5">
        <div class="bg-indigo-600 h-2.5 rounded-full transition-all"
             style="width: {{ $progress }}%">
        </div>
    </div>

    <p class="text-xs text-gray-500 mt-2">
        Ukończono {{ $completedCount }} z {{ $totalLessons }} lekcji
    </p>
</div>
