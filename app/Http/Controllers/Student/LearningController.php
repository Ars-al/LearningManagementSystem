<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\CourseProgress;

class LearningController extends Controller
{
    /**
     * Display student's learning progress across all enrolled courses.
     */
    public function index()
    {
        $studentId = auth()->id();

        // Get all enrollments with course details and progress
        $enrollments = Enrollment::where('student_id', $studentId)
            ->with(['course.modules.lessons'])
            ->get()
            ->map(function ($enrollment) use ($studentId) {
                $course = $enrollment->course;

                // Calculate total lessons
                $totalLessons = $course->modules->sum(function ($module) {
                    return $module->lessons->count();
                });

                // Calculate completed lessons
                $completedLessons = CourseProgress::where('student_id', $studentId)
                    ->where('course_id', $course->id)
                    ->where('is_completed', true)
                    ->count();

                // Add computed properties
                $enrollment->total_lessons = $totalLessons;
                $enrollment->completed_lessons = $completedLessons;
                $enrollment->progress_percentage = $totalLessons > 0
                    ? round(($completedLessons / $totalLessons) * 100)
                    : 0;

                return $enrollment;
            });

        return view('student.learning.index', compact('enrollments'));
    }
}
