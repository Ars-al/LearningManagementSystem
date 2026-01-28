@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">My Courses</h2>
                <p class="text-muted mb-0">Manage all your courses, modules, and content</p>
            </div>
        </div>

        <div class="row">
            @forelse($courses as $course)
                <div class="col-md-6 col-lg-4 mb-4">
                    <a href="{{ route('teacher.courses.show', $course) }}" class="text-decoration-none">
                        <div class="card shadow-sm h-100 hover-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title mb-0 text-dark">{{ $course->name }}</h5>
                                    <span
                                        class="badge bg-{{ $course->status === 'published' ? 'success' : ($course->status === 'draft' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($course->status) }}
                                    </span>
                                </div>

                                <p class="card-text text-muted small">
                                    {!! Str::limit(strip_tags($course->description), 100) !!}
                                </p>

                                <div class="row text-center mb-3">
                                    <div class="col-3">
                                        <div class="text-primary fw-bold">{{ $course->enrollments_count }}</div>
                                        <small class="text-muted">Students</small>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-info fw-bold">{{ $course->modules_count }}</div>
                                        <small class="text-muted">Modules</small>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-warning fw-bold">{{ $course->assignments_count }}</div>
                                        <small class="text-muted">Tasks</small>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-success fw-bold">{{ $course->quizzes_count }}</div>
                                        <small class="text-muted">Quizzes</small>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <span class="btn btn-sm btn-outline-primary w-100">
                                        <i class="bi bi-arrow-right"></i> View Details
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-book fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">No courses assigned yet</h5>
                            <p class="text-muted">Contact your administrator to get courses assigned to you.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        .hover-card {
            transition: all 0.3s ease;
        }

        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
    </style>
@endsection