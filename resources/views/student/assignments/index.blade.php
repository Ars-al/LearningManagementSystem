@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Assignments: {{ $course->name }}</h2>
                <p class="text-muted mb-0">Track your tasks and deadlines</p>
            </div>
            <a href="{{ route('student.courses.show', $course->id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Course
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th>Assignment</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Marks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignments as $assignment)
                                @php
                                    $submission = $assignment->submissions->first();
                                    $isOverdue = $assignment->isOverdue();
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $assignment->title }}</div>
                                        <small
                                            class="text-muted">{!! Str::limit(strip_tags($assignment->description), 60) !!}</small>
                                    </td>
                                    <td>
                                        <div class="{{ $isOverdue ? 'text-danger' : '' }}">
                                            {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($submission)
                                            @if($submission->status == 'graded')
                                                <span class="badge bg-success">Graded</span>
                                            @else
                                                <span class="badge bg-info">Submitted</span>
                                            @endif
                                        @else
                                            @if($isOverdue)
                                                <span class="badge bg-danger">Missed</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission && $submission->status == 'graded')
                                            <strong>{{ $submission->marks }}</strong> / {{ $assignment->total_marks }}
                                        @else
                                            <span class="text-muted">- / {{ $assignment->total_marks }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('student.assignments.show', $assignment->id) }}"
                                            class="btn btn-sm btn-primary">
                                            {{ $submission ? 'View Submission' : 'View & Submit' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">No assignments for this course yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection