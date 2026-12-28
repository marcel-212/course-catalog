<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    private function filteredCourses(Request $request)
    {
        $query = Course::query();

        if (auth()->user()->isAdmin()) {
            $query->withTrashed();
        } elseif (auth()->user()->isInstructor()) {
            $query->where('instructor_id', auth()->id());
        }

        if (auth()->user()->isStudent()) {
            $query->withExists([
                'users as is_enrolled' => fn ($users) => $users->where('users.id', auth()->id()),
                'users as is_completed' => fn ($users) => $users
                    ->where('users.id', auth()->id())
                    ->where('user_courses.completed', true),
            ]);
        }

        return $query
            ->with(['category', 'instructor'])
            ->withCount('lessons')
            ->withSum('lessons', 'estimated_time')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->search.'%');
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->filled('difficulty'), function ($query) use ($request) {
                $query->where('difficulty', $request->difficulty);
            })
            ->orderBy('title');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $courses = $this->filteredCourses($request)->paginate(12);
            $categories = Category::orderBy('name')->get();
            $instructors = User::query()->where('role_id', 3)->orderBy('name')->get();

            return view('courses.index', compact('courses', 'categories', 'instructors'));
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych podczas pobierania kursów.');
        }
    }

    public function loadMore(Request $request): JsonResponse
    {
        try {
            $courses = $this->filteredCourses($request)->paginate(12);

            return response()->json([
                'html' => view('courses.partials.course-cards', compact('courses'))->render(),
                'hasMore' => $courses->hasMorePages(),
                'nextPage' => $courses->currentPage() + 1,
            ]);
        } catch (QueryException $e) {
            report($e);

            return response()->json([
                'error' => 'Wystąpił błąd bazy danych podczas pobierania kursów.',
            ], 500);
        }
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
    public function store(Request $request)
    {
        if (! auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'Nie masz uprawnień do tworzenia kursów.');
        }

        $validated = $request->validate(
            [
                'title' => ['required', 'string', 'max:150'],
                'description' => ['required', 'string'],
                'category_id' => ['required', 'exists:categories,id'],
                'instructor_id' => [
                    'required',
                    Rule::exists('users', 'id')->where('role_id', 3),
                ],
                'difficulty' => [
                    'required',
                    'in:beginner,easy,intermediate,advanced,expert',
                ],
            ],
            [
                'title.required' => 'Podaj tytuł kursu.',
                'title.max' => 'Tytuł nie może przekraczać 150 znaków.',
                'description.required' => 'Podaj opis kursu.',
                'category_id.required' => 'Wybierz kategorię kursu.',
                'category_id.exists' => 'Wybrana kategoria nie istnieje.',
                'difficulty.required' => 'Wybierz poziom trudności.',
                'difficulty.in' => 'Wybrany poziom trudności jest nieprawidłowy.',
            ]
        );
        try {
            $course = Course::create($validated);
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się utworzyć kursu.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kurs został utworzony');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        if (! $course->exists) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'Kurs nie istnieje.');
        }

        if (! auth()->user()->can('view', $course)) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'Nie masz uprawnień do wyświetlenia tego kursu.');
        }

        try {
            $canManageCourse = auth()->user()->can('manageContent', $course);
            if ($canManageCourse) {
                $course->load([
                    'category',
                    'lessons' => fn ($query) => $query->withTrashed(),
                    'exams' => fn ($query) => $query->withTrashed(),
                    'instructor',
                ]);
            } else {
                $course->load([
                    'category',
                    'lessons',
                    'exams',
                    'instructor',
                ]);
            }
            $course->loadCount('lessons');
            $course->loadSum('lessons', 'estimated_time');

            $categories = Category::orderBy('name')->get();
            $instructors = User::query()->where('role_id', 3)->orderBy('name')->get();
            $isAdmin = auth()->user()->isAdmin();

            return view('courses.show', compact('course', 'categories', 'instructors', 'canManageCourse', 'isAdmin'));
        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->route('courses.index')
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się załadować kursu.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        if (! auth()->user()->can('update', $course)) {
            return back()->with('error', 'Nie masz uprawnień do edycji tego kursu.');
        }

        $validated = $request->validate(
            [
                'title' => ['required', 'string', 'max:150'],
                'description' => ['required', 'string'],
                'category_id' => ['required', 'exists:categories,id'],
                'difficulty' => ['required', 'in:beginner,easy,intermediate,advanced,expert'],
                'instructor_id' => [
                    auth()->user()->isAdmin() ? 'required' : 'prohibited',
                    Rule::exists('users', 'id')->where('role_id', 3),
                ],
            ],
            [
                'title.required' => 'Podaj tytuł kursu.',
                'title.string' => 'Tytuł musi być tekstem.',
                'title.max' => 'Tytuł nie może przekraczać 150 znaków.',
                'description.required' => 'Podaj opis kursu.',
                'category_id.required' => 'Wybierz kategorię kursu.',
                'category_id.exists' => 'Wybrana kategoria nie istnieje.',
                'difficulty.required' => 'Wybierz poziom trudności.',
                'difficulty.in' => 'Wybrany poziom trudności jest nieprawidłowy.',
            ]
        );

        try {
            $course->update($validated);
        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->back()
                ->with('error', 'Nie udało się zaktualizować kursu');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kurs został pomyślnie zaktualizowany');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        if (! auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'Nie masz uprawnień do archiwizacji kursów.');
        }

        try {
            $course->delete();
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się zarchiwizować kursu.');
        }

        return redirect()
            ->route('courses.show', $course->id)
            ->with('success', 'Kurs został zarchiwizowany');
    }

    public function restore(Course $course)
    {
        if (! auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'Nie masz uprawnień do przywracania kursów.');
        }

        if (! $course->trashed()) {
            return redirect()->back()
                ->with('warning', 'Ten kurs nie jest zarchiwizowany.');
        }

        try {
            $course->restore();
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się przywrócić kursu.');
        }

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kurs został przywrócony');
    }

    public function forceDestroy(string $course): RedirectResponse
    {
        if (! auth()->user()->isAdmin()) {
            return redirect()
                ->back()
                ->with('error', 'Nie masz uprawnień do trwałego usuwania kursów.');
        }

        $course = Course::withTrashed()->findOrFail(($course));

        try {
            $course->forceDelete();
        } catch (QueryException $e) {
            report($e);

            return redirect()->back()
                ->with('error', 'Wystąpił błąd bazy danych. Nie udało się trwale usunąć kursu.');
        }

        $course->forceDelete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Kurs został trwale usunięty');
    }
}
