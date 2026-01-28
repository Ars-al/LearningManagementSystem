<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Course;

class CheckCourseAccess
{
    /**
     * Handle an incoming request.
     * Verify that the user has access to the course (either as teacher or enrolled student)
     */
    public function handle(Request $request, Closure $next): Response
    {
        $courseId = $request->route('course') ?? $request->route('id');

        if (!$courseId) {
            abort(404, 'Course not found.');
        }

        $course = Course::findOrFail($courseId);
        $user = auth()->user();

        // Admin has access to all courses
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Teacher can access their own courses
        if ($user->isTeacher() && $course->teacher_id === $user->id) {
            return $next($request);
        }

        // Student can access enrolled courses
        if ($user->isStudent() && $course->students()->where('student_id', $user->id)->exists()) {
            return $next($request);
        }

        abort(403, 'You do not have access to this course.');
    }
}
