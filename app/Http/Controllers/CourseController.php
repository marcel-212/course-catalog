<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    private function filteredCourses(Request $request){
        return Course::withTrashed()
            ->with('category')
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
    public function index(Request $request): View
    {
        $courses = $this->filteredCourses($request)->paginate(12);

        $categories = Category::orderBy('name')->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    public function loadMore(Request $request): JsonResponse{
        $courses = $this->filteredCourses($request)->paginate(12);

        return response()->json([
            'html' => view('courses.cards', compact('courses'))->render(),
            'hasMore' => $courses->hasMorePages(),
            'nextPage' => $courses->currentPage() + 1
        ]);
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
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'difficulty' => [
                'required',
                'in:beginner,easy,intermediate,advanced,expert'
            ]
        ]);

        $course = Course::create($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kurs został utworzony');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course): View
    {
        $course->load('category');
        $course->loadCount('lessons');
        $course->loadSum('lessons', 'estimated_time');

        $categories = Category::orderBy('name')->get();

        return view('courses.show', compact('course', 'categories'));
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
        $validated = $request->validate(
            [
                'title' => ['required', 'string', 'max:150'],
                'description' => ['required', 'string'],
                'category_id' => ['required', 'exists:categories,id'],
                'difficulty' => ['required', 'in:beginner,easy,intermediate,advanced,expert'],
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

        $course->update($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kurs został pomyślnie zaktualizowany');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.show', $course->id)
            ->with('success', 'Kurs został zarchiwizowany');
    }

    public function restore(Course $course)
    {
        $course->restore();

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kurs został przywrócony');
    }

    public function forceDestroy(string $course): RedirectResponse
    {
        $course = Course::withTrashed()->findOrFail(($course));

        $course->forceDelete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Kurs został trwale usunięty');
    }
}
