
<x-app-layout>
    <div class="py-8">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <h1 class="text-2xl font-bold text-gray-800">Panel główny</h1>
                @if ($user->isAdmin())
                    <nav class="flex gap-2 rounded-lg bg-gray-100 p-1" aria-label="Widok dashboardu">
                        <span class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-indigo-700 shadow-sm">Kursant</span>
                        <a href="{{ route('dashboard', ['view' => 'instructor']) }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-white">Prowadzący</a>
                    </nav>
                @endif
            </div>

            @include('dashboard.partials.statistics', [
                'dashboardStats' => $dashboardStats,
                'courseLevelStats' => $courseLevelStats,
            ])

            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px;">

                {{-- Kontynuuj naukę --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-book-open class="w-6 h-6 text-indigo-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Kontynuuj naukę
                        </h2>
                    </div>

                    <div class="max-h-96 overflow-y-auto overscroll-contain pr-2">
                    @forelse ($nextLessons as $item)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-xs text-gray-500">
                                {{ $item['course']->title }}
                            </p>

                            <p class="text-sm font-medium text-gray-800 mb-2">
                                {{ $item['lesson']->title }}
                            </p>

                            <x-ui.button
                                :href="route('lessons.show', [$item['course'], $item['lesson']])"
                                variant="primary"
                                size="sm"
                            >
                                Przejdź do lekcji →
                            </x-ui.button>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Brak lekcji do kontynuowania.
                        </p>
                    @endforelse
                    </div>
                </section>

                {{-- Egzaminy --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-clipboard-document-check class="w-6 h-6 text-amber-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Egzaminy
                        </h2>
                    </div>

                    <div class="max-h-96 overflow-y-auto overscroll-contain pr-2">
                    @forelse ($activeAttempts->take(5) as $attempt)
                        @if ($attempt->exam && $attempt->exam->course)
                            <div class="border-b border-gray-100 py-3 last:border-0">
                                <p class="text-xs text-gray-500">
                                    {{ $attempt->exam->course->title }}
                                </p>

                                <p class="text-sm font-medium text-gray-800 mb-2">
                                    {{ $attempt->exam->title }}
                                </p>

                                <x-ui.button
                                    :href="route('exams.show', [$attempt->exam->course, $attempt->exam])"
                                    variant="primary"
                                    size="sm"
                                >
                                    Kontynuuj egzamin →
                                </x-ui.button>
                            </div>
                        @endif
                    @empty
                    @endforelse

                    @foreach ($examsToStart->take(max(0, 5 - $activeAttempts->count())) as $item)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-xs text-gray-500">
                                {{ $item['course']->title }}
                            </p>

                            <p class="text-sm font-medium text-gray-800 mb-2">
                                {{ $item['exam']->title }}
                            </p>

                            <x-ui.button
                                :href="route('exams.show', [$item['course'], $item['exam']])"
                                variant="primary"
                                size="sm"
                            >
                                Rozpocznij egzamin →
                            </x-ui.button>
                        </div>
                    @endforeach

                    @if ($activeAttempts->isEmpty() && $examsToStart->isEmpty())
                        <p class="text-sm text-gray-500">
                            Brak egzaminów do wykonania.
                        </p>
                    @endif
                    </div>
                </section>

                {{-- Ukończone kursy --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-academic-cap class="w-6 h-6 text-green-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Ukończone kursy
                        </h2>
                    </div>

                    <div class="max-h-96 overflow-y-auto overscroll-contain pr-2">
                    @forelse ($completedCourses as $course)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <div class="mb-2 flex items-center justify-between gap-3 text-sm font-medium text-gray-800">
                                <a href="{{ route('courses.show', $course) }}" class="cursor-pointer hover:text-indigo-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                                    {{ $course->title }}
                                </a>
                                <span class="shrink-0 font-semibold text-green-700">{{ $course->completion_percentage }}%</span>
                            </div>
                            <div class="mb-3 h-1.5 overflow-hidden rounded-full bg-gray-100" role="progressbar" aria-label="Ukończenie kursu {{ $course->title }}" aria-valuenow="{{ $course->completion_percentage }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="h-full rounded-full bg-green-500" style="width: {{ $course->completion_percentage }}%"></div>
                            </div>

                            <x-certificates.course :course="$course"/>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Nie masz jeszcze ukończonych kursów.
                        </p>
                    @endforelse
                    </div>
                </section>

                {{-- Aktualne kursy --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-bookmark class="w-6 h-6 text-sky-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Aktualne kursy
                        </h2>
                    </div>

                    <div class="max-h-96 overflow-y-auto overscroll-contain pr-2">
                    @forelse ($activeCourses as $course)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <div class="mb-2 flex items-center justify-between gap-3 text-sm font-medium text-gray-800">
                                {{ $course->title }}
                                <span class="shrink-0 font-semibold text-indigo-700">{{ $course->completion_percentage }}%</span>
                            </div>
                            <div class="mb-3 h-1.5 overflow-hidden rounded-full bg-gray-100" role="progressbar" aria-label="Ukończenie kursu {{ $course->title }}" aria-valuenow="{{ $course->completion_percentage }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="h-full rounded-full bg-indigo-500" style="width: {{ $course->completion_percentage }}%"></div>
                            </div>

                            <x-ui.button
                                :href="route('courses.show', $course)"
                                variant="secondary"
                                size="sm"
                            >
                                Przejdź do kursu →
                            </x-ui.button>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Nie masz aktualnie rozpoczętych kursów.
                        </p>
                    @endforelse
                    </div>
                </section>

                {{-- Kursy do rozpoczęcia --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-globe-alt class="w-6 h-6 text-purple-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Kursy do rozpoczęcia
                        </h2>
                    </div>

                    <div class="max-h-96 overflow-y-auto overscroll-contain pr-2">
                    @forelse ($availableCourses->take(5) as $course)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-sm font-medium text-gray-800 mb-1">
                                {{ $course->title }}
                            </p>

                            <p class="text-xs text-gray-500 mb-2">
                                {{ Str::limit($course->description, 90) }}
                            </p>

                            <x-ui.button
                                :href="route('courses.show', $course)"
                                variant="secondary"
                                size="sm"
                            >
                                Zobacz kurs →
                            </x-ui.button>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Brak nowych kursów do rozpoczęcia.
                        </p>
                    @endforelse
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
