<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();
        // $recentActivity = \App\Models\ActivityLog::latest()->take(5)->get(); // Uncomment when logs are ready

        return view('admin.dashboard', compact('totalUsers', 'totalCourses', 'totalEnrollments'));
    }
}
