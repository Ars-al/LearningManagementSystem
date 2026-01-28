<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of teacher's courses.
     */
    public function index()
    {
        $courses = auth()->user()->courses()
            ->withCount(['enrollments', 'modules', 'assignments', 'quizzes'])
            ->latest()
            ->get();

        return view('teacher.courses.index', compact('courses'));
    }

    /**
     * Display the specified course.
     */
    public function show($id)
    {
        $course = auth()->user()->courses()
            ->withCount(['enrollments', 'modules', 'assignments', 'quizzes'])
            ->findOrFail($id);

        return view('teacher.courses.show', compact('course'));
    }
}
