@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Quizzes: {{ $course->name }}</h2>
                <p class="text-muted mb-0">Test your knowledge</p>
            </div>
            <a href="{{ route('student.courses.show', $course->id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Course
            </a>
        </div>

        <div class="row">
            @forelse($quizzes as $quiz)
                @php
                    $attempt = $quiz->attempts->first();
                @endphp
                <div class="col-md-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title fw-bold text-primary">{{ $quiz->title }}</h5>
                                @if($attempt)
                                    @if($attempt->isPassed())
                                        <span class="badge bg-success">Passed</span>
                                    @else
                                        <span class="badge bg-danger">Failed</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Not Attempted</span>
                                @endif
                            </div>

                            <p class="card-text text-muted mb-4">{{ Str::limit($quiz->description, 100) }}</p>

                            <div class="d-flex justify-content-between text-small mb-3">
                                <span><i class="bi bi-clock me-1"></i>
                                    {{ $quiz->time_limit ? $quiz->time_limit . ' mins' : 'Unlimited' }}</span>
                                <span><i class="bi bi-patch-check me-1"></i> Pass:
                                    {{ $quiz->passing_marks }}/{{ $quiz->total_marks }}</span>
                            </div>

                            <div class="d-grid">
                                <a href="{{ route('student.quizzes.show', $quiz->id) }}" class="btn btn-outline-primary">
                                    {{ $attempt ? 'View Result / Retake' : 'Start Quiz' }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No quizzes available for this course yet.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection