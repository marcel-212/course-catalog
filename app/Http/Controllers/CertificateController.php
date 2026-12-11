<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\ExamAttempt;
use App\Services\CourseCompletionService;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function download(Course $course, CourseCompletionService $completionService)
    {
        $user = auth()->user();

        if (!$completionService->isCompleted($user, $course)) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Nie ukończono jeszcze tego kursu.');
        }

        // Sprawdzenie, czy użytkownik jest zapisany na kurs.
        $enrollment = $user->courses()
            ->where('courses.id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->pivot->completed) {
            return redirect()
                ->route('courses.show', $course)
                ->with('error', 'Nie ukończono jeszcze tego kursu.');
        }

        // Pobranie wymaganych egzaminów.
        $requiredExams = $course->requiredExams()->get();

        // Ostatni zaliczony wynik każdego wymaganego egzaminu.
        $examScores = $requiredExams->map(function ($exam) use ($user) {
            return ExamAttempt::query()
                ->where('user_id', $user->id)
                ->where('exam_id', $exam->id)
                ->where('passed', true)
                ->whereNotNull('completed_at')
                ->latest('completed_at')
                ->value('percentage');
        })->filter(fn ($score) => $score !== null);

        $averageScore = $examScores->isNotEmpty()
            ? round($examScores->avg(), 2)
            : null;

        $data = [
            'user' => $user,
            'course' => $course,
            'averageScore' => $averageScore,
            'completedAt' => $enrollment->pivot->completed_at,
        ];

        $pdf = Pdf::loadView('certificates.course', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('certyfikat-' . $course->id . '.pdf');
    }
}
