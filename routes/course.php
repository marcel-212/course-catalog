<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseEnrollmentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/courses', [CourseController::class, 'index'])
        ->withTrashed()
        ->name('courses.index');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::get('/courses/{course}', [CourseController::class, 'show'])
        ->withTrashed()
        ->name('courses.show');

    Route::put('/course/{course}', [CourseController::class, 'update'])
        ->name('courses.update');

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

    Route::delete('/courses/{course}/force', [CourseController::class, 'forceDestroy'])
        ->name('courses.forceDestroy');

    Route::patch('/courses/{course}/restore', [CourseController::class, 'restore'])
        ->withTrashed()
        ->name('courses.restore');

    Route::get('/courses/load-more', [CourseController::class, 'loadMore'])
        ->name('courses.loadMore');

    Route::post('/courses/{course}/enroll', [CourseEnrollmentController::class, 'store'])
        ->name('courses.enroll');

        
    Route::get('/courses/{course}/certificate', [CertificateController::class, 'download'])
        ->name('courses.certificate');
});