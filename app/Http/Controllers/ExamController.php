<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use App\Services\CourseCompletionService;
use DB;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function show(Course $course, Exam $exam): View|RedirectResponse
    {
        if ((int) $exam->course_id !== (int) $course->id) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Egzamin nie należy do tego kursu.');
        }

        $user = auth()->user();

        $canManageCourse = $user->can('manageContent', $course);

        $isEnrolledStudent = $user->isStudent()
            && $user->courses()->where('courses.id', $course->id)->exists();

        if (! $canManageCourse && ! $isEnrolledStudent) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Nie jesteś zapisany na ten kurs.');
        }

        try {
            // Ukończone lekcje użytkownika
            $completedLessons = $user->lessons()
                ->wherePivot('completed', true)
                ->pluck('lessons.id')
                ->map(fn ($id) => (int) $id)
                ->toArray();

            // Egzaminy zaliczone przez użytkownika
            $passedExamIds = $user->examAttempts()
                ->where('passed', true)
                ->whereNotNull('completed_at')
                ->pluck('exam_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->toArray();

            // Pobranie ostatniej niedokończonej próby.
            // Pobranie ostatniej aktywnej próby.
            $attempt = $user->examAttempts()
                ->with('answers')
                ->where('exam_id', $exam->id)
                ->whereNull('completed_at')
                ->latest('id')
                ->first();

            // Automatyczne zakończenie próby, jeśli upłynął czas.
            if ($attempt) {
                $deadline = $attempt->started_at
                    ->copy()
                    ->addMinutes($attempt->duration_minutes);

                if (now()->greaterThanOrEqualTo($deadline)) {
                    $this->finishAttempt($exam, $attempt);

                    // Ponowne pobranie zakończonej próby.
                    $attempt = $user->examAttempts()
                        ->with('answers')
                        ->where('exam_id', $exam->id)
                        ->whereKey($attempt->id)
                        ->first();
                }
            }

            // Jeśli nie ma aktywnej próby, pobierz ostatnią zakończoną.
            if (! $attempt) {
                $attempt = $user->examAttempts()
                    ->with('answers')
                    ->where('exam_id', $exam->id)
                    ->whereNotNull('completed_at')
                    ->latest('id')
                    ->first();
            }

            // Wymagania sprawdzamy tylko przed pierwszym rozpoczęciem.
            if (! $attempt && ! $user->isAdmin() && ! $canManageCourse) {
                $exam->load([
                    'requiredLessons',
                    'requiredExams',
                ]);

                $missingLessons = $exam->requiredLessons
                    ->filter(fn ($lesson) => ! in_array(
                        (int) $lesson->id,
                        $completedLessons
                    ));

                $missingExams = $exam->requiredExams
                    ->filter(fn ($requiredExam) => ! in_array(
                        (int) $requiredExam->id,
                        $passedExamIds
                    ));

                if ($missingLessons->isNotEmpty() || $missingExams->isNotEmpty()) {
                    $requirements = [];

                    if ($missingLessons->isNotEmpty()) {
                        $requirements[] = 'ukończyć wymagane lekcje: '
                            .$missingLessons->pluck('title')->implode(', ');
                    }

                    if ($missingExams->isNotEmpty()) {
                        $requirements[] = 'zdać wymagane egzaminy: '
                            .$missingExams->pluck('title')->implode(', ');
                    }

                    return redirect()
                        ->route('courses.show', $course)
                        ->with('error', 'Aby rozpocząć egzamin, musisz najpierw '
                            .implode(' oraz ', $requirements).'.');
                }
            }

            // Lista egzaminów do lewego panelu.
            $course->load([
                'exams.requiredLessons',
                'exams.requiredExams',
            ]);

            $isAdmin = $user->isAdmin();
            $isCompleted = $attempt && $attempt->completed_at !== null;
            $isStarted = $attempt && $attempt->completed_at === null;
            $totalExams = $course->exams->count();
            $passedCount = count($passedExamIds);
            $progress = $totalExams > 0
                ? round(($passedCount / $totalExams) * 100)
                : 0;
            $currentAttemptNumber = $attempt
                ? $user->examAttempts()
                    ->where('exam_id', $exam->id)
                    ->where(function ($query) use ($attempt) {
                        $query->where('created_at', '<', $attempt->created_at)
                            ->orWhere(function ($query) use ($attempt) {
                                $query->where('created_at', $attempt->created_at)
                                    ->where('id', '<=', $attempt->id);
                            });
                    })
                    ->count()
                : null;

            $activeExamIds = $user->examAttempts()
                ->whereIn('exam_id', $course->exams->pluck('id'))
                ->whereNull('completed_at')
                ->pluck('exam_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $examNavigationStatuses = $course->exams->mapWithKeys(
                function ($courseExam) use ($passedExamIds, $activeExamIds, $completedLessons, $isAdmin) {
                    $isPassed = in_array((int) $courseExam->id, $passedExamIds);
                    $hasRequiredLessons = $courseExam->requiredLessons->every(
                        fn ($lesson) => in_array((int) $lesson->id, $completedLessons)
                    );
                    $hasRequiredExams = $courseExam->requiredExams->every(
                        fn ($requiredExam) => in_array((int) $requiredExam->id, $passedExamIds)
                    );

                    return [$courseExam->id => [
                        'isPassed' => $isPassed,
                        'hasAttempt' => in_array((int) $courseExam->id, $activeExamIds),
                        'isAvailable' => $isAdmin || ($hasRequiredLessons && $hasRequiredExams),
                    ]];
                }
            )->all();

            // Pytania i odpowiedzi bez pola is_correct.
            // Użytkownik nie może poznać poprawnych odpowiedzi przed zakończeniem.
            $exam->load([
                'questions' => function ($query) {
                    $query->with([
                        'answers' => function ($answerQuery) {
                            $answerQuery->select([
                                'id',
                                'exam_question_id',
                                'content',
                            ]);
                        },
                    ]);
                },
            ]);

            return view('exams.show', compact(
                'course',
                'exam',
                'user',
                'attempt',
                'completedLessons',
                'passedExamIds',
                'isAdmin',
                'canManageCourse',
                'isCompleted',
                'isStarted',
                'totalExams',
                'passedCount',
                'progress',
                'currentAttemptNumber',
                'examNavigationStatuses'
            ));

        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Wystąpił błąd bazy danych podczas otwierania egzaminu.');
        }
    }

    public function submit(
        Request $request,
        Course $course,
        Exam $exam,
        ExamAttempt $attempt
    ): RedirectResponse {
        $user = auth()->user();
        if ($user->isInstructor()) {
            return back()->with('error', 'Prowadzący nie może zdawać egzaminów z własnego kursu.');
        }

        if ((int) $exam->course_id !== (int) $course->id) {
            return back()->with('error', 'Egzamin nie należy do tego kursu.');
        }

        if (
            (int) $attempt->exam_id !== (int) $exam->id ||
            (int) $attempt->user_id !== (int) $user->id
        ) {
            return back()->with('error', 'Nieprawidłowe podejście do egzaminu.');
        }

        if ($attempt->completed_at !== null) {
            return redirect()
                ->route('exams.show', [$course, $exam])
                ->with('warning', 'Ten egzamin został już zakończony.');
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['required', 'integer'],
        ]);

        try {
            $this->finishAttempt(
                $exam,
                $attempt,
                $validated['answers'] ?? []
            );
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Wystąpił błąd bazy danych podczas sprawdzania egzaminu.');
        }

        return redirect()
            ->route('exams.show', [$course, $exam])
            ->with('success', 'Egzamin został zakończony i oceniony.');
    }

    public function start(Course $course, Exam $exam): RedirectResponse
    {
        $user = auth()->user();
        if ($user->isInstructor()) {
            return back()->with('error', 'Prowadzący nie może rozpoczynać egzaminów.');
        }

        if ((int) $exam->course_id !== (int) $course->id) {
            return back()->with('error', 'Egzamin nie należy do tego kursu.');
        }

        if (! $user->isAdmin() && (! $user->isStudent() || ! $user->courses()
            ->where('courses.id', $course->id)->exists())) {
            return back()->with('error', 'Nie jesteś zapisany na ten kurs.');
        }

        try {
            // Sprawdzenie, czy użytkownik ma już niedokończoną próbę.
            $activeAttempt = $user->examAttempts()
                ->where('exam_id', $exam->id)
                ->whereNull('completed_at')
                ->latest('id')
                ->first();

            if ($activeAttempt) {
                return redirect()->route('exams.show', [$course, $exam])
                    ->with('info', 'Kontynuujesz wcześniej rozpoczęty egzamin.');
            }

            $alreadyPassed = $user->examAttempts()
                ->where('exam_id', $exam->id)
                ->where('passed', true)
                ->whereNotNull('completed_at')
                ->exists();

            if ($alreadyPassed) {
                return redirect()
                    ->route('exams.show', [$course, $exam])
                    ->with('info', 'Egzamin został już przez Ciebie zaliczony.');
            }

            // Pobranie ostatniego podejścia, które zakończyło serię i rozpoczęło przerwę.
            $lastCooldownAttempt = $user->examAttempts()
                ->where('exam_id', $exam->id)
                ->whereNotNull('cooldown_until')
                ->latest('completed_at')
                ->first();

            if ($lastCooldownAttempt && now()->lt($lastCooldownAttempt->cooldown_until)) {
                return redirect()->route('exams.show', [$course, $exam])
                    ->with(
                        'warning',
                        'Wykorzystano limit podejść. Kolejna próba będzie możliwa od: '
                        .$lastCooldownAttempt->cooldown_until->format('d.m.Y H:i')
                    );
            }

            // Liczenie podejść w aktualnej serii.
            $attemptsQuery = $user->examAttempts()
                ->where('exam_id', $exam->id)
                ->whereNotNull('completed_at');

            if ($lastCooldownAttempt) {
                $attemptsQuery->where(
                    'completed_at',
                    '>',
                    $lastCooldownAttempt->cooldown_until
                );
            }

            $attemptsCount = $attemptsQuery->count();

            if ($attemptsCount >= $exam->max_attempts) {
                return back()->with(
                    'warning',
                    'Wykorzystano limit podejść. Spróbuj ponownie po upływie przerwy.'
                );
            }

            // sprawdzenie wymagań
            if (! $user->isAdmin()) {
                $exam->load(['requiredLessons', 'requiredExams']);

                $completedLessonIds = $user->lessons()
                    ->wherePivot('completed', true)
                    ->pluck('lessons.id')
                    ->map(fn ($id) => (int) $id)
                    ->toArray();

                $passedExamIds = $user->examAttempts()
                    ->where('passed', true)
                    ->whereNotNull('completed_at')
                    ->pluck('exam_id')
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->toArray();

                $missingLessons = $exam->requiredLessons
                    ->filter(fn ($lesson) => ! in_array(
                        (int) $lesson->id,
                        $completedLessonIds
                    ));

                $missingExams = $exam->requiredExams
                    ->filter(fn ($requiredExam) => ! in_array(
                        (int) $requiredExam->id,
                        $passedExamIds
                    ));

                if ($missingLessons->isNotEmpty() || $missingExams->isNotEmpty()) {
                    return redirect()
                        ->route('courses.show', $course)
                        ->with('error', 'Nie spełniasz wymagań potrzebnych do rozpoczęcia egzaminu.');
                }
            }

            if (! $exam->questions()->exists()) {
                return back()->with('error', 'Ten egzamin nie zawiera jeszcze żadnych pytań.');
            }

            ExamAttempt::create([
                'exam_id' => $exam->id,
                'user_id' => $user->id,
                'started_at' => now(),
                'duration_minutes' => $exam->duration_minutes,
            ]);

        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Wystąpił błąd bazy danych. Nie udało się rozpocząć egzaminu.');
        }

        return redirect()
            ->route('exams.show', [$course, $exam])
            ->with('success', 'Egzamin został rozpoczęty.');
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania egzaminami tego kursu.');
        }

        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'passing_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'required_for_certificate' => ['nullable', 'boolean'],
            'position' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('exams', 'position')
                    ->where('course_id', $course->id)
                    ->withoutTrashed(),
            ],

            'required_lessons' => ['nullable', 'array'],
            'required_lessons.*' => [
                'integer',
                'distinct',
                Rule::exists('lessons', 'id')
                    ->where('course_id', $course->id),
            ],

            'required_exams' => ['nullable', 'array'],
            'required_exams.*' => [
                'integer',
                'distinct',
                Rule::exists('exams', 'id')
                    ->where('course_id', $course->id)
                    ->whereNull('deleted_at'),
            ],

            'questions' => ['required', 'array', 'min:1'],
            'questions.*.content' => ['required', 'string'],
            'questions.*.position' => ['required', 'integer', 'min:1'],
            'questions.*.answers' => ['required', 'array', 'min:2', 'max:6'],
            'questions.*.answers.*.content' => ['required', 'string'],
            'questions.*.correct_answer' => ['required', 'integer', 'min:0'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:600'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
        ], [
            'title.required' => 'Podaj tytuł egzaminu.',
            'title.max' => 'Tytuł egzaminu nie może przekraczać 150 znaków.',
            'passing_percentage.required' => 'Podaj minimalny próg zaliczenia.',
            'passing_percentage.integer' => 'Próg zaliczenia musi być liczbą całkowitą.',
            'passing_percentage.min' => 'Próg zaliczenia nie może być mniejszy niż 0%.',
            'passing_percentage.max' => 'Próg zaliczenia nie może przekraczać 100%.',
            'position.required' => 'Podaj pozycję egzaminu.',
            'position.unique' => 'Podana pozycja jest już zajęta.',
            'questions.required' => 'Dodaj przynajmniej jedno pytanie.',
            'questions.min' => 'Egzamin musi zawierać przynajmniej jedno pytanie.',
            'questions.*.content.required' => 'Podaj treść każdego pytania.',
            'questions.*.answers.required' => 'Dodaj odpowiedzi do każdego pytania.',
            'questions.*.answers.min' => 'Każde pytanie musi mieć minimum 2 odpowiedzi.',
            'questions.*.answers.max' => 'Każde pytanie może mieć maksymalnie 6 odpowiedzi.',
            'questions.*.answers.*.content.required' => 'Uzupełnij treść każdej odpowiedzi.',
            'questions.*.correct_answer.required' => 'Zaznacz poprawną odpowiedź.',
            'max_attempts.required' => 'Podaj maksymalną liczbę podejść.',
            'max_attempts.integer' => 'Liczba podejść musi być liczbą całkowitą.',
            'max_attempts.min' => 'Liczba podejść musi wynosić co najmniej 1.',
            'max_attempts.max' => 'Liczba podejść nie może przekraczać 100.',
            'duration_minutes.required' => 'Podaj czas trwania egzaminu.',
            'duration_minutes.integer' => 'Czas trwania musi być liczbą całkowitą.',
            'duration_minutes.min' => 'Czas trwania musi wynosić co najmniej 1 minutę.',
            'duration_minutes.max' => 'Czas trwania nie może przekraczać 600 minut.',
        ]);

        // Każde pytanie musi mieć dokładnie jedną poprawną odpowiedź.
        $validator->after(function ($validator) use ($request) {
            foreach ($request->input('questions', []) as $index => $question) {
                $answers = $question['answers'] ?? [];
                $correctAnswer = $question['correct_answer'] ?? null;

                if (
                    ! is_numeric($correctAnswer) ||
                    ! array_key_exists((int) $correctAnswer, $answers)
                ) {
                    $validator->errors()->add(
                        "questions.$index.correct_answer",
                        'Wybierz poprawną odpowiedź.'
                    );
                }
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'exam')
                ->withInput();
        }

        $validated = $validator->validated();

        try {
            DB::transaction(function () use ($course, $validated, $request) {
                $exam = $course->exams()->create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'passing_percentage' => $validated['passing_percentage'],
                    'position' => $validated['position'],
                ]);

                if ($request->boolean('required_for_certificate')) {
                    $course->requiredExams()->syncWithoutDetaching([$exam->id]);
                }

                // Wymagane lekcje
                $exam->requiredLessons()->sync(
                    $validated['required_lessons'] ?? []
                );

                // Wymagane egzaminy
                $exam->requiredExams()->sync(
                    $validated['required_exams'] ?? []
                );

                // Pytania i odpowiedzi
                foreach ($validated['questions'] as $questionData) {
                    $question = $exam->questions()->create([
                        'content' => $questionData['content'],
                        'position' => $questionData['position'],
                    ]);

                    foreach ($questionData['answers'] as $answerIndex => $answerData) {
                        $question->answers()->create([
                            'content' => $answerData['content'],
                            'is_correct' => (int) $questionData['correct_answer'] === $answerIndex,
                        ]);
                    }
                }
            });
        } catch (QueryException $e) {
            // report($e);
            dd([
                'message' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings(),
            ]);
            // return back()
            //     ->withInput()
            //     ->with('error', 'Wystąpił błąd bazy danych. Nie udało się dodać egzaminu.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Egzamin został pomyślnie dodany.');
    }

    public function saveDraft(
        Request $request,
        Course $course,
        Exam $exam,
        ExamAttempt $attempt
    ): JsonResponse {
        $user = auth()->user();
        if ($user->isInstructor()) {
            return response()->json([
                'message' => 'Prowadzący nie może zapisywać odpowiedzi do egzaminu.',
            ], 403);
        }

        if ((int) $exam->course_id !== (int) $course->id ||
            (int) $attempt->exam_id !== (int) $exam->id ||
            (int) $attempt->user_id !== (int) $user->id) {
            return response()->json([
                'message' => 'Nie udało się zapisać odpowiedzi.',
            ], 500);
        }

        try {
            $validated = $request->validate([
                'answers' => ['nullable', 'array'],
                'answers.*' => ['required', 'integer'],
            ]);

            DB::transaction(function () use ($exam, $attempt, $validated) {
                $lockedAttempt = ExamAttempt::whereKey($attempt->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedAttempt->completed_at !== null) {
                    throw new \RuntimeException('Egzamin został już zakończony.');
                }

                $deadline = $lockedAttempt->started_at
                    ->copy()
                    ->addMinutes($lockedAttempt->duration_minutes);

                if (now()->greaterThanOrEqualTo($deadline)) {
                    throw new \RuntimeException('Czas na rozwiązanie egzaminu upłynął.');
                }

                $questions = $exam->questions()
                    ->with('answers:id,exam_question_id')
                    ->get();

                $validAnswers = [];

                foreach ($questions as $question) {
                    $answerId = $validated['answers'][$question->id] ?? null;

                    if ($answerId === null) {
                        continue;
                    }

                    $answerExists = $question->answers->contains(
                        fn ($answer) => (int) $answer->id === (int) $answerId
                    );

                    if (! $answerExists) {
                        throw ValidationException::withMessages([
                            'answers' => 'Przesłano nieprawidłową odpowiedź.',
                        ]);
                    }

                    $validAnswers[$question->id] = (int) $answerId;
                }

                $lockedAttempt->update([
                    'answers_draft' => $validAnswers,
                ]);
            });

        } catch (QueryException $e) {
            report($e);

            return response()->json([
                'message' => 'Nie udało się zapisać odpowiedzi.',
            ], 500);
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 409);
        }

        return response()->json(['saved' => true]);
    }

    public function update(
        Request $request,
        Course $course,
        Exam $exam
    ): RedirectResponse {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania egzaminami tego kursu.');
        }

        if ((int) $exam->course_id !== (int) $course->id) {
            return back()->with('error', 'Egzamin nie należy do tego kursu.');
        }

        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'passing_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'required_for_certificate' => ['nullable', 'boolean'],
            'position' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('exams', 'position')
                    ->where('course_id', $course->id)
                    ->withoutTrashed()
                    ->ignore($exam->id),
            ],

            'required_lessons' => ['nullable', 'array'],
            'required_lessons.*' => [
                'integer',
                'distinct',
                Rule::exists('lessons', 'id')
                    ->where('course_id', $course->id),
            ],

            'required_exams' => ['nullable', 'array'],
            'required_exams.*' => [
                'integer',
                'distinct',
                Rule::exists('exams', 'id')
                    ->where('course_id', $course->id)
                    ->whereNull('deleted_at')
                    ->whereNot('id', $exam->id),
            ],

            'questions' => ['required', 'array', 'min:1'],
            'questions.*.content' => ['required', 'string'],
            'questions.*.position' => ['required', 'integer', 'min:1', 'distinct'],
            'questions.*.answers' => ['required', 'array', 'min:2', 'max:6'],
            'questions.*.answers.*.content' => ['required', 'string'],
            'questions.*.correct_answer' => ['required', 'integer', 'min:0'],
        ], [
            'title.required' => 'Podaj tytuł egzaminu.',
            'title.max' => 'Tytuł egzaminu nie może przekraczać 150 znaków.',
            'passing_percentage.required' => 'Podaj minimalny próg zaliczenia.',
            'passing_percentage.integer' => 'Próg zaliczenia musi być liczbą całkowitą.',
            'passing_percentage.min' => 'Próg zaliczenia nie może być mniejszy niż 0%.',
            'passing_percentage.max' => 'Próg zaliczenia nie może przekraczać 100%.',
            'position.required' => 'Podaj pozycję egzaminu.',
            'position.unique' => 'Podana pozycja jest już zajęta.',
            'questions.required' => 'Dodaj przynajmniej jedno pytanie.',
            'questions.min' => 'Egzamin musi zawierać przynajmniej jedno pytanie.',
            'questions.*.content.required' => 'Podaj treść każdego pytania.',
            'questions.*.answers.required' => 'Dodaj odpowiedzi do każdego pytania.',
            'questions.*.answers.min' => 'Każde pytanie musi mieć minimum 2 odpowiedzi.',
            'questions.*.answers.max' => 'Każde pytanie może mieć maksymalnie 6 odpowiedzi.',
            'questions.*.answers.*.content.required' => 'Uzupełnij treść każdej odpowiedzi.',
            'questions.*.correct_answer.required' => 'Zaznacz poprawną odpowiedź.',
        ]);

        $validator->after(function ($validator) use ($request) {
            foreach ($request->input('questions', []) as $index => $question) {
                $answers = $question['answers'] ?? [];
                $correctAnswer = $question['correct_answer'] ?? null;

                if (
                    ! is_numeric($correctAnswer) ||
                    ! array_key_exists((int) $correctAnswer, $answers)
                ) {
                    $validator->errors()->add(
                        "questions.$index.correct_answer",
                        'Wybierz poprawną odpowiedź.'
                    );
                }
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator, 'exam')
                ->withInput();
        }

        $validated = $validator->validated();

        try {
            DB::transaction(function () use ($exam, $validated, $course, $request) {
                $exam->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'passing_percentage' => $validated['passing_percentage'],
                    'position' => $validated['position'],
                ]);

                if ($request->boolean('required_for_certificate')) {
                    $course->requiredExams()->syncWithoutDetaching([$exam->id]);
                } else {
                    $course->requiredExams()->detach($exam->id);
                }

                $exam->requiredLessons()->sync(
                    $validated['required_lessons'] ?? []
                );

                $exam->requiredExams()->sync(
                    $validated['required_exams'] ?? []
                );

                $exam->attempts()
                    ->whereNull('completed_at')
                    ->delete();

                // Usunięcie dotychczasowych pytań i odpowiedzi.
                $exam->questions()->delete();

                // Utworzenie aktualnej struktury egzaminu.
                foreach ($validated['questions'] as $questionData) {
                    $question = $exam->questions()->create([
                        'content' => $questionData['content'],
                        'position' => $questionData['position'],
                    ]);

                    foreach ($questionData['answers'] as $answerIndex => $answerData) {
                        $question->answers()->create([
                            'content' => $answerData['content'],
                            'is_correct' => (int) $questionData['correct_answer'] === $answerIndex,
                        ]);
                    }
                }
            });
        } catch (QueryException $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się zaktualizować egzaminu.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Egzamin został zaktualizowany.');
    }

    public function destroy(
        CourseCompletionService $completionService,
        Course $course,
        Exam $exam
    ): RedirectResponse {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania egzaminami tego kursu.');
        }

        if ((int) $exam->course_id !== (int) $course->id) {
            abort(404);
        }

        if ($exam->trashed()) {
            return redirect()->back()
                ->with('warning', 'Ten egzamin jest już zarchiwizowany.');
        }

        try {
            DB::transaction(function () use ($exam, $course, $completionService) {
                $exam->delete();

                foreach ($course->users()->get() as $user) {
                    $completionService->refresh($user, $course);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się zarchiwizować egzaminu.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Egzamin został zarchiwizowany.');
    }

    public function restore(
        CourseCompletionService $completionService,
        Course $course,
        Exam $exam
    ): RedirectResponse {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania egzaminami tego kursu.');
        }

        if ((int) $exam->course_id !== (int) $course->id) {
            abort(404);
        }

        if (! $exam->trashed()) {
            return redirect()->back()
                ->with('warning', 'Ten egzamin nie jest zarchiwizowany.');
        }

        try {
            DB::transaction(function () use ($exam, $course, $completionService) {
                $exam->restore();

                foreach ($course->users()->get() as $user) {
                    $completionService->refresh($user, $course);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się przywrócić egzaminu.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Egzamin został przywrócony.');
    }

    public function forceDelete(
        CourseCompletionService $completionService,
        Course $course,
        Exam $exam
    ): RedirectResponse {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania egzaminami tego kursu.');
        }

        if ((int) $exam->course_id !== (int) $course->id) {
            abort(404);
        }

        try {
            DB::transaction(function () use ($exam, $course, $completionService) {
                $exam->forceDelete();

                foreach ($course->users()->get() as $user) {
                    $completionService->refresh($user, $course);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się usunąć egzaminu.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Egzamin został trwale usunięty.');
    }

    private function finishAttempt(
        Exam $exam,
        ExamAttempt $attempt,
        ?array $submittedAnswers = null
    ): void {
        DB::transaction(function () use ($exam, $attempt, $submittedAnswers) {

            $lockedAttempt = ExamAttempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAttempt->completed_at !== null) {
                return;
            }

            $deadline = $lockedAttempt->started_at
                ->copy()
                ->addMinutes($lockedAttempt->duration_minutes);

            $timeExpired = now()->greaterThanOrEqualTo($deadline);

            // Po upływie czasu zawsze korzystamy z odpowiedzi zapisanych w bazie.
            $answers = $timeExpired
                ? ($lockedAttempt->answers_draft ?? [])
                : ($submittedAnswers ?? []);

            $questions = $exam->questions()
                ->with('answers')
                ->get();

            $correctAnswers = 0;
            $totalQuestions = $questions->count();

            foreach ($questions as $question) {
                $selectedAnswerId = $answers[$question->id] ?? null;

                $selectedAnswer = null;

                if ($selectedAnswerId !== null) {
                    $selectedAnswer = $question->answers->first(
                        fn ($answer) => (int) $answer->id === (int) $selectedAnswerId
                    );

                    if (! $selectedAnswer) {
                        throw ValidationException::withMessages([
                            'answers' => 'Przesłano nieprawidłową odpowiedź.',
                        ]);
                    }
                }

                $answersSnapshot = $question->answers->map(fn ($answer) => [
                    'id' => $answer->id,
                    'content' => $answer->content,
                    'is_correct' => (bool) $answer->is_correct,
                ])->values()->toArray();

                $isCorrect = $selectedAnswer !== null
                    && $selectedAnswer->is_correct;

                if ($isCorrect) {
                    $correctAnswers++;
                }

                $lockedAttempt->answers()->create([
                    'exam_question_id' => $question->id,
                    'exam_answer_id' => $selectedAnswer?->id,
                    'question_content' => $question->content,
                    'answer_content' => $selectedAnswer?->content,
                    'is_correct' => $isCorrect,
                    'answers_snapshot' => $answersSnapshot,
                ]);
            }

            $percentage = $totalQuestions > 0
                ? round(($correctAnswers / $totalQuestions) * 100, 2)
                : 0;

            $passed = $percentage >= $exam->passing_percentage;
            $completedAt = now();

            $lastCooldownAttempt = ExamAttempt::where('user_id', $lockedAttempt->user_id)
                ->where('exam_id', $exam->id)
                ->whereNotNull('cooldown_until')
                ->latest('completed_at')
                ->first();

            $attemptsQuery = ExamAttempt::where('user_id', $lockedAttempt->user_id)
                ->where('exam_id', $exam->id)
                ->whereNotNull('completed_at');

            if ($lastCooldownAttempt) {
                $attemptsQuery->where(
                    'completed_at',
                    '>',
                    $lastCooldownAttempt->cooldown_until
                );
            }

            $attemptsInCycle = $attemptsQuery->count() + 1;

            $cooldownUntil = (! $passed && $attemptsInCycle >= (int) $exam->max_attempts)
                ? $completedAt->copy()->addHours(24)
                : null;

            $lockedAttempt->update([
                'correct_answers' => $correctAnswers,
                'total_questions' => $totalQuestions,
                'percentage' => $percentage,
                'passed' => $passed,
                'completed_at' => $completedAt,
                'cooldown_until' => $cooldownUntil,
            ]);

            $user = User::findOrFail($lockedAttempt->user_id);
            app(CourseCompletionService::class)
                ->refresh($user, $exam->course);
        });
    }
}
