<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course)
    {
        $this->authorizeCourseAccess($course);
        $assignments = $course->assignments()->latest()->get();
        return view('teacher.assignments.index', compact('course', 'assignments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        $this->authorizeCourseAccess($course);
        return view('teacher.assignments.create', compact('course'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course)
    {
        $this->authorizeCourseAccess($course);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'total_marks' => 'required|integer|min:1',
            'attachment' => 'nullable|file|max:10240', // 10MB max
        ]);

        $assignmentData = $request->only(['title', 'description', 'due_date', 'total_marks']);

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('assignments', 'public');
            $assignmentData['attachment'] = $path;
        }

        $course->assignments()->create($assignmentData);

        return redirect()->route('teacher.courses.assignments.index', $course)->with('success', 'Assignment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Assignment $assignment)
    {
        $this->authorizeCourseAccess($assignment->course);
        $submissions = $assignment->submissions()->with('student')->get();
        return view('teacher.assignments.show', compact('assignment', 'submissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Assignment $assignment)
    {
        $this->authorizeCourseAccess($assignment->course);
        return view('teacher.assignments.edit', compact('assignment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeCourseAccess($assignment->course);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'total_marks' => 'required|integer|min:1',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $assignmentData = $request->only(['title', 'description', 'due_date', 'total_marks']);

        if ($request->hasFile('attachment')) {
            // Delete old file if exists
            if ($assignment->attachment && Storage::disk('public')->exists($assignment->attachment)) {
                Storage::disk('public')->delete($assignment->attachment);
            }

            $path = $request->file('attachment')->store('assignments', 'public');
            $assignmentData['attachment'] = $path;
        }

        $assignment->update($assignmentData);

        return redirect()->route('teacher.courses.assignments.index', $assignment->course_id)->with('success', 'Assignment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assignment $assignment)
    {
        $this->authorizeCourseAccess($assignment->course);

        if ($assignment->attachment && Storage::disk('public')->exists($assignment->attachment)) {
            Storage::disk('public')->delete($assignment->attachment);
        }

        $courseId = $assignment->course_id;
        $assignment->delete();

        return redirect()->route('teacher.courses.assignments.index', $courseId)->with('success', 'Assignment deleted successfully.');
    }

    /**
     * Grade a student submission.
     */
    public function gradeSubmission(Request $request, \App\Models\Submission $submission)
    {
        $this->authorizeCourseAccess($submission->assignment->course);

        $request->validate([
            'marks' => 'required|integer|min:0|max:' . $submission->assignment->total_marks,
            'feedback' => 'nullable|string',
        ]);

        $submission->update([
            'marks' => $request->marks,
            'feedback' => $request->feedback,
            'status' => 'graded',
        ]);

        // Send Email
        try {
            \Illuminate\Support\Facades\Mail::to($submission->student)->send(new \App\Mail\AssignmentGraded($submission));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Grading email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Submission graded successfully.');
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
