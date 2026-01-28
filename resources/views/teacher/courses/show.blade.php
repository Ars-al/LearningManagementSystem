@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <!-- Course Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2 class="h3 mb-1">{{ $course->name }}</h2>
                        <p class="text-muted mb-2">{!! Str::limit(strip_tags($course->description), 150) !!}</p>
                        <div>
                            <span
                                class="badge bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($course->status) }}
                            </span>
                            <span class="badge bg-info ms-1">
                                <i class="bi bi-clock"></i> {{ $course->duration }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('teacher.courses.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Courses
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-1 text-primary mb-2"></i>
                        <h3 class="mb-0">{{ $course->enrollments_count }}</h3>
                        <p class="text-muted mb-0">Students Enrolled</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <i class="bi bi-folder fs-1 text-info mb-2"></i>
                        <h3 class="mb-0">{{ $course->modules_count }}</h3>
                        <p class="text-muted mb-0">Modules</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <i class="bi bi-file-text fs-1 text-warning mb-2"></i>
                        <h3 class="mb-0">{{ $course->assignments_count }}</h3>
                        <p class="text-muted mb-0">Assignments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="bi bi-question-circle fs-1 text-success mb-2"></i>
                        <h3 class="mb-0">{{ $course->quizzes_count }}</h3>
                        <p class="text-muted mb-0">Quizzes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Course Management</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('teacher.courses.modules.index', $course) }}"
                                    class="text-decoration-none">
                                    <div class="card h-100 hover-shadow border-primary">
                                        <div class="card-body text-center">
                                            <i class="bi bi-folder fs-1 text-primary mb-3"></i>
                                            <h6 class="card-title">Modules & Lessons</h6>
                                            <p class="text-muted small mb-0">Manage course content</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('teacher.courses.assignments.index', $course) }}"
                                    class="text-decoration-none">
                                    <div class="card h-100 hover-shadow border-warning">
                                        <div class="card-body text-center">
                                            <i class="bi bi-file-text fs-1 text-warning mb-3"></i>
                                            <h6 class="card-title">Assignments</h6>
                                            <p class="text-muted small mb-0">Create and grade tasks</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('teacher.courses.quizzes.index', $course) }}"
                                    class="text-decoration-none">
                                    <div class="card h-100 hover-shadow border-success">
                                        <div class="card-body text-center">
                                            <i class="bi bi-question-circle fs-1 text-success mb-3"></i>
                                            <h6 class="card-title">Quizzes</h6>
                                            <p class="text-muted small mb-0">Manage assessments</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('teacher.courses.students.index', $course) }}"
                                    class="text-decoration-none">
                                    <div class="card h-100 hover-shadow border-info">
                                        <div class="card-body text-center">
                                            <i class="bi bi-people fs-1 text-info mb-3"></i>
                                            <h6 class="card-title">Students</h6>
                                            <p class="text-muted small mb-0">View progress</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Description -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Course Description</h5>
                    </div>
                    <div class="card-body">
                        <div class="course-description">
                            {!! $course->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            transform: translateY(-2px);
        }
    </style>
@endsection