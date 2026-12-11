<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;

class CourseCompletionService
{   
    public function isCompleted(User $user, Course $course): bool
    {
        $enrollment = $user->courses()
            ->where('courses.id', $course->id)
            ->first();

        if (!$enrollment) {
            return false;
        }

        $requiredLessonIds = $course->requiredLessons()
            ->pluck('lessons.id');

        $requiredExamIds = $course->requiredExams()
            ->pluck('exams.id');

        $hasConfiguredRequirements =
            DB::table('course_required_lessons')
                ->where('course_id', $course->id)
                ->exists()
            ||
            DB::table('course_required_exams')
                ->where('course_id', $course->id)
                ->exists();

        $lessonsCompleted = $user->lessons()
            ->whereIn('lessons.id', $requiredLessonIds)
            ->wherePivot('completed', true)
            ->count() === $requiredLessonIds->count();

        $passedExamCount = ExamAttempt::query()
            ->where('user_id', $user->id)
            ->whereIn('exam_id', $requiredExamIds)
            ->where('passed', true)
            ->whereNotNull('completed_at')
            ->select('exam_id')
            ->distinct()
            ->count('exam_id');

        $examsPassed = $passedExamCount === $requiredExamIds->count();

        return $hasConfiguredRequirements
            && $lessonsCompleted
            && $examsPassed;
    }

    public function refresh(User $user, Course $course): void
    {
        $enrollment = $user->courses()
            ->where('courses.id', $course->id)
            ->first();

        if (!$enrollment) {
            return;
        }

        $isCompleted = $this->isCompleted($user, $course);
        $wasCompleted = (bool) $enrollment->pivot->completed;

        $user->courses()->updateExistingPivot($course->id, [
            'completed' => $isCompleted,
            'completed_at' => $isCompleted
                ? ($wasCompleted ? $enrollment->pivot->completed_at : now())
                : null,
        ]);
    }
}
