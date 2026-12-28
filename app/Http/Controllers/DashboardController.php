<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Services\CourseCompletionService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, CourseCompletionService $completionService): View
    {
        /** @var User $user */
        $user = $request->user();

        if ($this->resolveDashboardView($request, $user) === 'instructor') {
            return $this->instructorDashboard($user);
        }

        return $this->studentDashboard($user, $completionService);
    }

    private function resolveDashboardView(Request $request, User $user): string
    {
        if ($user->isAdmin() && $request->has('view')) {
            $request->session()->put(
                'admin_dashboard_view',
                $request->query('view') === 'instructor' ? 'instructor' : 'student',
            );
        }

        if ($user->isAdmin()) {
            return $request->session()->get('admin_dashboard_view') === 'instructor'
                ? 'instructor'
                : 'student';
        }

        return $user->isInstructor() ? 'instructor' : 'student';
    }

    private function instructorDashboard(User $user): View
    {
        $courses = Course::query()
            ->with(['category', 'instructor'])
            ->withCount('users')
            ->withCount([
                'users as completed_users_count' => fn ($query) => $query->where('user_courses.completed', true),
            ])
            ->when(! $user->isAdmin(), fn ($query) => $query->where('instructor_id', $user->id))
            ->orderBy('title')
            ->get();

        foreach ($courses as $course) {
            $course->completion_percentage = $this->percentage(
                (int) $course->completed_users_count,
                (int) $course->users_count,
            );
        }

        $totalEnrollments = (int) $courses->sum('users_count');
        $completedEnrollments = (int) $courses->sum('completed_users_count');
        $instructorStats = [
            'courses' => $courses->count(),
            'enrollments' => $totalEnrollments,
            'completed_enrollments' => $completedEnrollments,
            'completion_percentage' => $this->percentage($completedEnrollments, $totalEnrollments),
        ];

        return view('dashboard.instructor', compact('user', 'courses', 'instructorStats'));
    }

    private function studentDashboard(User $user, CourseCompletionService $completionService): View
    {
        $enrolledCourses = $user->courses()
            ->with(['lessons', 'exams', 'requiredLessons', 'requiredExams'])
            ->get();
        $activeAttempts = $user->examAttempts()
            ->with('exam.course')
            ->whereNull('completed_at')
            ->latest('started_at')
            ->get();
        $passedExamIds = $this->passedExamIds($user);
        $completedLessonIds = $this->completedLessonIds($user);

        $this->setCourseCompletionPercentages($enrolledCourses, $completedLessonIds, $passedExamIds);

        $nextLessons = $this->nextLessons($enrolledCourses, $completedLessonIds);
        $examsToStart = $this->examsToStart(
            $user,
            $enrolledCourses,
            $activeAttempts,
            $completedLessonIds,
            $passedExamIds,
        );

        $completedCourses = $enrolledCourses
            ->filter(fn (Course $course) => $completionService->isCompleted($user, $course));
        $activeCourses = $enrolledCourses
            ->reject(fn (Course $course) => $completionService->isCompleted($user, $course));
        $dashboardStats = $this->studentStatistics($user, $enrolledCourses, $completedCourses);
        $courseLevelStats = collect(Course::difficultyOptions())
            ->map(fn (string $label, string $difficulty) => [
                'label' => $label,
                'count' => $enrolledCourses->where('difficulty', $difficulty)->count(),
            ]);
        $availableCourses = Course::query()
            ->whereNotIn('id', $enrolledCourses->pluck('id'))
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'nextLessons',
            'activeAttempts',
            'examsToStart',
            'completedCourses',
            'availableCourses',
            'activeCourses',
            'dashboardStats',
            'courseLevelStats',
        ));
    }

    /** @return array<int, int> */
    private function completedLessonIds(User $user): array
    {
        return $user->lessons()
            ->wherePivot('completed', true)
            ->pluck('lessons.id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /** @return array<int, int> */
    private function passedExamIds(User $user): array
    {
        return $user->examAttempts()
            ->where('passed', true)
            ->whereNotNull('completed_at')
            ->pluck('exam_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function setCourseCompletionPercentages(
        EloquentCollection $courses,
        array $completedLessonIds,
        array $passedExamIds,
    ): void {
        foreach ($courses as $course) {
            $completedRequiredLessons = $course->requiredLessons
                ->whereIn('id', $completedLessonIds)
                ->count();
            $completedRequiredExams = $course->requiredExams
                ->whereIn('id', $passedExamIds)
                ->count();
            $totalRequirements = $course->requiredLessons->count() + $course->requiredExams->count();

            $course->completion_percentage = $this->percentage(
                $completedRequiredLessons + $completedRequiredExams,
                $totalRequirements,
            );
        }
    }

    private function nextLessons(EloquentCollection $courses, array $completedLessonIds): Collection
    {
        $nextLessons = collect();

        foreach ($courses as $course) {
            $lesson = $course->lessons
                ->whereNotIn('id', $completedLessonIds)
                ->first();

            if ($lesson) {
                $nextLessons->push([
                    'course' => $course,
                    'lesson' => $lesson,
                ]);
            }

            if ($nextLessons->count() >= 5) {
                break;
            }
        }

        return $nextLessons;
    }

    private function examsToStart(
        User $user,
        EloquentCollection $courses,
        EloquentCollection $activeAttempts,
        array $completedLessonIds,
        array $passedExamIds,
    ): Collection {
        $examsToStart = collect();

        foreach ($courses as $course) {
            foreach ($course->exams as $exam) {
                if (in_array((int) $exam->id, $passedExamIds)
                    || $activeAttempts->contains('exam_id', $exam->id)) {
                    continue;
                }

                $lastCooldownAttempt = $user->examAttempts()
                    ->where('exam_id', $exam->id)
                    ->whereNotNull('cooldown_until')
                    ->latest('completed_at')
                    ->first();

                if ($lastCooldownAttempt && now()->lt($lastCooldownAttempt->cooldown_until)) {
                    continue;
                }

                $attemptsQuery = $user->examAttempts()
                    ->where('exam_id', $exam->id)
                    ->whereNotNull('completed_at');

                if ($lastCooldownAttempt) {
                    $attemptsQuery->where('completed_at', '>', $lastCooldownAttempt->cooldown_until);
                }

                if ($attemptsQuery->count() >= $exam->max_attempts) {
                    continue;
                }

                $exam->loadMissing(['requiredLessons', 'requiredExams']);
                $lessonsMet = $exam->requiredLessons
                    ->every(fn ($lesson) => in_array((int) $lesson->id, $completedLessonIds));
                $examsMet = $exam->requiredExams
                    ->every(fn ($requiredExam) => in_array((int) $requiredExam->id, $passedExamIds));

                if ($lessonsMet && $examsMet && $exam->questions()->exists()) {
                    $examsToStart->push([
                        'course' => $course,
                        'exam' => $exam,
                    ]);
                }
            }
        }

        return $examsToStart;
    }

    /**
     * @return array{
     *     completed_courses: int,
     *     total_courses: int,
     *     completed_lessons: int,
     *     total_lessons: int,
     *     passed_exams: int,
     *     total_exams: int,
     *     average_exam_percentage: float|int|null,
     *     course_completion_percentage: int,
     *     lesson_completion_percentage: int,
     *     exam_completion_percentage: int
     * }
     */
    private function studentStatistics(
        User $user,
        EloquentCollection $enrolledCourses,
        Collection $completedCourses,
    ): array {
        $enrolledLessonIds = $enrolledCourses
            ->flatMap(fn (Course $course) => $course->lessons->pluck('id'))
            ->unique();
        $completedLessonCount = $user->lessons()
            ->whereIn('lessons.id', $enrolledLessonIds)
            ->wherePivot('completed', true)
            ->count();

        $enrolledExamIds = $enrolledCourses
            ->flatMap(fn (Course $course) => $course->exams->pluck('id'))
            ->unique();
        $latestPassedAttempts = $user->examAttempts()
            ->whereIn('exam_id', $enrolledExamIds)
            ->where('passed', true)
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->get(['exam_id', 'percentage'])
            ->unique('exam_id');

        $dashboardStats = [
            'completed_courses' => $completedCourses->count(),
            'total_courses' => $enrolledCourses->count(),
            'completed_lessons' => $completedLessonCount,
            'total_lessons' => $enrolledLessonIds->count(),
            'passed_exams' => $latestPassedAttempts->count(),
            'total_exams' => $enrolledExamIds->count(),
            'average_exam_percentage' => $latestPassedAttempts->isNotEmpty()
                ? round($latestPassedAttempts->avg('percentage'))
                : null,
        ];

        $dashboardStats['course_completion_percentage'] = $this->percentage(
            $dashboardStats['completed_courses'],
            $dashboardStats['total_courses'],
        );
        $dashboardStats['lesson_completion_percentage'] = $this->percentage(
            $dashboardStats['completed_lessons'],
            $dashboardStats['total_lessons'],
        );
        $dashboardStats['exam_completion_percentage'] = $this->percentage(
            $dashboardStats['passed_exams'],
            $dashboardStats['total_exams'],
        );

        return $dashboardStats;
    }

    private function percentage(int $completed, int $total): int
    {
        return $total > 0 ? (int) round(($completed / $total) * 100) : 0;
    }
}
