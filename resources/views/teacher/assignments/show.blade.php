@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Assignment: {{ $assignment->title }}</h2>
                <p class="text-muted mb-0">Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }} |
                    Marks: {{ $assignment->total_marks }}</p>
            </div>
            <a href="{{ route('teacher.courses.assignments.index', $assignment->course_id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Assignments
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Student Submissions</h6>
                <div class="dropdown no-arrow">
                    <span class="badge bg-info">{{ $submissions->count() }} Submissions</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Submitted At</th>
                                <th>File / Content</th>
                                <th>Status</th>
                                <th>Marks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $submission)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $submission->student->name }}</div>
                                        <small class="text-muted">{{ $submission->student->email }}</small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($submission->created_at)->format('M d, Y h:i A') }}</td>
                                    <td>
                                        @if($submission->file_url)
                                            <a href="{{ asset('storage/' . $submission->file_url) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-arrow-down"></i> View File
                                            </a>
                                        @endif
                                        @if($submission->submission_text)
                                            <button type="button" class="btn btn-sm btn-outline-secondary ms-1"
                                                data-bs-toggle="modal" data-bs-target="#textModal{{ $submission->id }}">
                                                <i class="bi bi-file-text"></i> Text
                                            </button>

                                            <!-- Text Modal -->
                                            <div class="modal fade" id="textModal{{ $submission->id }}" tabindex="-1"
                                                aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Submission Text</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            {!! $submission->submission_text !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission->status == 'graded')
                                            <span class="badge bg-success">Graded</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission->status == 'graded')
                                            <strong>{{ $submission->marks }}</strong> / {{ $assignment->total_marks }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#gradeModal{{ $submission->id }}">
                                            <i class="bi bi-pencil-square"></i> Grade
                                        </button>

                                        <!-- Grade Modal -->
                                        <div class="modal fade" id="gradeModal{{ $submission->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('teacher.submissions.grade', $submission->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Grade Submission:
                                                                {{ $submission->student->name }}
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Marks (Out of
                                                                    {{ $assignment->total_marks }})</label>
                                                                <input type="number" class="form-control" name="marks"
                                                                    value="{{ $submission->marks ?? '' }}" min="0"
                                                                    max="{{ $assignment->total_marks }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Feedback</label>
                                                                <textarea class="form-control" name="feedback"
                                                                    rows="3">{{ $submission->feedback ?? '' }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save Grade</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No submissions yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection