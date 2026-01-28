@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Student Dashboard</h2>
                <p class="text-muted">Welcome, {{ Auth::user()->name }}</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-0">Courses Enrolled</h6>
                                <h3 class="fw-bold mb-0 mt-2">{{ $enrollments->count() }}</h3>
                            </div>
                            <div class="text-primary bg-light rounded p-3">
                                <i class="bi bi-book fs-4"></i>
                            </div>
                        </div>
                        <a href="{{ route('student.learning.index') }}" class="btn btn-sm btn-outline-primary mt-3 w-100">
                            <i class="bi bi-arrow-right"></i> View My Learning
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-0">Courses Completed</h6>
                                <h3 class="fw-bold mb-0 mt-2">{{ $completedCoursesCount }}</h3>
                            </div>
                            <div class="text-success bg-light rounded p-3">
                                <i class="bi bi-trophy fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-0">Average Progress</h6>
                                <h3 class="fw-bold mb-0 mt-2">
                                    @php
                                        $avgProgress = $enrollments->count() > 0 
                                            ? round($enrollments->avg('progress_percentage')) 
                                            : 0;
                                    @endphp
                                    {{ $avgProgress }}%
                                </h3>
                            </div>
                            <div class="text-info bg-light rounded p-3">
                                <i class="bi bi-graph-up fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Learning Progress Over Time</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center py-5">
                            <i class="bi bi-graph-up-arrow fs-1 text-muted mb-3"></i>
                            <p class="text-muted">Your learning progress chart will be displayed here</p>
                            <small class="text-muted">Track your progress across all courses</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Course Completion</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center py-5">
                            <i class="bi bi-pie-chart fs-1 text-muted mb-3"></i>
                            <p class="text-muted">Completion status</p>
                            <small class="text-muted">Completed vs In Progress</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('student.courses.index') }}" class="text-decoration-none">
                            <div class="p-4 border rounded hover-shadow">
                                <i class="bi bi-search fs-1 text-primary mb-2"></i>
                                <h6 class="mb-0">Browse Courses</h6>
                                <small class="text-muted">Find new courses</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('student.learning.index') }}" class="text-decoration-none">
                            <div class="p-4 border rounded hover-shadow">
                                <i class="bi bi-collection-play fs-1 text-success mb-2"></i>
                                <h6 class="mb-0">My Learning</h6>
                                <small class="text-muted">Continue learning</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="text-decoration-none" onclick="alert('Select a course from My Learning first'); return false;">
                            <div class="p-4 border rounded hover-shadow">
                                <i class="bi bi-file-text fs-1 text-warning mb-2"></i>
                                <h6 class="mb-0">Assignments</h6>
                                <small class="text-muted">View tasks</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="text-decoration-none" onclick="alert('Select a course from My Learning first'); return false;">
                            <div class="p-4 border rounded hover-shadow">
                                <i class="bi bi-question-circle fs-1 text-info mb-2"></i>
                                <h6 class="mb-0">Quizzes</h6>
                                <small class="text-muted">Take assessments</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
    </style>
@endsection