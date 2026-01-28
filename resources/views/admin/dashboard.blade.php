@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-dark">Admin Dashboard</h2>
                <p class="text-muted">Overview of system statistics and recent activity.</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Total Users -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Users</h6>
                                <h2 class="display-6 fw-bold mb-0 mt-2">{{ $totalUsers }}</h2>
                            </div>
                            <div class="fs-1 opacity-50">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 d-flex align-items-center justify-content-between">
                        <small>View Details</small>
                        <a href="#" class="text-white stretched-link"><i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Total Courses -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Active Courses</h6>
                                <h2 class="display-6 fw-bold mb-0 mt-2">{{ $totalCourses }}</h2>
                            </div>
                            <div class="fs-1 opacity-50">
                                <i class="bi bi-book-half"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 d-flex align-items-center justify-content-between">
                        <small>Manage Courses</small>
                        <a href="#" class="text-white stretched-link"><i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Total Enrollments -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-0">Total Enrollments</h6>
                                <h2 class="display-6 fw-bold mb-0 mt-2">{{ $totalEnrollments }}</h2>
                            </div>
                            <div class="fs-1 opacity-50">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 d-flex align-items-center justify-content-between">
                        <small>View Reports</small>
                        <a href="#" class="text-white stretched-link"><i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions and Recent Activity -->
        <div class="row mt-4">
            <!-- Quick Actions -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.users.index') }}"
                                    class="btn btn-outline-primary w-100 py-3 text-center">
                                    <i class="bi bi-person-plus fs-3 d-block mb-2"></i>
                                    Manage Users
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.courses.index') }}"
                                    class="btn btn-outline-success w-100 py-3 text-center">
                                    <i class="bi bi-plus-circle fs-3 d-block mb-2"></i>
                                    Manage Courses
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.settings.index') }}"
                                    class="btn btn-outline-secondary w-100 py-3 text-center">
                                    <i class="bi bi-gear fs-3 d-block mb-2"></i>
                                    Settings
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.reports.index') }}"
                                    class="btn btn-outline-info w-100 py-3 text-center">
                                    <i class="bi bi-file-earmark-bar-graph fs-3 d-block mb-2"></i>
                                    Reports
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Stats / Activity -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Recent Activity</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 bg-light rounded p-2 text-primary">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">System Updated</h6>
                                        <small class="text-muted">Changes deployed successfully</small>
                                    </div>
                                    <small class="text-muted">Now</small>
                                </div>
                            </div>
                            <!-- Placeholder items -->
                            <div class="list-group-item px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 bg-light rounded p-2 text-success">
                                        <i class="bi bi-person-check"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0">New Teacher Added</h6>
                                        <small class="text-muted">Jane Doe assigned to Math</small>
                                    </div>
                                    <small class="text-muted">2h ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection