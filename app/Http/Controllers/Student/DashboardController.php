<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $enrollments = auth()->user()->enrollments()->with('course')->get();
        $completedCoursesCount = $enrollments->where('status', 'completed')->count();

        return view('student.dashboard', compact('enrollments', 'completedCoursesCount'));
    }
}
