<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * List quizzes for the course.
     */
    public function index(Course $course)
    {
        $this->checkEnrollment($course);

        $quizzes = $course->quizzes()->with([
            'attempts' => function ($q) {
                $q->where('student_id', Auth::id())->latest();
            }
        ])->get();

        return view('student.quizzes.index', compact('course', 'quizzes'));
    }

    /**
     * Show quiz start page.
     */
    public function show(Quiz $quiz)
    {
        $this->checkEnrollment($quiz->course);

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', Auth::id())
            ->latest()
            ->first();

        // If incomplete attempt, redirect to resume
        if ($attempt && !$attempt->completed_at) {
            return redirect()->route('student.quizzes.take', $attempt->id);
        }

        return view('student.quizzes.show', compact('quiz', 'attempt'));
    }

    /**
     * Start a new quiz attempt.
     */
    public function start(Quiz $quiz)
    {
        $this->checkEnrollment($quiz->course);

        // Optional: Check max attempts if needed. For now, unlimited.

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => Auth::id(),
            'started_at' => now(),
        ]);

        return redirect()->route('student.quizzes.take', $attempt->id);
    }

    /**
     * Take the quiz (Question Form).
     */
    public function take(QuizAttempt $attempt)
    {
        if ($attempt->student_id !== Auth::id()) {
            abort(403);
        }

        if ($attempt->completed_at) {
            return redirect()->route('student.quizzes.result', $attempt->id);
        }

        $quiz = $attempt->quiz()->with('questions')->first();

        // Check time limit
        if ($quiz->time_limit) {
            $startTime = $attempt->started_at;
            $endTime = $startTime->copy()->addMinutes($quiz->time_limit);

            if (now()->greaterThan($endTime)) {
                return $this->autoSubmit($attempt);
            }
        }

        return view('student.quizzes.take', compact('quiz', 'attempt'));
    }

    /**
     * Submit quiz answers.
     */
    public function submit(Request $request, QuizAttempt $attempt)
    {
        if ($attempt->student_id !== Auth::id() || $attempt->completed_at) {
            abort(403);
        }

        $quiz = $attempt->quiz()->with('questions')->first();
        $submittedAnswers = $request->input('answers', []);
        $score = 0;

        foreach ($quiz->questions as $question) {
            $userAnswer = $submittedAnswers[$question->id] ?? null;

            if ($userAnswer === $question->correct_answer) {
                $score += $question->marks;
            }
        }

        $attempt->update([
            'answers' => $submittedAnswers, // Model casts to array
            'score' => $score,
            'completed_at' => now(),
        ]);

        return redirect()->route('student.quizzes.result', $attempt->id);
    }

    /**
     * Show quiz result.
     */
    public function result(QuizAttempt $attempt)
    {
        if ($attempt->student_id !== Auth::id()) {
            abort(403);
        }

        $quiz = $attempt->quiz;
        return view('student.quizzes.result', compact('quiz', 'attempt'));
    }

    /**
     * Auto-submit if time runs out.
     */
    private function autoSubmit(QuizAttempt $attempt)
    {
        $attempt->update([
            'completed_at' => now(),
            // Score remains 0 or whatever was saved previously if we did auto-save (not implemented yet)
        ]);

        return redirect()->route('student.quizzes.result', $attempt->id)->with('info', 'Time expired. Quiz submitted automatically.');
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
