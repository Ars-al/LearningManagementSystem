<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    /**
     * Display a listing of assignments for the course.
     */
    public function index(Course $course)
    {
        $this->checkEnrollment($course);

        $assignments = $course->assignments()->with([
            'submissions' => function ($q) {
                $q->where('student_id', Auth::id());
            }
        ])->orderBy('due_date')->get();

        return view('student.assignments.index', compact('course', 'assignments'));
    }

    /**
     * Display the assignment details and submission form.
     */
    public function show(Assignment $assignment)
    {
        $this->checkEnrollment($assignment->course);

        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', Auth::id())
            ->first();

        return view('student.assignments.show', compact('assignment', 'submission'));
    }

    /**
     * Handle assignment submission.
     */
    public function submit(Request $request, Assignment $assignment)
    {
        $this->checkEnrollment($assignment->course);

        // Check availability
        if ($assignment->due_date < now()) {
            return back()->with('error', 'Assignment is overdue. Submissions are closed.');
        }

        // Check if already submitted
        $existing = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already submitted this assignment.');
        }

        $request->validate([
            'submission_text' => 'nullable|string',
            'file' => 'nullable|file|max:10240', // 10MB
        ]);

        if (!$request->submission_text && !$request->hasFile('file')) {
            return back()->withErrors(['file' => 'Please provide text or a file.']);
        }

        $data = [
            'assignment_id' => $assignment->id,
            'student_id' => Auth::id(),
            'submission_text' => $request->submission_text,
            'status' => 'submitted',
        ];

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('submissions', 'public');
            $data['file_url'] = $path;
        }

        Submission::create($data);

        return redirect()->route('student.assignments.show', $assignment->id)->with('success', 'Assignment submitted successfully!');
    }

    private function checkEnrollment(Course $course)
    {
        $enrolled = Enrollment::where('student_id', Auth::id())
            ->where('course_id', $course->id)
            ->exists();

        if (!$enrolled) {
            abort(403, 'You are not enrolled in this course.');
        }
    }
}
