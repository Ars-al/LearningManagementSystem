@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">Quiz Instructions</h6>
                    </div>
                    <div class="card-body text-center p-5">
                        <h2 class="mb-4">{{ $quiz->title }}</h2>
                        <div class="lead text-muted mb-5">{!! $quiz->description !!}</div>

                        <div class="row mb-5 text-start">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center p-3 border rounded bg-light">
                                    <i class="bi bi-clock-history fs-2 text-warning me-3"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Time Limit</h6>
                                        <p class="mb-0 text-muted">
                                            {{ $quiz->time_limit ? $quiz->time_limit . ' Minutes' : 'No Limit' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center p-3 border rounded bg-light">
                                    <i class="bi bi-trophy fs-2 text-success me-3"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Passing Score</h6>
                                        <p class="mb-0 text-muted">{{ $quiz->passing_marks }} / {{ $quiz->total_marks }}
                                            Points</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center p-3 border rounded bg-light">
                                    <i class="bi bi-question-circle fs-2 text-info me-3"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Questions</h6>
                                        <p class="mb-0 text-muted">{{ $quiz->questions->count() }} Questions</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center p-3 border rounded bg-light">
                                    <i class="bi bi-arrow-repeat fs-2 text-secondary me-3"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Attempts</h6>
                                        <p class="mb-0 text-muted">Unlimited</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($attempt && $attempt->completed_at)
                            <div class="alert {{ $attempt->isPassed() ? 'alert-success' : 'alert-danger' }} mb-4">
                                Your last score: <strong>{{ $attempt->score }} / {{ $quiz->total_marks }}</strong>
                                ({{ $attempt->isPassed() ? 'Passed' : 'Failed' }})
                            </div>
                            <form action="{{ route('student.quizzes.start', $quiz->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    Retake Quiz
                                </button>
                                <a href="{{ route('student.courses.quizzes.index', $quiz->course_id) }}"
                                    class="btn btn-outline-secondary btn-lg ms-2">Back to List</a>
                            </form>
                        @else
                            <form action="{{ route('student.quizzes.start', $quiz->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="bi bi-play-fill me-2"></i> Start Quiz
                                </button>
                                <a href="{{ route('student.courses.quizzes.index', $quiz->course_id) }}"
                                    class="btn btn-outline-secondary btn-lg ms-2">Cancel</a>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection