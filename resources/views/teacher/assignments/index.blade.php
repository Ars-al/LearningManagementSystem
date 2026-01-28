@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Assignments: {{ $course->name }}</h2>
                <p class="text-muted mb-0">Create and manage assignments for this course</p>
            </div>
            <div>
                <a href="{{ route('teacher.courses.assignments.create', $course) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Assignment
                </a>
                <a href="{{ route('teacher.dashboard') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Due Date</th>
                                <th>Marks</th>
                                <th>Submissions</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignments as $assignment)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $assignment->title }}</div>
                                        <small class="text-muted">{!! Str::limit(strip_tags($assignment->description), 50) !!}</small>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }}
                                        @if($assignment->isOverdue())
                                            <span class="badge bg-danger ms-1">Ended</span>
                                        @endif
                                    </td>
                                    <td>{{ $assignment->total_marks }}</td>
                                    <td>
                                        <a href="{{ route('teacher.assignments.show', $assignment->id) }}"
                                            class="text-decoration-none">
                                            {{ $assignment->submissions->count() }} Submissions
                                        </a>
                                    </td>
                                    <td>
                                        @if($assignment->due_date > now())
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Closed</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('teacher.assignments.edit', $assignment->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('teacher.assignments.destroy', $assignment->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Delete this assignment? Submissions will also be deleted.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No assignments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection