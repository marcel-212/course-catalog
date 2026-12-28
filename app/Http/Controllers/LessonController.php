<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Services\CourseCompletionService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Mews\Purifier\Facades\Purifier;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course)
    {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania lekcjami tego kursu.');
        }

        $validated = $request->validateWithBag('lesson', [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'estimated_time' => ['required', 'integer', 'min:0'],
            'position' => ['required', 'integer', 'min:1',
                Rule::unique('lessons', 'position')
                    ->where('course_id', $course->id)
                    ->withoutTrashed(),
            ],
            'required_for_certificate' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Podaj tytuł lekcji.',
            'title.max' => 'Tytuł lekcji nie może przekraczać 150 znaków.',
            'content.required' => 'Podaj treść lekcji.',
            'estimated_time.required' => 'Podaj przewidywany czas lekcji.',
            'estimated_time.integer' => 'Czas lekcji musi być liczbą całkowitą.',
            'estimated_time.min' => 'Czas lekcji nie może być ujemny.',
            'position.required' => 'Podaj pozycję lekcji.',
            'position.integer' => 'Pozycja musi być liczbą całkowitą.',
            'position.min' => 'Pozycja musi wynosić co najmniej 1.',
            'position.unique' => 'Podana pozycja jest już zajęta przez inną lekcję.',
            'required_for_certificate.boolean' => 'Nieprawidłowa wartość wymagania ukończenia kursu.',
        ]);

        $requiredForCertificate = $request->boolean('required_for_certificate');
        unset($validated['required_for_certificate']);

        $validated['content'] = Purifier::clean($validated['content']);

        try {
            DB::transaction(function () use ($course, $validated, $requiredForCertificate) {
                $lesson = $course->lessons()->create($validated);

                if ($requiredForCertificate) {
                    $course->requiredLessons()->syncWithoutDetaching($lesson->id);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się dodać lekcji.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Lekcja została pomyślnie dodana');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course, Lesson $lesson): View|RedirectResponse
    {
        if ($lesson->course_id !== $course->id) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Lekcja nie należy do kursu.');
        }

        $user = auth()->user();

        $isCourseInstructor = $user->isInstructor()
            && (int) $course->instructor_id === (int) $user->id;
        $isEnrolledStudent = $user->isStudent()
            && $user->courses()->where('courses.id', $course->id)->exists();

        if (! $user->isAdmin() && ! $isCourseInstructor && ! $isEnrolledStudent) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Nie jesteś zapisany na ten kurs.');
        }

        try {
            $course->load([
                'lessons',
                'requiredLessons',
            ]);

            $completedLessons = $user->lessons()
                ->wherePivot('completed', true)
                ->whereIn('lessons.id', $course->lessons->pluck('id'))
                ->pluck('lessons.id')
                ->map(fn ($id) => (int) $id)
                ->toArray();

            $currentIndex = $course->lessons->search(
                fn ($item) => $item->id === $lesson->id
            );
            $previousLesson = $currentIndex > 0
                ? $course->lessons[$currentIndex - 1]
                : null;
            $totalLessons = $course->lessons->count();
            $nextLesson = $currentIndex < $totalLessons - 1
                ? $course->lessons[$currentIndex + 1]
                : null;
            $isCompleted = in_array($lesson->id, $completedLessons);
            $completedCount = count($completedLessons);
            $progress = $totalLessons > 0
                ? round(($completedCount / $totalLessons) * 100)
                : 0;

            return view('lessons.show', compact(
                'course',
                'lesson',
                'completedLessons',
                'currentIndex',
                'previousLesson',
                'nextLesson',
                'isCompleted',
                'completedCount',
                'totalLessons',
                'progress'
            ));

        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Wystąpił błąd bazy danych podczas otwierania lekcji.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lesson $lesson)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseCompletionService $completionService, Request $request, Course $course, Lesson $lesson)
    {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania lekcjami tego kursu.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if ($lesson->trashed()) {
            return redirect()->back()
                ->with('warning', 'Nie można edytować zarchiwizowanej lekcji.');
        }

        $validated = $request->validateWithBag('editLesson'.$lesson->id, [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'estimated_time' => ['required', 'integer', 'min:0'],
            'position' => ['required', 'integer', 'min:1',
                Rule::unique('lessons', 'position')
                    ->where('course_id', $course->id)
                    ->ignore($lesson->id)
                    ->withoutTrashed(),
            ],
            'required_for_certificates' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Podaj tytuł lekcji.',
            'title.max' => 'Tytuł lekcji nie może przekraczać 150 znaków.',
            'content.required' => 'Podaj treść lekcji.',
            'estimated_time.required' => 'Podaj przewidywany czas lekcji.',
            'estimated_time.integer' => 'Czas lekcji musi być liczbą całkowitą.',
            'estimated_time.min' => 'Czas lekcji nie może być ujemny.',
            'position.required' => 'Podaj pozycję lekcji.',
            'position.integer' => 'Pozycja musi być liczbą całkowitą.',
            'position.min' => 'Pozycja musi wynosić co najmniej 1.',
            'position.unique' => 'Podana pozycja jest już zajęta przez inną lekcję.',
            'required_for_certificate.boolean' => 'Nieprawidłowa wartość wymagania ukończenia kursu.',
        ]);

        $requiredForCertificate = $request->boolean('required_for_certificate');
        unset($validated['required_for_certificate']);

        $validated['content'] = Purifier::clean($validated['content']);

        try {
            DB::transaction(function () use (
                $lesson,
                $course,
                $validated,
                $requiredForCertificate,
                $completionService
            ) {
                $lesson->update($validated);

                if ($requiredForCertificate) {
                    $course->requiredLessons()->syncWithoutDetaching([$lesson->id]);
                } else {
                    $course->requiredLessons()->detach($lesson->id);
                }

                foreach ($course->users()->get() as $user) {
                    $completionService->refresh($user, $course);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się zaktualizować lekcji.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Lekcja została pomyślnie zaktualizowana.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourseCompletionService $completionService, Course $course, Lesson $lesson): RedirectResponse
    {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania lekcjami tego kursu.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if ($lesson->trashed()) {
            return redirect()->back()
                ->with('warning', 'Ta lekcja jest już zarchiwizowana.');
        }

        try {
            DB::transaction(function () use ($lesson, $course, $completionService) {
                $lesson->delete();

                $users = $course->users()->get();

                foreach ($users as $user) {
                    $completionService->refresh($user, $course);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się zarchiwizować lekcji.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Lekcja została zarchiwizowana.');
    }

    public function restore(Course $course, Lesson $lesson, CourseCompletionService $completionService): RedirectResponse
    {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania lekcjami tego kursu.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if (! $lesson->trashed()) {
            return redirect()->back()
                ->with('warning', 'Ta lekcja nie jest zarchiwizowana.');
        }

        try {
            DB::transaction(function () use ($lesson, $course, $completionService) {
                $lesson->restore();

                $users = $course->users()->get();

                foreach ($users as $user) {
                    $completionService->refresh($user, $course);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się zarchiwizować lekcji.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Lekcja została przywrócona.');
    }

    public function forceDelete(Course $course, Lesson $lesson, CourseCompletionService $completionService): RedirectResponse
    {
        if (! auth()->user()->can('manageContent', $course)) {
            return back()->with('error', 'Nie masz uprawnień do zarządzania lekcjami tego kursu.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        try {
            DB::transaction(function () use ($lesson, $course, $completionService) {
                $lesson->forceDelete();

                $users = $course->users()->get();

                foreach ($users as $user) {
                    $completionService->refresh($user, $course);
                }
            });
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się trwale usunąć lekcji.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Lekcja została trwale usunięta.');
    }
}
