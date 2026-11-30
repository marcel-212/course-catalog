<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
}
