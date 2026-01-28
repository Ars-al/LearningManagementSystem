@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">My Learning</h2>
                <p class="text-muted mb-0">Track your progress across all enrolled courses</p>
            </div>
        </div>

        <div class="row">
            @forelse($enrollments as $enrollment)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0">{{ $enrollment->course->name }}</h5>
                                @if($enrollment->status === 'completed')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Completed
                                    </span>
                                @else
                                    <span class="badge bg-primary">In Progress</span>
                                @endif
                            </div>

                            <!-- Progress Bar -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Progress</small>
                                    <small class="fw-bold">{{ $enrollment->progress_percentage }}%</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $enrollment->progress_percentage === 100 ? 'success' : 'primary' }}"
                                        role="progressbar" style="width: {{ $enrollment->progress_percentage }}%"
                                        aria-valuenow="{{ $enrollment->progress_percentage }}" aria-valuemin="0"
                                        aria-valuemax="100">
                                    </div>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <div class="text-primary fw-bold">
                                        {{ $enrollment->completed_lessons }}/{{ $enrollment->total_lessons }}</div>
                                    <small class="text-muted">Lessons Completed</small>
                                </div>
                                <div class="col-6">
                                    <div class="text-success fw-bold">
                                        @if($enrollment->completed_at)
                                            {{ \Carbon\Carbon::parse($enrollment->completed_at)->format('M d, Y') }}
                                        @else
                                            -
                                        @endif
                                    </div>
                                    <small class="text-muted">Completion Date</small>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-grid gap-2">
                                @if($enrollment->status === 'completed')
                                    <a href="{{ route('student.courses.certificate', $enrollment->course) }}"
                                        class="btn btn-success btn-sm">
                                        <i class="bi bi-award"></i> View Certificate
                                    </a>
                                @else
                                    <a href="{{ route('student.courses.learn', $enrollment->course) }}"
                                        class="btn btn-primary btn-sm">
                                        <i class="bi bi-play-fill"></i> Continue Learning
                                    </a>
                                @endif
                                <a href="{{ route('student.courses.show', $enrollment->course) }}"
                                    class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-info-circle"></i> Course Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-book fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">No enrolled courses yet</h5>
                            <p class="text-muted mb-4">Start your learning journey by browsing available courses</p>
                            <a href="{{ route('student.courses.index') }}" class="btn btn-primary">
                                <i class="bi bi-search"></i> Browse Courses
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection