@php
    $exam = $exam ?? null;
    $errorBag = $errors->getBag('exam');

    $modalName = $exam
        ? 'edit-exam-' . $exam->id
        : 'create-exam';

    $fieldPrefix = $exam
        ? 'exam-' . $exam->id
        : 'new-exam';

    $initialQuestions = old('questions', $exam
        ? $exam->questions->map(fn ($question) => [
            'content' => $question->content,
            'answers' => $question->answers->map(fn ($answer) => [
                'content' => $answer->content,
                'is_correct' => $answer->is_correct ? '1' : '0',
            ])->values()->all(),
        ])->values()->all()
        : [
            [
                'content' => '',
                'answers' => [
                    ['content' => '', 'is_correct' => '1'],
                    ['content' => '', 'is_correct' => '0'],
                ],
            ],
        ]
    );

    $selectedLessons = old(
        'required_lessons',
        $exam
            ? \Illuminate\Support\Facades\DB::table('exam_required_lessons')
                ->where('exam_id', $exam->id)
                ->pluck('lesson_id')
                ->all()
            : []
    );

    $selectedExams = old(
        'required_exams',
        $exam ? $exam->requiredExams->pluck('id')->all() : []
    );

    $requiredForCertificate = old(
        'required_for_certificate',
        $exam ? $course->requiredExams->contains('id', $exam->id) : false
    );

    $availableLessons = $course->lessons()
        ->withTrashed()
        ->get();
@endphp

<div x-data="examForm(@js($initialQuestions))">
    <x-ui.button
        type="button"
        variant="secondary"
        size="sm"
        x-on:click.prevent="$dispatch('open-modal', '{{ $modalName }}')"
        class="w-full"
    >
        {{ $exam ? 'Edytuj egzamin' : 'Dodaj egzamin' }}
    </x-ui.button>

    <x-ui.modal
        :name="$modalName"
        focusable
        :show="$errorBag->any()"
    >
        <div class="max-h-[90vh] overflow-y-auto p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $exam ? 'Edytuj egzamin' : 'Dodaj nowy egzamin' }}
                </h2>
            </div>

            <form
                action="{{ $exam
                    ? route('exams.update', [$course, $exam])
                    : route('exams.store', $course) }}"
                method="POST"
                novalidate
            >
                @csrf

                @if($exam)
                    @method('PUT')
                @endif

                @if($errorBag->any())
                <div class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">
                        Formularz zawiera błędy:
                    </p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errorBag->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                <div class="space-y-6">

                    {{-- Tytuł --}}
                    <div>
                        <label for="{{ $fieldPrefix }}-title" class="mb-2 block text-sm font-medium text-gray-700">
                            Tytuł egzaminu
                        </label>

                        <input
                            type="text"
                            id="{{ $fieldPrefix }}-title"
                            name="title"
                            value="{{ old('title', $exam?->title) }}"
                            maxlength="150"
                            placeholder="Np. Egzamin końcowy"
                            @class([
                                'w-full rounded-xl shadow-sm focus:ring-indigo-500',
                                'border-red-500' => $errorBag->has('title'),
                                'border-gray-300 focus:border-indigo-500' => !$errorBag->has('title'),
                            ])
                        >

                        @error('title', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Opis --}}
                    <div>
                        <label for="{{ $fieldPrefix }}-description" class="mb-2 block text-sm font-medium text-gray-700">
                            Opis egzaminu
                        </label>

                        <textarea
                            id="{{ $fieldPrefix }}-description"
                            name="description"
                            rows="3"
                            placeholder="Opis egzaminu..."
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('description', $exam?->description) }}</textarea>

                        @error('description', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Próg zaliczenia --}}
                    <div>
                        <label for="{{ $fieldPrefix }}-passing-percentage" class="mb-2 block text-sm font-medium text-gray-700">
                            Minimalny próg zaliczenia (%)
                        </label>

                        <input
                            type="number"
                            id="{{ $fieldPrefix }}-passing-percentage"
                            name="passing_percentage"
                            min="0"
                            max="100"
                            value="{{ old('passing_percentage', $exam?->passing_percentage ?? 60) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        @error('passing_percentage', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Limit podejść --}}
                    <div>
                        <label
                            for="{{ $fieldPrefix }}-max-attempts"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Maksymalna liczba podejść
                        </label>

                        <input
                            type="number"
                            id="{{ $fieldPrefix }}-max-attempts"
                            name="max_attempts"
                            min="1"
                            max="100"
                            value="{{ old('max_attempts', $exam?->max_attempts ?? 3) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        @error('max_attempts', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Czas trwania --}}
                    <div>
                        <label
                            for="{{ $fieldPrefix }}-duration-minutes"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Czas trwania egzaminu (minuty)
                        </label>

                        <input
                            type="number"
                            id="{{ $fieldPrefix }}-duration-minutes"
                            name="duration_minutes"
                            min="1"
                            max="600"
                            value="{{ old('duration_minutes', $exam?->duration_minutes ?? 30) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        @error('duration_minutes', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pozycja egzaminu --}}
                    <div>
                        <label for="{{ $fieldPrefix }}-position" class="mb-2 block text-sm font-medium text-gray-700">
                            Pozycja egzaminu
                        </label>

                        <input
                            type="number"
                            id="{{ $fieldPrefix }}-position"
                            name="position"
                            min="1"
                            value="{{ old('position', $exam?->position ?? ($course->exams->count() + 1)) }}"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        @error('position', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Wymagane lekcje --}}
                    <div>
                        <h3 class="mb-3 font-semibold text-gray-900">
                            Wymagane ukończone lekcje
                        </h3>

                        <div class="space-y-2 rounded-xl border border-gray-200 p-4">
                            @forelse($availableLessons as $lesson)
                                <label class="flex items-center gap-2 text-sm text-gray-700">
                                    <input
                                        type="checkbox"
                                        name="required_lessons[]"
                                        value="{{ $lesson->id }}"
                                        @checked(in_array($lesson->id, $selectedLessons))
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                    >

                                    {{ $lesson->title }}
                                    @if ($lesson->trashed())
                                        <span class="ml-1 text-xs text-gray-400">(archiwalna)</span>
                                    @endif
                                </label>
                            @empty
                                <p class="text-sm text-gray-500">
                                    Kurs nie posiada jeszcze lekcji.
                                </p>
                            @endforelse
                        </div>

                        @error('required_lessons', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Wymagane egzaminy --}}
                    <div>
                        <h3 class="mb-3 font-semibold text-gray-900">
                            Wymagane zdane egzaminy
                        </h3>

                        <div class="space-y-2 rounded-xl border border-gray-200 p-4">
                            @forelse($course->exams->where('id', '!=', $exam?->id) as $requiredExam)
                                <label class="flex items-center gap-2 text-sm text-gray-700">
                                    <input
                                        type="checkbox"
                                        name="required_exams[]"
                                        value="{{ $requiredExam->id }}"
                                        @checked(in_array($requiredExam->id, $selectedExams))
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                    >

                                    {{ $requiredExam->title }}
                                </label>
                            @empty
                                <p class="text-sm text-gray-500">
                                    Kurs nie posiada jeszcze innych egzaminów.
                                </p>
                            @endforelse
                        </div>

                        @error('required_exams', 'exam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Wymaganie do certyfikatu --}}
                    <div class="rounded-xl border border-gray-200 p-4">
                        <label class="flex items-center gap-3">
                            <input
                                type="checkbox"
                                name="required_for_certificate"
                                value="1"
                                @checked((bool) $requiredForCertificate)
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            >

                            <span class="text-sm font-medium text-gray-700">
                                Egzamin wymagany do uzyskania certyfikatu
                            </span>
                        </label>

                        <p class="mt-2 text-sm text-gray-500">
                            Użytkownik będzie musiał zdać ten egzamin, aby ukończyć kurs i uzyskać certyfikat.
                        </p>
                    </div>

                    {{-- Pytania --}}
                    <div class="border-t border-gray-200 pt-6">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900">
                                Pytania egzaminacyjne
                            </h3>

                            <x-ui.button
                                type="button"
                                variant="primary"
                                size="sm"
                                x-on:click="addQuestion()"
                            >
                                + Dodaj pytanie
                            </x-ui.button>
                        </div>

                        <div class="space-y-5">
                            <template x-for="(question, questionIndex) in questions" :key="question.id">
                                <div class="rounded-xl border border-gray-200 p-4">

                                    {{-- Nagłówek pytania --}}
                                    <div class="mb-4 flex items-center justify-between">
                                        <h4 class="font-semibold text-gray-900">
                                            Pytanie <span x-text="questionIndex + 1"></span>
                                        </h4>

                                        <div class="flex items-center gap-2">
                                            <x-ui.button
                                                type="button"
                                                variant="secondary"
                                                size="icon"
                                                x-on:click="moveQuestion(questionIndex, -1)"
                                                x-bind:disabled="questionIndex === 0"
                                                title="Przenieś wyżej"
                                                aria-label="Przenieś pytanie wyżej"
                                                icon="heroicon-o-arrow-up"
                                            >
                                            </x-ui.button>

                                            <x-ui.button
                                                type="button"
                                                variant="secondary"
                                                size="icon"
                                                x-on:click="moveQuestion(questionIndex, 1)"
                                                x-bind:disabled="questionIndex === questions.length - 1"
                                                title="Przenieś niżej"
                                                aria-label="Przenieś pytanie niżej"
                                                icon="heroicon-o-arrow-down"
                                            >
                                            </x-ui.button>

                                            <x-ui.button
                                                type="button"
                                                variant="danger"
                                                size="sm"
                                                x-on:click="removeQuestion(questionIndex)"
                                                x-bind:disabled="questions.length === 1"
                                            >
                                                Usuń
                                            </x-ui.button>
                                        </div>
                                    </div>

                                    {{-- Treść pytania --}}
                                    <div class="mb-4">
                                        <label class="mb-2 block text-sm font-medium text-gray-700">
                                            Treść pytania
                                        </label>

                                        <textarea
                                            x-model="question.content"
                                            x-bind:name="`questions[${questionIndex}][content]`"
                                            rows="2"
                                            placeholder="Wpisz treść pytania..."
                                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        ></textarea>
                                    </div>

                                    <input
                                        type="hidden"
                                        x-bind:name="`questions[${questionIndex}][position]`"
                                        x-bind:value="questionIndex + 1"
                                    >

                                    {{-- Odpowiedzi --}}
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between">
                                            <h5 class="text-sm font-semibold text-gray-800">
                                                Odpowiedzi
                                            </h5>

                                            <span class="text-xs text-gray-500">
                                                Zaznacz jedną poprawną odpowiedź
                                            </span>
                                        </div>

                                        <template x-for="(answer, answerIndex) in question.answers" :key="answer.id">
                                            <div class="flex items-center gap-2">
                                                <input
                                                    type="radio"
                                                    x-bind:name="`questions[${questionIndex}][correct_answer]`"
                                                    x-bind:value="answerIndex"
                                                    x-model="question.correctAnswer"
                                                    class="border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                    title="Poprawna odpowiedź"
                                                >

                                                <input
                                                    type="text"
                                                    x-model="answer.content"
                                                    x-bind:name="`questions[${questionIndex}][answers][${answerIndex}][content]`"
                                                    placeholder="Treść odpowiedzi..."
                                                    class="min-w-0 flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                >

                                                <x-ui.button
                                                    type="button"
                                                    variant="danger"
                                                    size="icon"
                                                    x-on:click="removeAnswer(questionIndex, answerIndex)"
                                                    x-bind:disabled="question.answers.length <= 2"
                                                    title="Usuń odpowiedź"
                                                    aria-label="Usuń odpowiedź"
                                                    icon="heroicon-o-x-mark"
                                                >
                                                </x-ui.button>
                                            </div>
                                        </template>

                                        <x-ui.button
                                            type="button"
                                            variant="ghost"
                                            size="sm"
                                            x-on:click="addAnswer(questionIndex)"
                                            x-bind:disabled="question.answers.length >= 6"
                                        >
                                            + Dodaj odpowiedź
                                        </x-ui.button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        @error('questions', 'exam')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @error('questions.*.content', 'exam')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <x-ui.secondary-button
                        type="button"
                        x-on:click="$dispatch('close')"
                    >
                        Anuluj
                    </x-ui.secondary-button>

                    <x-ui.primary-button>
                        {{ $exam ? 'Zapisz zmiany' : 'Dodaj egzamin' }}
                    </x-ui.primary-button>
                </div>
            </form>
        </div>
    </x-ui.modal>
</div>

<script>
    function examForm(initialQuestions) {

        return {
            questions: initialQuestions.map((question, index) => {
                const answers = (question.answers || []).map((answer, answerIndex) => ({
                    id: `${Date.now()}-${index}-${answerIndex}`,
                    content: answer.content || '',
                }));

                let correctAnswer = question.correct_answer ?? 0;

                if (question.correct_answer === undefined) {
                    const correctIndex = (question.answers || []).findIndex(
                        answer => answer.is_correct == 1
                    );

                    correctAnswer = correctIndex >= 0 ? correctIndex : 0;
                }

                return {
                    id: `${Date.now()}-${index}`,
                    content: question.content || '',
                    answers,
                    correctAnswer: String(correctAnswer),
                };
            }),

            addQuestion() {
                this.questions.push({
                    id: `${Date.now()}-${Math.random()}`,
                    content: '',
                    answers: [
                        { id: `${Date.now()}-a`, content: '' },
                        { id: `${Date.now()}-b`, content: '' },
                    ],
                    correctAnswer: '0',
                });
            },

            removeQuestion(index) {
                if (this.questions.length > 1) {
                    this.questions.splice(index, 1);
                }
            },

            moveQuestion(index, direction) {
                const newIndex = index + direction;

                if (newIndex < 0 || newIndex >= this.questions.length) {
                    return;
                }

                const question = this.questions.splice(index, 1)[0];
                this.questions.splice(newIndex, 0, question);
            },

            addAnswer(questionIndex) {
                const answers = this.questions[questionIndex].answers;

                if (answers.length < 6) {
                    answers.push({
                        id: `${Date.now()}-${Math.random()}`,
                        content: '',
                    });
                }
            },

            removeAnswer(questionIndex, answerIndex) {
                const question = this.questions[questionIndex];

                if (question.answers.length <= 2) {
                    return;
                }

                question.answers.splice(answerIndex, 1);

                if (Number(question.correctAnswer) === answerIndex) {
                    question.correctAnswer = '0';
                } else if (Number(question.correctAnswer) > answerIndex) {
                    question.correctAnswer = String(Number(question.correctAnswer) - 1);
                }
            },
        };
    }
</script>
