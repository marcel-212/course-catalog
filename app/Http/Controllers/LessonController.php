<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        if(!auth()->user()->isAdmin()) {
            return redirect()->back()
                ->with('error', 'Nie masz uprawnień do dodawania lekcji.');
        }
        
        $validated = $request->validateWithBag('lesson', [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'estimated_time' => ['required', 'integer', 'min:0'],
            'position' => ['required', 'integer', 'min:1',
                Rule::unique('lessons', 'position')
                    ->where('course_id', $course->id)
                    ->withoutTrashed()
            ],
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
        ]);

        $validated['content'] = Purifier::clean($validated['content']);

        try{
            $course->lessons()->create($validated);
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

        if (!$user->isAdmin() && !$user->courses()->where('courses.id', $course->id)->exists()) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Nie jesteś zapisany na ten kurs.');
        }

        try {
            $course->load([
                'lessons' => fn ($query) => $query->orderBy('position')
            ]);

            $completedLessons = $user->lessons()
                ->wherePivot('completed', true)
                ->whereIn('lessons.id', $course->lessons->pluck('id'))
                ->pluck('lessons.id')
                ->map(fn ($id) => (int) $id)
                ->toArray();

            // Sprawdzenie kolejności lekcji
            if (!$user->isAdmin()) {
                $previousLessons = $course->lessons
                    ->filter(fn ($item) => $item->position < $lesson->position);

                $allPreviousCompleted = $previousLessons->every(
                    fn ($item) => in_array((int) $item->id, $completedLessons)
                );

                if (!$allPreviousCompleted) {
                    $nextAvailableLesson = $course->lessons->first(
                        fn ($item) => !in_array((int) $item->id, $completedLessons)
                    );

                    return redirect()
                        ->route('lessons.show', [$course, $nextAvailableLesson])
                        ->with('warning', 'Najpierw ukończ poprzednie lekcje.');
                }
            }

            return view('lessons.show', compact(
                'course',
                'lesson',
                'completedLessons'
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
    public function update(Request $request, Course $course, Lesson $lesson)
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()
                ->with('error', 'Nie masz uprawnień do edycji lekcji.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if ($lesson->trashed()) {
            return redirect()->back()
                ->with('warning', 'Nie można edytować zarchiwizowanej lekcji.');
        }

        $validated = $request->validateWithBag('editLesson' . $lesson->id, [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'estimated_time' => ['required', 'integer', 'min:0'],
            'position' => ['required', 'integer', 'min:1',
                Rule::unique('lessons', 'position')
                    ->where('course_id', $course->id)
                    ->ignore($lesson->id)
                    ->withoutTrashed(),
            ]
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
        ]);

        $validated['content'] = Purifier::clean($validated['content']);

        try {
            $lesson->update($validated);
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
    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()
                ->with('error', 'Nie masz uprawnień do archiwizowania lekcji.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if ($lesson->trashed()) {
            return redirect()->back()
                ->with('warning', 'Ta lekcja jest już zarchiwizowana.');
        }

        try {
            $lesson->delete();
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się zarchiwizować lekcji.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Lekcja została zarchiwizowana.');
    }


    public function restore(Course $course, Lesson $lesson): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            return redirect()->back()
                ->with('error', 'Nie masz uprawnień do przywracania lekcji.');
        }

        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if (!$lesson->trashed()) {
            return redirect()->back()
                ->with('warning', 'Ta lekcja nie jest zarchiwizowana.');
        }

        try {
            $lesson->restore();
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się przywrócić lekcji.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Lekcja została przywrócona.');
    }

}
