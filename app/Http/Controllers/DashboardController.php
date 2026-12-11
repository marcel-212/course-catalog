<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\CourseCompletionService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(CourseCompletionService $completionService): View
    {
        $user = auth()->user();

        // Kursy użytkownika
        $enrolledCourses = $user->courses()
            ->with(['lessons', 'exams'])
            ->get();

        // Pierwsza nieukończona lekcja z każdego kursu
        $completedLessonIds = $user->lessons()
            ->wherePivot('completed', true)
            ->pluck('lessons.id');

        $nextLessons = collect();

        foreach ($enrolledCourses as $course) {
            $lesson = $course->lessons
                ->whereNotIn('id', $completedLessonIds)
                ->first();

            if ($lesson) {
                $nextLessons->push([
                    'course' => $course,
                    'lesson' => $lesson,
                ]);
            }

            if ($nextLessons->count() >= 3) {
                break;
            }
        }

        // Egzaminy: aktywne próby oraz egzaminy dostępne do rozpoczęcia
        $activeAttempts = $user->examAttempts()
            ->with('exam.course')
            ->whereNull('completed_at')
            ->latest('started_at')
            ->get();

        $passedExamIds = $user->examAttempts()
            ->where('passed', true)
            ->whereNotNull('completed_at')
            ->pluck('exam_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->all();

        $completedLessonIds = $user->lessons()
            ->wherePivot('completed', true)
            ->pluck('lessons.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $examsToStart = collect();

        foreach ($enrolledCourses as $course) {
            foreach ($course->exams as $exam) {
                if (in_array((int) $exam->id, $passedExamIds)) {
                    continue;
                }

                // Egzamin z aktywną próbą będzie wyświetlony w sekcji kontynuowania.
                if ($activeAttempts->contains('exam_id', $exam->id)) {
                    continue;
                }

                $lastCooldownAttempt = $user->examAttempts()
                    ->where('exam_id', $exam->id)
                    ->whereNotNull('cooldown_until')
                    ->latest('completed_at')
                    ->first();

                if (
                    $lastCooldownAttempt &&
                    now()->lt($lastCooldownAttempt->cooldown_until)
                ) {
                    continue;
                }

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

                if ($attemptsQuery->count() >= $exam->max_attempts) {
                    continue;
                }

                $exam->loadMissing(['requiredLessons', 'requiredExams']);

                $lessonsMet = $exam->requiredLessons
                    ->every(fn ($lesson) =>
                        in_array((int) $lesson->id, $completedLessonIds)
                    );

                $examsMet = $exam->requiredExams
                    ->every(fn ($requiredExam) =>
                        in_array((int) $requiredExam->id, $passedExamIds)
                    );

                if ($lessonsMet && $examsMet && $exam->questions()->exists()) {
                    $examsToStart->push([
                        'course' => $course,
                        'exam' => $exam,
                    ]);
                }
            }
        }

        // Ukończone kursy
        $completedCourses = $enrolledCourses
            ->filter(fn ($course) =>
                $completionService->isCompleted($user, $course)
            );

        // Aktualne kursy (nieukończone)
        $activeCourses = $enrolledCourses
           ->reject(fn ($course) => $completionService->isCompleted($user, $course));

        // Kursy, na które użytkownik nie jest jeszcze zapisany
        $availableCourses = Course::query()
            ->whereNotIn('id', $enrolledCourses->pluck('id'))
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard.dashboard', compact(
            'user',
            'nextLessons',
            'activeAttempts',
            'examsToStart',
            'completedCourses',
            'availableCourses',
            'activeCourses'
        ));
    }
}
