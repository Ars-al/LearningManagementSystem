<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $featuredCourses = Course::where('status', 'published')
            ->with('teacher')
            ->latest()
            ->take(3)
            ->get();

        return view('welcome', compact('featuredCourses'));
    }
}
