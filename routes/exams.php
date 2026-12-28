<?php

use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->scopeBindings()->group(function () {
    Route::post('/courses/{course}/exams', [ExamController::class, 'store'])
        ->name('exams.store');

    Route::get('/courses/{course}/exams/{exam}', [ExamController::class, 'show'])
        ->name('exams.show');

    Route::post('/courses/{course}/exams/{exam}/start', [ExamController::class, 'start'])
        ->name('exams.start');

    Route::post('/courses/{course}/exams/{exam}/attempts/{attempt}/submit', [ExamController::class, 'submit'])
        ->name('exams.submit');

    Route::post('/courses/{course}/exams/{exam}/attempts/{attempt}/save', [ExamController::class, 'saveDraft'])
        ->name('exams.saveDraft');

    Route::put('/courses/{course}/exams/{exam}', [ExamController::class, 'update'])
        ->name('exams.update');

    Route::delete('/courses/{course}/exams/{exam}', [ExamController::class, 'destroy'])
        ->name('exams.destroy');

    Route::delete('/courses/{course}/exams/{exam}/force', [ExamController::class, 'forceDelete'])
        ->withTrashed()
        ->name('exams.force-destroy');

    Route::patch('/courses/{course}/exams/{exam}/restore', [ExamController::class, 'restore'])
        ->withTrashed()
        ->name('exams.restore');
});
