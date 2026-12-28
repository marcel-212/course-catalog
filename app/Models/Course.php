<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'instructor_id',
        'difficulty',
    ];

    public static function difficultyOptions(): array
    {
        return [
            'beginner' => 'Początkujący',
            'easy' => 'Łatwy',
            'intermediate' => 'Średnio zaawansowany',
            'advanced' => 'Zaawansowany',
            'expert' => 'Ekspercki',
        ];
    }

    public function getDifficultyLabel(): string
    {
        return self::difficultyOptions()[$this->difficulty] ?? 'Nieznany';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)
            ->orderBy('position')
            ->orderBy('title')
            ->orderBy('id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_courses')
            ->withPivot(['completed', 'completed_at'])
            ->withTimestamps();
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class)
            ->orderBy('position')
            ->orderBy('title')
            ->orderBy('id');
    }

    public function requiredLessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'course_required_lessons')
            ->withTimestamps();
    }

    public function requiredExams(): BelongsToMany
    {
        return $this->belongsToMany(Exam::class, 'course_required_exams')
            ->withTimestamps();
    }
}
