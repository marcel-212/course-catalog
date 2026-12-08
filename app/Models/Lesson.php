<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'content',
        'course_id',
        'position',
        'estimated_time'
    ];

    public function course(): BelongsTo{
        return $this->belongsTo(Course::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'users_lessons')
            ->withPivot(['completed', 'completed_at'])
            ->withTimestamps();
    }

    public function requiredByExams(): BelongsToMany
    {
        return $this->belongsToMany(
            Exam::class,
            'exam_required_lessons'
        )->withTimestamps();
    }

    public function requiredByCourses(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class,
            'course_required_lessons'
        )->withTimestamps();
    }
}
