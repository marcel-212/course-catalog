<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExamController;

Route::middleware('auth')->group(function () {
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
});