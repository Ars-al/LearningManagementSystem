<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'attachment',
        'due_date',
        'total_marks',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    // Helper method to check if assignment is overdue
    public function isOverdue()
    {
        return $this->due_date && $this->due_date->isPast();
    }
}
