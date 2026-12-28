
<x-app-layout>
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        {{-- Nagłówek kursu i postęp --}}
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="mb-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <x-ui.button
                        :href="route('courses.show', $course)"
                        variant="ghost"
                        size="sm"
                        icon="heroicon-o-arrow-left"
                    >
                        Powrót do kursu
                    </x-ui.button>

                    <h1 class="mt-1 text-xl font-bold text-gray-900">
                        {{ $course->title }}
                    </h1>
                </div>

                <span class="text-sm font-semibold text-gray-600">
                    {{ $progress }}% egzaminów zaliczono
                </span>
            </div>

            <div class="h-2.5 w-full rounded-full bg-gray-200">
                <div
                    class="h-2.5 rounded-full bg-indigo-600 transition-all"
                    style="width: {{ $progress }}%"
                ></div>
            </div>

            <p class="mt-2 text-xs text-gray-500">
                Zaliczone {{ $passedCount }} z {{ $totalExams }} egzaminów
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

            @include('exams.partials.navigation')

            {{-- Prawy panel: egzamin --}}
            <main class="lg:col-span-8">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                    <div class="p-6 sm:p-8">

                        {{-- Informacje o egzaminie --}}
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold text-gray-900">
                                {{ $exam->title }}
                            </h2>

                            @if ($exam->description)
                                <p class="mt-3 text-gray-600">
                                    {{ $exam->description }}
                                </p>
                            @endif

                            <div class="mt-5 flex flex-wrap gap-4 text-sm text-gray-500">
                                @if ($currentAttemptNumber)
                                    <span class="inline-flex items-center gap-1">
                                        <x-heroicon-o-arrow-path class="h-5 w-5" />
                                        Próba: {{ $currentAttemptNumber }}
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1">
                                    <x-heroicon-o-question-mark-circle class="h-5 w-5" />
                                    {{ $exam->questions->count() }} pytań
                                </span>

                                <span class="inline-flex items-center gap-1">
                                    <x-heroicon-o-academic-cap class="h-5 w-5" />
                                    Próg zaliczenia: {{ $exam->passing_percentage }}%
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-gray-200 pt-6">

                            @if ($canManageCourse && ! $user->isAdmin())
                                <div class="rounded-lg border border-indigo-100 bg-indigo-50 p-4 text-sm text-indigo-900">
                                    Podgląd prowadzącego. Edycję egzaminu i jego pytań znajdziesz na stronie kursu.
                                </div>
                            @elseif (!$attempt)
                                @include('exams.partials.start-screen')
                            @elseif ($isStarted)
                                @include('exams.partials.active-attempt')
                            @elseif ($isCompleted)
                                @include('exams.partials.result-summary')
                                @include('exams.partials.answer-review')
                            @endif
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    @vite('resources/js/exam.js')
</x-app-layout>
