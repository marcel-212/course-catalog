
<x-app-layout>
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
