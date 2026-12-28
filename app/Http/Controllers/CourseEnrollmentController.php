<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Services\CourseCompletionService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

class CourseEnrollmentController extends Controller
{
    public function store(Course $course): RedirectResponse
    {
        $user = auth()->user();
        if (! $user->isStudent()) {
            return back()->with('error', 'Tylko kursant może zapisać się na kurs.');
        }

        if ($user->courses()->where('courses.id', $course->id)->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Jesteś już zapisany na ten kurs');
        }

        try {
            $user->courses()->attach($course->id);
        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->back()
                ->with('error', 'Wystąpił błąd podczas zapisu na kurs');
        }

        return redirect()
            ->back()
            ->with('success', 'Zapisano na kurs: '.$course->name);
    }

    public function toggleLesson(CourseCompletionService $completionService, Course $course, Lesson $lesson): RedirectResponse
    {
        $user = auth()->user();
        if (! $user->isStudent()) {
            return back()->with('error', 'Nie masz uprawnień do zmiany postępu lekcji.');
        }

        if ($lesson->course_id !== $course->id) {
            return back()->with('error', 'Lekcja nie należy do kursu.');
        }

        if (! $user->courses()->where('courses.id', $course->id)->exists()) {
            return back()->with('error', 'Nie jesteś zapisany na ten kurs.');
        }

        try {
            $isCompleted = $user->lessons()
                ->where('lessons.id', $lesson->id)
                ->wherePivot('completed', true)
                ->exists();

            $user->lessons()->syncWithoutDetaching([
                $lesson->id => [
                    'completed' => ! $isCompleted,
                    'completed_at' => ! $isCompleted ? now() : null,
                ],
            ]);

            $completionService->refresh($user, $course);
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Wystąpił błąd podczas zmiany statusu lekcji.');
        }

        return back()->with(
            'success',
            $isCompleted ? 'Oznaczono lekcję jako nieukończoną.' : 'Oznaczono lekcję jako ukończoną.'
        );
    }
}
