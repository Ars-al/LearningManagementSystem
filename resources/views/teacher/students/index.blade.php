@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Student Progress</h2>
                <p class="text-muted mb-0">View and track student progress across your courses</p>
            </div>
        </div>

        <!-- Course Selection -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Select a Course</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @php
                        $teacherCourses = auth()->user()->courses;
                    @endphp
                    @forelse($teacherCourses as $teacherCourse)
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('teacher.courses.students.index', $teacherCourse) }}"
                                class="text-decoration-none">
                                <div class="card h-100 hover-shadow">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $teacherCourse->name }}</h6>
                                        <p class="text-muted small mb-2">
                                            <i class="bi bi-people"></i>
                                            {{ $teacherCourse->enrollments()->count() }} Students Enrolled
                                        </p>
                                        <span
                                            class="badge bg-{{ $teacherCourse->status === 'published' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($teacherCourse->status) }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-book fs-1 text-muted mb-3"></i>
                            <p class="text-muted">No courses assigned yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Student List (if course is selected) -->
        @if(isset($course))
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Students in {{ $course->name }}</h5>
                    <span class="badge bg-primary">{{ $students->count() }} Students</span>
                </div>
                <div class="card-body">
                    @if($students->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Email</th>
                                        <th>Enrolled Date</th>
                                        <th>Progress</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($students as $enrollment)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center me-2"
                                                        style="width: 32px; height: 32px; font-size: 14px;">
                                                        {{ substr($enrollment->student->name, 0, 1) }}
                                                    </div>
                                                    <strong>{{ $enrollment->student->name }}</strong>
                                                </div>
                                            </td>
                                            <td>{{ $enrollment->student->email }}</td>
                                            <td>{{ \Carbon\Carbon::parse($enrollment->created_at)->format('M d, Y') }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="progress flex-grow-1 me-2" style="height: 8px; width: 100px;">
                                                        <div class="progress-bar bg-{{ $enrollment->progress_percentage === 100 ? 'success' : 'primary' }}"
                                                            role="progressbar" style="width: {{ $enrollment->progress_percentage }}%">
                                                        </div>
                                                    </div>
                                                    <small class="text-muted">{{ $enrollment->progress_percentage }}%</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($enrollment->status === 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @else
                                                    <span class="badge bg-primary">In Progress</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-people fs-1 text-muted mb-3"></i>
                            <p class="text-muted">No students enrolled in this course yet</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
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