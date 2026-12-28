<?php

use App\Http\Controllers\CourseEnrollmentController;
use App\Http\Controllers\LessonController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->scopeBindings()->group(function () {
    Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])
        ->name('lessons.show');

    Route::post('/courses/{course}/lessons', [LessonController::class, 'store'])
        ->name('lessons.store');

    Route::put('/courses/{course}/lessons/{lesson}', [LessonController::class, 'update'])
        ->name('lessons.update');

    Route::patch('/courses/{course}/lessons/{lesson}', [CourseEnrollmentController::class, 'toggleLesson'])
        ->name('lessons.toggle-complete');

    Route::delete('/courses/{course}/lessons/{lesson}', [LessonController::class, 'destroy'])
        ->name('lessons.destroy');

    Route::put('/courses/{course}/lessons/{lesson}/restore', [LessonController::class, 'restore'])
        ->withTrashed()
        ->name('lessons.restore');

    Route::delete('/courses/{course}/lessons/{lesson}/force', [LessonController::class, 'forceDelete'])
        ->name('lessons.force-delete');
});
