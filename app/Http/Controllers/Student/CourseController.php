<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of the available courses (Catalog).
     */
    public function index(Request $request)
    {
        // Fetch published courses, optionally filtering by search query
        $query = Course::where('status', 'published')
            ->with(['teacher', 'modules']);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $courses = $query->latest()->paginate(9);

        return view('student.courses.index', compact('courses'));
    }

    /**
     * Display the specified course details.
     */
    public function show(Course $course)
    {
        if ($course->status !== 'published') {
            abort(404);
        }

        $course->load(['teacher', 'modules.lessons', 'enrollments']);

        $isEnrolled = false;
        if (Auth::check()) {
            $isEnrolled = Enrollment::where('student_id', Auth::id())
                ->where('course_id', $course->id)
                ->exists();
        }

        return view('student.courses.show', compact('course', 'isEnrolled'));
    }

    /**
     * Enroll the student in the course.
     */
    public function enroll(Course $course)
    {
        if ($course->status !== 'published') {
            return back()->with('error', 'Course is not available for enrollment.');
        }

        $studentId = Auth::id();

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('student_id', $studentId)
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('student.courses.show', $course)->with('info', 'You are already enrolled in this course.');
        }

        // Check seat availability
        $currentEnrollments = $course->enrollments()->count();
        if ($currentEnrollments >= $course->max_students) {
            return back()->with('error', 'Course is full.');
        }

        // Create enrollment
        Enrollment::create([
            'student_id' => $studentId,
            'course_id' => $course->id,
            'status' => 'active',
            'progress_percentage' => 0,
        ]);

        // Send Email
        try {
            \Illuminate\Support\Facades\Mail::to(Auth::user())->send(new \App\Mail\EnrollmentConfirmation($course, Auth::user()));
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Illuminate\Support\Facades\Log::error('Enrollment email failed: ' . $e->getMessage());
        }

        return redirect()->route('student.dashboard')->with('success', 'Successfully enrolled! You can now start learning.');
    }

    public function certificate(Course $course)
    {
        $studentId = Auth::id();
        $enrollment = Enrollment::where('student_id', $studentId)
            ->where('course_id', $course->id)
            ->where('status', 'completed')
            ->first();

        if (!$enrollment) {
            return redirect()->route('student.courses.show', $course)->with('error', 'You must complete the course to view the certificate.');
        }

        return view('student.courses.certificate', compact('course', 'enrollment'));
    }
}
