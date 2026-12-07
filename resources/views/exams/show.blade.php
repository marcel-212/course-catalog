
<x-app-layout>
    @php
        $user = auth()->user();

        $isAdmin = $user->isAdmin();
        $isCompleted = $attempt && $attempt->completed_at !== null;
        $isStarted = $attempt && $attempt->completed_at === null;

        $totalExams = $course->exams->count();
        $passedCount = count($passedExamIds);

        $progress = $totalExams > 0
            ? round(($passedCount / $totalExams) * 100)
            : 0;
    @endphp

    <div class="min-h-screen bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 py-6">

            {{-- Nagłówek kursu i postęp --}}
            <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                <div class="mb-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <a href="{{ route('courses.show', $course) }}"
                           class="text-sm text-indigo-600 hover:text-indigo-800">
                            ← Powrót do kursu
                        </a>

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

                {{-- Lewy panel: lista egzaminów --}}
                <aside class="lg:col-span-4">
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                        <div class="border-b border-gray-200 p-5">
                            <h2 class="font-bold text-gray-900">
                                Egzaminy
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $totalExams }} egzaminów w kursie
                            </p>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach ($course->exams as $index => $item)
                                @php
                                    $itemPassed = in_array((int) $item->id, $passedExamIds);

                                    $itemAttempt = $user->examAttempts()
                                        ->where('exam_id', $item->id)
                                        ->whereNull('completed_at')
                                        ->latest()
                                        ->first();

                                    $item->loadMissing(['requiredLessons', 'requiredExams']);

                                    $hasRequiredLessons = $item->requiredLessons->every(
                                        fn ($lesson) => in_array((int) $lesson->id, $completedLessons)
                                    );

                                    $hasRequiredExams = $item->requiredExams->every(
                                        fn ($requiredExam) => in_array((int) $requiredExam->id, $passedExamIds)
                                    );

                                    $itemAvailable = $isAdmin || ($hasRequiredLessons && $hasRequiredExams);

                                    $isCurrent = $item->id === $exam->id;
                                @endphp

                                <a
                                    href="{{ route('exams.show', [$course, $item]) }}"
                                    class="flex items-start gap-3 border-l-4 p-4 transition
                                    {{ $isCurrent
                                        ? 'border-indigo-600 bg-indigo-50'
                                        : 'border-transparent hover:bg-gray-50' }}"
                                >
                                    <div class="mt-0.5 shrink-0">
                                        @if ($itemPassed)
                                            <x-heroicon-s-check-circle class="h-6 w-6 text-green-600" />
                                        @elseif ($itemAttempt)
                                            <x-heroicon-o-pencil-square class="h-6 w-6 text-indigo-600" />
                                        @elseif ($itemAvailable)
                                            <x-heroicon-o-play-circle class="h-6 w-6 text-gray-400" />
                                        @else
                                            <x-heroicon-o-lock-closed class="h-6 w-6 text-gray-400" />
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="mb-1 text-xs text-gray-400">
                                            Egzamin {{ $index + 1 }}
                                        </p>

                                        <p class="text-sm font-medium
                                            {{ $isCurrent ? 'text-indigo-700' : 'text-gray-800' }}">
                                            {{ $item->title }}
                                        </p>

                                        @if ($itemPassed)
                                            <span class="mt-1 inline-block text-xs text-green-600">
                                                Zaliczone
                                            </span>
                                        @elseif ($itemAttempt)
                                            <span class="mt-1 inline-block text-xs text-indigo-600">
                                                Rozpoczęty
                                            </span>
                                        @elseif ($itemAvailable)
                                            <span class="mt-1 inline-block text-xs text-gray-500">
                                                Dostępny
                                            </span>
                                        @else
                                            <span class="mt-1 inline-block text-xs text-gray-500">
                                                Zablokowany
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>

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

                                {{-- Egzamin jeszcze nierozpoczęty --}}
                                @if (!$attempt)

                                    <div class="py-8 text-center">
                                        <x-heroicon-o-document-check class="mx-auto h-16 w-16 text-indigo-500" />

                                        <h3 class="mt-4 text-xl font-bold text-gray-900">
                                            Gotowy do rozpoczęcia?
                                        </h3>

                                        <p class="mx-auto mt-2 max-w-lg text-sm text-gray-500">
                                            Po rozpoczęciu egzaminu zobaczysz pytania i będziesz mógł
                                            zaznaczyć po jednej odpowiedzi do każdego z nich.
                                        </p>

                                        <form
                                            action="{{ route('exams.start', [$course, $exam]) }}"
                                            method="POST"
                                            class="mt-6"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-6 py-3 font-medium text-white transition hover:bg-indigo-700"
                                            >
                                                <x-heroicon-o-play class="h-5 w-5" />
                                                Rozpocznij egzamin
                                            </button>
                                        </form>
                                    </div>

                                {{-- Egzamin rozpoczęty --}}
                                @elseif ($isStarted)

                                    <div class="mb-6 rounded-lg border border-indigo-200 bg-indigo-50 p-4">
                                        <div class="flex items-center gap-2 text-indigo-800">
                                            <x-heroicon-o-pencil-square class="h-5 w-5" />
                                            <span class="font-semibold">
                                                Egzamin w trakcie
                                                @php
                                                    $deadline = $attempt->started_at
                                                        ->copy()
                                                        ->addMinutes($attempt->duration_minutes);

                                                    $remainingSeconds = max(0, $deadline->timestamp - now()->timestamp);
                                                @endphp
                                                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                                                    <div class="flex items-center justify-between">
                                                        <span class="font-semibold text-red-800">
                                                            Pozostały czas
                                                        </span>

                                                        <span
                                                            id="exam-timer"
                                                            data-seconds="{{ $remainingSeconds }}"
                                                            class="text-2xl font-bold tabular-nums text-red-700"
                                                        >
                                                            --:--
                                                        </span>
                                                    </div>
                                                </div>
                                            </span>
                                        </div>

                                        <p class="mt-1 text-sm text-indigo-700">
                                            Zaznacz odpowiedzi na pytania, a następnie zakończ egzamin.
                                        </p>
                                    </div>

                                    <form
                                        action="{{ route('exams.submit', [$course, $exam, $attempt]) }}"
                                        method="POST"
                                        id="exam-form"
                                        data-save-url="{{ route('exams.saveDraft', [$course, $exam, $attempt]) }}"
                                    >
                                        @csrf

                                        <div class="space-y-8">
                                            @foreach ($exam->questions as $questionIndex => $question)
                                                <div class="rounded-xl border border-gray-200 p-5">

                                                    <h3 class="mb-4 font-semibold text-gray-900">
                                                        <span class="mr-2 text-indigo-600">
                                                            {{ $questionIndex + 1 }}.
                                                        </span>
                                                        {{ $question->content }}
                                                    </h3>

                                                    <div class="space-y-3">
                                                        @foreach ($question->answers as $answer)
                                                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-indigo-300 hover:bg-indigo-50">

                                                                <input
                                                                    type="radio"
                                                                    name="answers[{{ $question->id }}]"
                                                                    value="{{ $answer->id }}"
                                                                    @checked(old('answers.'.$question->id, ($attempt->answers_draft ?? [])[$question->id] ?? null) == $answer->id)
                                                                    class="mt-1 border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                                >

                                                                <span class="text-sm text-gray-700">
                                                                    {{ $answer->content }}
                                                                </span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        @if ($errors->any())
                                            <div class="mt-6 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                                                @foreach ($errors->all() as $error)
                                                    <p>{{ $error }}</p>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="mt-8 border-t border-gray-200 pt-6">
                                            <button
                                                type="submit"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-green-600 px-6 py-3 font-medium text-white transition hover:bg-green-700 sm:w-auto"
                                            >
                                                <x-heroicon-s-check-circle class="h-5 w-5" />
                                                Zakończ egzamin i sprawdź wynik
                                            </button>
                                        </div>
                                    </form>

                                {{-- Egzamin zakończony: wynik --}}
                                @elseif ($isCompleted)

                                    <div class="rounded-xl border p-6 text-center
                                        {{ $attempt->passed
                                            ? 'border-green-200 bg-green-50'
                                            : 'border-red-200 bg-red-50' }}"
                                    >
                                        @if ($attempt->passed)
                                            <x-heroicon-s-check-circle class="mx-auto h-14 w-14 text-green-600" />

                                            <h3 class="mt-3 text-2xl font-bold text-green-800">
                                                Egzamin zaliczony!
                                            </h3>
                                        @else
                                            <x-heroicon-s-x-circle class="mx-auto h-14 w-14 text-red-600" />

                                            <h3 class="mt-3 text-2xl font-bold text-red-800">
                                                Egzamin niezaliczony
                                            </h3>
                                        @endif

                                        <p class="mt-2 text-sm text-gray-600">
                                            Twój wynik:
                                        </p>

                                        <p class="mt-1 text-4xl font-bold
                                            {{ $attempt->passed ? 'text-green-700' : 'text-red-700' }}">
                                            {{ number_format((float) $attempt->percentage, 2) }}%
                                        </p>

                                        <div class="mt-5 flex flex-wrap justify-center gap-6 text-sm text-gray-600">
                                            <span>
                                                Poprawne odpowiedzi:
                                                <strong>{{ $attempt->correct_answers }}</strong>
                                            </span>

                                            <span>
                                                Wszystkie pytania:
                                                <strong>{{ $attempt->total_questions }}</strong>
                                            </span>

                                            <span>
                                                Wymagany wynik:
                                                <strong>{{ $exam->passing_percentage }}%</strong>
                                            </span>
                                        </div>
                                    </div>

                                    @if (!$attempt->passed)
                                        <div class="mt-6 text-center">
                                            <form
                                                action="{{ route('exams.start', [$course, $exam]) }}"
                                                method="POST"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-6 py-3
                                                        font-semibold text-white shadow-sm transition hover:bg-indigo-700
                                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                                >
                                                    <x-heroicon-o-arrow-path class="h-5 w-5" />
                                                    Podejdź ponownie
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                    {{-- Przegląd odpowiedzi --}}
                                    <div class="mt-8">
                                        <h3 class="mb-5 text-xl font-bold text-gray-900">
                                            Przegląd odpowiedzi
                                        </h3>

                                        <div class="space-y-6">
                                            @foreach ($attempt->answers as $answerIndex => $attemptAnswer)
                                                <div class="rounded-xl border border-gray-200 p-5">

                                                    <h4 class="mb-4 font-semibold text-gray-900">
                                                        {{ $answerIndex + 1 }}.
                                                        {{ $attemptAnswer->question_content }}
                                                    </h4>

                                                    <div class="space-y-2">
                                                        @foreach ($attemptAnswer->answers_snapshot ?? [] as $snapshotAnswer)
                                                            @php
                                                                $wasSelected = $attemptAnswer->exam_answer_id !== null
                                                                    ? (int) $attemptAnswer->exam_answer_id === (int) ($snapshotAnswer['id'] ?? 0)
                                                                    : $attemptAnswer->answer_content === $snapshotAnswer['content'];

                                                                $isCorrectAnswer = (bool) $snapshotAnswer['is_correct'];
                                                            @endphp

                                                            <div class="flex items-start gap-3 rounded-lg border p-3
                                                                {{ $isCorrectAnswer
                                                                    ? 'border-green-300 bg-green-50'
                                                                    : ($wasSelected ? 'border-red-300 bg-red-50' : 'border-gray-200') }}"
                                                            >
                                                                <div class="mt-0.5 shrink-0">
                                                                    @if ($isCorrectAnswer)
                                                                        <x-heroicon-s-check-circle class="h-5 w-5 text-green-600" />
                                                                    @elseif ($wasSelected)
                                                                        <x-heroicon-s-x-circle class="h-5 w-5 text-red-600" />
                                                                    @else
                                                                        <span class="block h-5 w-5 rounded-full border border-gray-300"></span>
                                                                    @endif
                                                                </div>

                                                                <div class="min-w-0">
                                                                    <p class="text-sm
                                                                        {{ $isCorrectAnswer ? 'font-medium text-green-800' : ($wasSelected ? 'font-medium text-red-800' : 'text-gray-700') }}">
                                                                        {{ $snapshotAnswer['content'] }}
                                                                    </p>

                                                                    @if ($wasSelected)
                                                                        <span class="mt-1 block text-xs text-gray-500">
                                                                            Twoja odpowiedź
                                                                        </span>
                                                                    @endif

                                                                    @if ($isCorrectAnswer)
                                                                        <span class="mt-1 block text-xs font-medium text-green-700">
                                                                            Poprawna odpowiedź
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                    @if (!$attemptAnswer->is_correct)
                                                        <p class="mt-3 text-sm font-medium text-red-600">
                                                            Odpowiedź niepoprawna
                                                        </p>
                                                    @else
                                                        <p class="mt-3 text-sm font-medium text-green-600">
                                                            Odpowiedź poprawna
                                                        </p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                @endif
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>

    @vite('resources/js/exam.js')
</x-app-layout>
