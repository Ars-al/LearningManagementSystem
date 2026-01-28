<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentProgressController extends Controller
{
    /**
     * Display course selection for viewing students.
     */
    public function indexAll()
    {
        return view('teacher.students.index');
    }

    /**
     * Display a listing of enrolled students and their progress.
     */
    public function index(Course $course)
    {
        $this->authorizeCourseAccess($course);

        // Eager load enrollments with student, assignments submissions, quiz attempts
        // This is a bit heavy, optimizing for readability first.

        $students = $course->enrollments()->with([
            'student',
            'student.submissions' => function ($q) use ($course) {
                $q->whereIn('assignment_id', $course->assignments->pluck('id'));
            },
            'student.quizAttempts' => function ($q) use ($course) {
                $q->whereIn('quiz_id', $course->quizzes->pluck('id'));
            }
        ])->get();

        return view('teacher.students.index', compact('course', 'students'));
    }

    /**
     * Helper to verify teacher owns the course
     */
    private function authorizeCourseAccess(Course $course)
    {
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this course.');
        }
    }
}
