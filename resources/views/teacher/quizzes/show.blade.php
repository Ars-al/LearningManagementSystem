@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Quiz: {{ $quiz->title }}</h2>
                <p class="text-muted mb-0">Manage questions for this quiz</p>
            </div>
            <div>
                <a href="{{ route('teacher.quizzes.questions.create', $quiz) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Add Question
                </a>
                <a href="{{ route('teacher.courses.quizzes.index', $quiz->course_id) }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Back to Quizzes
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Quiz Details</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Total Marks:</strong> {{ $quiz->total_marks }}</p>
                        <p><strong>Passing Marks:</strong> {{ $quiz->passing_marks }}</p>
                        <p><strong>Time Limit:</strong> {{ $quiz->time_limit ? $quiz->time_limit . ' mins' : 'Unlimited' }}
                        </p>
                        <hr>
                        <div class="mb-0">{!! $quiz->description ?? 'No description provided.' !!}</div>
                    </div>
                </div>

                <div class="card shadow mt-4">
                    <div class="card-header py-3 bg-secondary text-white">
                        <h6 class="m-0 font-weight-bold">Summary</h6>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="display-4">{{ $questions->count() }}</h1>
                        <p class="text-muted">Questions</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Questions List</h6>
                    </div>
                    <div class="card-body">
                        @forelse($questions as $index => $question)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="badge bg-secondary mb-2">Q{{ $index + 1 }}</span>
                                        <span
                                            class="badge bg-info mb-2">{{ ucfirst(str_replace('_', ' ', $question->type)) }}</span>
                                        <span class="badge bg-warning text-dark mb-2">{{ $question->marks }} Marks</span>
                                        <h5 class="mb-3">{!! $question->question_text ?? 'No question text provided.' !!}</h5>

                                        <ul class="list-group list-group-flush small">
                                            @foreach($question->options as $option)
                                                <li
                                                    class="list-group-item {{ $option === $question->correct_answer ? 'list-group-item-success' : '' }}">
                                                    @if($option === $question->correct_answer)
                                                        <i class="bi bi-check-circle-fill me-2 text-success"></i>
                                                    @else
                                                        <i class="bi bi-circle me-2 text-muted"></i>
                                                    @endif
                                                    {{ $option }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('teacher.questions.edit', $question->id) }}"
                                            class="btn btn-sm btn-outline-primary mb-2">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('teacher.questions.destroy', $question->id) }}"
                                            method="POST" onsubmit="return confirm('Delete this question?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <p class="text-muted">No questions added yet.</p>
                                <a href="{{ route('teacher.quizzes.questions.create', $quiz) }}" class="btn btn-primary">
                                    Add First Question
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection