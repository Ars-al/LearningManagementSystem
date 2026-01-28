<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $courses = auth()->user()->courses()->withCount('enrollments')->get();
        $totalStudents = $courses->sum('enrollments_count');

        // Count pending submissions across all courses
        $pendingGrading = \App\Models\Submission::whereHas('assignment', function ($query) {
            $query->whereIn('course_id', auth()->user()->courses->pluck('id'));
        })->where('status', 'submitted')->count();

        return view('teacher.dashboard', compact('courses', 'totalStudents', 'pendingGrading'));
    }
}
