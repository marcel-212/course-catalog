
<x-app-layout>
    <div class="py-8">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Panel główny
            </h1>

            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px;">

                {{-- Kontynuuj naukę --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-book-open class="w-6 h-6 text-indigo-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Kontynuuj naukę
                        </h2>
                    </div>

                    @forelse ($nextLessons as $item)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-xs text-gray-500">
                                {{ $item['course']->title }}
                            </p>

                            <p class="text-sm font-medium text-gray-800 mb-2">
                                {{ $item['lesson']->title }}
                            </p>

                            <a href="{{ route('lessons.show', [$item['course'], $item['lesson']]) }}"
                            class="text-sm font-semibold text-indigo-700 hover:underline">
                                Przejdź do lekcji →
                            </a>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Brak lekcji do kontynuowania.
                        </p>
                    @endforelse
                </section>

                {{-- Egzaminy --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-clipboard-document-check class="w-6 h-6 text-amber-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Egzaminy
                        </h2>
                    </div>

                    @forelse ($activeAttempts->take(3) as $attempt)
                        @if ($attempt->exam && $attempt->exam->course)
                            <div class="border-b border-gray-100 py-3 last:border-0">
                                <p class="text-xs text-gray-500">
                                    {{ $attempt->exam->course->title }}
                                </p>

                                <p class="text-sm font-medium text-gray-800 mb-2">
                                    {{ $attempt->exam->title }}
                                </p>

                                <a href="{{ route('exams.show', [$attempt->exam->course, $attempt->exam]) }}"
                                   class="text-sm font-semibold text-indigo-700 hover:underline">
                                    Kontynuuj egzamin →
                                </a>
                            </div>
                        @endif
                    @empty
                    @endforelse

                    @foreach ($examsToStart->take(max(0, 3 - $activeAttempts->count())) as $item)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-xs text-gray-500">
                                {{ $item['course']->title }}
                            </p>

                            <p class="text-sm font-medium text-gray-800 mb-2">
                                {{ $item['exam']->title }}
                            </p>

                            <a href="{{ route('exams.show', [$item['course'], $item['exam']]) }}"
                               class="text-sm font-semibold text-indigo-700 hover:underline">
                                Rozpocznij egzamin →
                            </a>
                        </div>
                    @endforeach

                    @if ($activeAttempts->isEmpty() && $examsToStart->isEmpty())
                        <p class="text-sm text-gray-500">
                            Brak egzaminów do wykonania.
                        </p>
                    @endif
                </section>

                {{-- Ukończone kursy --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-academic-cap class="w-6 h-6 text-green-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Ukończone kursy
                        </h2>
                    </div>

                    @forelse ($completedCourses as $course)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-sm font-medium text-gray-800 mb-2">
                                {{ $course->title }}
                            </p>

                            <x-certificates.course :course="$course"/>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Nie masz jeszcze ukończonych kursów.
                        </p>
                    @endforelse
                </section>

                {{-- Aktualne kursy --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-bookmark class="w-6 h-6 text-sky-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Aktualne kursy
                        </h2>
                    </div>

                    @forelse ($activeCourses as $course)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-sm font-medium text-gray-800 mb-2">
                                {{ $course->title }}
                            </p>

                            <a href="{{ route('courses.show', $course) }}"
                               class="text-sm font-semibold text-indigo-700 hover:underline">
                                Przejdź do kursu →
                            </a>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Nie masz aktualnie rozpoczętych kursów.
                        </p>
                    @endforelse
                </section>

                {{-- Kursy do rozpoczęcia --}}
                <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <x-heroicon-o-globe-alt class="w-6 h-6 text-purple-600"/>
                        <h2 class="font-semibold text-gray-800">
                            Kursy do rozpoczęcia
                        </h2>
                    </div>

                    @forelse ($availableCourses->take(3) as $course)
                        <div class="border-b border-gray-100 py-3 last:border-0">
                            <p class="text-sm font-medium text-gray-800 mb-1">
                                {{ $course->title }}
                            </p>

                            <p class="text-xs text-gray-500 mb-2">
                                {{ Str::limit($course->description, 90) }}
                            </p>

                            <a href="{{ route('courses.show', $course) }}"
                               class="text-sm font-semibold text-indigo-700 hover:underline">
                                Zobacz kurs →
                            </a>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Brak nowych kursów do rozpoczęcia.
                        </p>
                    @endforelse
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
