@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Teacher Dashboard</h2>
                <p class="text-muted">Welcome back, {{ Auth::user()->name }}</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card bg-primary text-white h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Assigned Courses</h6>
                                <h2 class="display-6 fw-bold mb-0 mt-2">{{ $courses->count() }}</h2>
                            </div>
                            <i class="bi bi-book-half fs-1 opacity-50"></i>
                        </div>
                        <a href="{{ route('teacher.courses.index') }}" class="btn btn-light btn-sm mt-3">
                            <i class="bi bi-arrow-right"></i> View All Courses
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card bg-success text-white h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Pending Grading</h6>
                                <h2 class="display-6 fw-bold mb-0 mt-2">{{ $pendingGrading }}</h2>
                            </div>
                            <i class="bi bi-check-circle fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card bg-info text-white h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Students</h6>
                                <h2 class="display-6 fw-bold mb-0 mt-2">{{ $totalStudents }}</h2>
                            </div>
                            <i class="bi bi-people fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Student Enrollment Trends</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="enrollmentChart" height="80"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Course Status</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="courseStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('teacher.courses.index') }}" class="text-decoration-none">
                                    <div class="p-4 border rounded hover-shadow">
                                        <i class="bi bi-book fs-1 text-primary mb-2"></i>
                                        <h6 class="mb-0">My Courses</h6>
                                        <small class="text-muted">Manage content</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('teacher.students.index') }}" class="text-decoration-none">
                                    <div class="p-4 border rounded hover-shadow">
                                        <i class="bi bi-people fs-1 text-info mb-2"></i>
                                        <h6 class="mb-0">Students</h6>
                                        <small class="text-muted">View progress</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="p-4 border rounded">
                                    <i class="bi bi-file-text fs-1 text-warning mb-2"></i>
                                    <h6 class="mb-0">Assignments</h6>
                                    <small class="text-muted">{{ $pendingGrading }} pending</small>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="p-4 border rounded">
                                    <i class="bi bi-question-circle fs-1 text-success mb-2"></i>
                                    <h6 class="mb-0">Quizzes</h6>
                                    <small class="text-muted">Manage assessments</small>
                                </div>
                            </div>
                        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Enrollment Trends Chart
        const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
        const enrollmentChart = new Chart(enrollmentCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Student Enrollments',
                    data: [12, 19, 15, 25, 32, {{ $totalStudents }}],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 5
                        }
                    }
                }
            }
        });

        // Course Status Pie Chart
        const statusCtx = document.getElementById('courseStatusChart').getContext('2d');
        const publishedCount = {{ $courses->where('status', 'published')->count() }};
        const draftCount = {{ $courses->where('status', 'draft')->count() }};
        const archivedCount = {{ $courses->where('status', 'archived')->count() }};

        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Published', 'Draft', 'Archived'],
                datasets: [{
                    data: [publishedCount, draftCount, archivedCount],
                    backgroundColor: [
                        'rgb(40, 167, 69)',
                        'rgb(255, 193, 7)',
                        'rgb(108, 117, 125)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection