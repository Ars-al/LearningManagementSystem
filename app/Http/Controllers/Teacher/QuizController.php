<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course)
    {
        $this->authorizeCourseAccess($course);
        $quizzes = $course->quizzes()->withCount('questions')->latest()->get();
        return view('teacher.quizzes.index', compact('course', 'quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        $this->authorizeCourseAccess($course);
        return view('teacher.quizzes.create', compact('course'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course)
    {
        $this->authorizeCourseAccess($course);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1|lte:total_marks',
        ]);

        $course->quizzes()->create($request->all());

        return redirect()->route('teacher.courses.quizzes.index', $course)->with('success', 'Quiz created successfully. Now add questions.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Quiz $quiz)
    {
        $this->authorizeCourseAccess($quiz->course);
        $questions = $quiz->questions()->orderBy('created_at')->get();
        return view('teacher.quizzes.show', compact('quiz', 'questions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quiz $quiz)
    {
        $this->authorizeCourseAccess($quiz->course);
        return view('teacher.quizzes.edit', compact('quiz'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $this->authorizeCourseAccess($quiz->course);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1|lte:total_marks',
        ]);

        $quiz->update($request->all());

        return redirect()->route('teacher.courses.quizzes.index', $quiz->course_id)->with('success', 'Quiz updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quiz $quiz)
    {
        $this->authorizeCourseAccess($quiz->course);
        $courseId = $quiz->course_id;

        $quiz->delete();

        return redirect()->route('teacher.courses.quizzes.index', $courseId)->with('success', 'Quiz deleted successfully.');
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
