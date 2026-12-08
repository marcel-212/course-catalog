
<x-app-layout>
    @php
        $currentIndex = $course->lessons->search(
            fn ($item) => $item->id === $lesson->id
        );

        $previousLesson = $currentIndex > 0
            ? $course->lessons[$currentIndex - 1]
            : null;

        $nextLesson = $currentIndex < $course->lessons->count() - 1
            ? $course->lessons[$currentIndex + 1]
            : null;

        $isCompleted = in_array($lesson->id, $completedLessons);
        $completedCount = count($completedLessons);
        $totalLessons = $course->lessons->count();

        $progress = $totalLessons > 0
            ? round(($completedCount / $totalLessons) * 100)
            : 0;
    @endphp

    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{-- Nagłówek kursu i postęp --}}
        <x-lessons.header
            :course="$course"
            :progress="$progress"
            :completed-count="$completedCount"
            :total-lessons="$totalLessons"
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Lewy panel: lista lekcji --}}
            <x-lessons.lesson-list
                :course="$course"
                :lesson="$lesson"
                :completed-lessons="$completedLessons"
            />

            {{-- Prawy panel: treść lekcji --}}
            <main class="lg:col-span-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                    <x-lessons.lesson-content
                        :course="$course"
                        :lesson="$lesson"
                        :is-completed="$isCompleted"
                        :current-index="$currentIndex"
                        :total-lessons="$totalLessons"
                    />

                    <x-lessons.navigation
                        :course="$course"
                        :previous-lesson="$previousLesson"
                        :next-lesson="$nextLesson"
                    />

                </div>
            </main>
        </div>
    </div>
</x-app-layout>
