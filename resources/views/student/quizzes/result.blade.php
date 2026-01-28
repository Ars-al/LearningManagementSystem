@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow mb-4 text-center">
                    <div class="card-body p-5">

                        @if($attempt->isPassed())
                            <div class="mb-4 text-success">
                                <i class="bi bi-trophy-fill display-1"></i>
                            </div>
                            <h2 class="mb-3 text-success">Congratulations!</h2>
                            <p class="lead mb-4">You passed the quiz <strong>{{ $quiz->title }}</strong>.</p>
                        @else
                            <div class="mb-4 text-danger">
                                <i class="bi bi-x-circle-fill display-1"></i>
                            </div>
                            <h2 class="mb-3 text-danger">Better Luck Next Time</h2>
                            <p class="lead mb-4">You did not reach the passing score for <strong>{{ $quiz->title }}</strong>.
                            </p>
                        @endif

                        <div class="card bg-light mb-4 d-inline-block mx-auto" style="min-width: 300px;">
                            <div class="card-body">
                                <h1 class="display-3 fw-bold">{{ $attempt->score }}</h1>
                                <p class="text-muted mb-0">out of {{ $quiz->total_marks }}</p>
                            </div>
                            <div class="card-footer bg-white">
                                Pass Mark: {{ $quiz->passing_marks }}
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('student.courses.quizzes.index', $quiz->course_id) }}"
                                class="btn btn-outline-secondary me-2">Back to Quizzes</a>

                            @if(!$attempt->isPassed())
                                <form action="{{ route('student.quizzes.start', $quiz->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Try Again</button>
                                </form>
                            @else
                                <a href="{{ route('student.courses.show', $quiz->course_id) }}" class="btn btn-primary">Continue
                                    Learning</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection