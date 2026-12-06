<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'passing_percentage',
        'position'
    ];

    protected $casts = [
        'passing_percentage' => 'integer',
        'positino' => 'integer'
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class)
            ->orderBy('position');
    }

    public function attemts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function requiredLessons(): BelongsToMany
    {
        return $this->belongsToMany(
            Lesson::class,
            'exam_required_lessons'
        );
    }

    public function requiredExams(): BelongsToMany
    {
        return $this->belongsToMany(
            Exam::class,
            'exam_required_exams',
            'exam_id',
            'required_exam_id'
        );
    }

    public function requiredByExam(): BelongsToMany
    {
        return $this->belongsToMany(
            Exam::class,
            'exam_required_exams',
            'required_exam_id',
            'exam_id'
        )->withTimestamps();
    }
}
