<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Quiz $quiz)
    {
        // Questions are listed on the Quiz show page
        return redirect()->route('teacher.quizzes.show', $quiz->id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);
        return view('teacher.questions.create', compact('quiz'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);

        $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false',
            'marks' => 'required|integer|min:1',
            'correct_answer' => 'required|string',
            'options' => 'required_if:type,multiple_choice|array|min:2',
            'options.*' => 'required|string',
        ]);

        $data = $request->only(['question_text', 'type', 'marks', 'correct_answer']);

        if ($request->type === 'multiple_choice') {
            $data['options'] = $request->options; // Model casts this to array/json automatically
        } else {
            $data['options'] = ['True', 'False'];
        }

        $quiz->questions()->create($data);

        return redirect()->route('teacher.quizzes.show', $quiz->id)->with('success', 'Question added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        $this->authorizeQuizAccess($question->quiz);
        return view('teacher.questions.edit', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        $this->authorizeQuizAccess($question->quiz);

        $request->validate([
            'question_text' => 'required|string',
            'type' => 'required|in:multiple_choice,true_false',
            'marks' => 'required|integer|min:1',
            'correct_answer' => 'required|string',
            'options' => 'required_if:type,multiple_choice|array|min:2',
            'options.*' => 'required|string',
        ]);

        $data = $request->only(['question_text', 'type', 'marks', 'correct_answer']);

        if ($request->type === 'multiple_choice') {
            $data['options'] = $request->options;
        } else {
            $data['options'] = ['True', 'False'];
        }

        $question->update($data);

        return redirect()->route('teacher.quizzes.show', $question->quiz_id)->with('success', 'Question updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        $this->authorizeQuizAccess($question->quiz);
        $quizId = $question->quiz_id;

        $question->delete();

        return redirect()->route('teacher.quizzes.show', $quizId)->with('success', 'Question deleted successfully.');
    }

    /**
     * Helper to verify teacher owns the quiz course
     */
    private function authorizeQuizAccess(Quiz $quiz)
    {
        if ($quiz->course->teacher_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this quiz.');
        }
    }
}
