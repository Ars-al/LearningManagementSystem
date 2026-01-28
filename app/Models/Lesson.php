<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'module_id',
        'title',
        'description',
        'content_type',
        'content_url',
        'content_text',
        'duration_minutes',
        'order',
    ];

    // Relationships
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function progress()
    {
        return $this->hasMany(CourseProgress::class);
    }

    // Helper method to check if a student has completed this lesson
    public function isCompletedBy($studentId)
    {
        return $this->progress()
            ->where('student_id', $studentId)
            ->where('is_completed', true)
            ->exists();
    }
}
