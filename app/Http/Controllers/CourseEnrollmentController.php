<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

class CourseEnrollmentController extends Controller
{
    public function store(Course $course): RedirectResponse
    {
        $user = auth()->user();

        if($user->isAdmin()){
            return redirect()
                ->back()
                ->with('error', 'Administrator nie może zapisywać się na kursy');
        }

        if($user->courses()->where('courses.id', $course->id)->exists()){
            return redirect()
                ->back()
                ->with('error', 'Jesteś już zapisany na ten kurs');
        }

        try{
            $user->courses()->attach($course->id);
        } catch (QueryException $e){
            report($e);

            return redirect()
                ->back()
                ->with('error', 'Wystąpił błąd podczas zapisu na kurs');
        }

        return redirect()
            ->back()
            ->with('success', 'Zapisano na kurs: '.$course->name);
    }
}
