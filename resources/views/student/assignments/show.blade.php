@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">{{ $assignment->title }}</h2>
            <a href="{{ route('student.courses.assignments.index', $assignment->course_id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="row">
            <!-- Assignment Details -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">Assignment Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h5 class="small font-weight-bold text-muted text-uppercase mb-2">Description / Instructions
                            </h5>
                            <div class="p-3 bg-light rounded border">
                                {!! $assignment->description !!}
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-6">
                                <h5 class="small font-weight-bold text-muted text-uppercase mb-1">Due Date</h5>
                                <p class="font-weight-bold {{ $assignment->isOverdue() ? 'text-danger' : 'text-dark' }}">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }}
                                </p>
                            </div>
                            <div class="col-6">
                                <h5 class="small font-weight-bold text-muted text-uppercase mb-1">Total Marks</h5>
                                <p class="font-weight-bold">{{ $assignment->total_marks }}</p>
                            </div>
                        </div>

                        @if($assignment->attachment)
                            <div class="mt-3">
                                <h5 class="small font-weight-bold text-muted text-uppercase mb-2">Resource File</h5>
                                <a href="{{ asset('storage/' . $assignment->attachment) }}" class="btn btn-sm btn-outline-info"
                                    target="_blank">
                                    <i class="bi bi-download me-1"></i> Download Attachment
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Submission Section -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">Your Submission</h6>
                    </div>
                    <div class="card-body">
                        @if($submission)
                            <div class="alert {{ $submission->status == 'graded' ? 'alert-success' : 'alert-info' }} mb-4">
                                <h4 class="alert-heading h5">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    {{ $submission->status == 'graded' ? 'Graded' : 'Submitted' }}
                                </h4>
                                <hr>
                                <p class="mb-0">Submitted on:
                                    {{ \Carbon\Carbon::parse($submission->created_at)->format('M d, Y h:i A') }}</p>
                            </div>

                            @if($submission->status == 'graded')
                                <div class="mb-4 text-center p-3 bg-light rounded border">
                                    <h1
                                        class="display-4 {{ $submission->marks >= ($assignment->total_marks * 0.4) ? 'text-success' : 'text-danger' }}">
                                        {{ $submission->marks }}
                                    </h1>
                                    <p class="text-muted">out of {{ $assignment->total_marks }}</p>

                                    @if($submission->feedback)
                                        <div class="mt-3 text-start">
                                            <strong>Teacher Feedback:</strong>
                                            <p class="mt-1">{{ $submission->feedback }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="fw-bold">Your Text:</label>
                                <div class="p-2 border rounded bg-light">
                                    {!! $submission->submission_text ?? 'No text provided.' !!}
                                </div>
                            </div>

                            @if($submission->file_url)
                                <div>
                                    <label class="fw-bold d-block">Your File:</label>
                                    <a href="{{ asset('storage/' . $submission->file_url) }}"
                                        class="btn btn-sm btn-outline-secondary" target="_blank">
                                        <i class="bi bi-file-earmark-check"></i> View Submitted File
                                    </a>
                                </div>
                            @endif

                        @elseif($assignment->isOverdue())
                            <div class="text-center py-5">
                                <i class="bi bi-alarm fs-1 text-danger"></i>
                                <h4 class="mt-3 text-danger">Assignment Closed</h4>
                                <p class="text-muted">The due date for this assignment has passed.</p>
                            </div>
                        @else
                            <form action="{{ route('student.assignments.submit', $assignment->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="submission_text" class="form-label">Submission Text / Notes</label>
                                    <textarea class="form-control editor" id="submission_text" name="submission_text" rows="5"
                                        placeholder="Type your answer here..."></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="file" class="form-label">Attach File</label>
                                    <input type="file" class="form-control" id="file" name="file">
                                    <div class="form-text">PDF, Doc, Zip. Max 10MB.</div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg"
                                        onclick="return confirm('Are you sure you want to submit? You cannot edit after submission.');">
                                        <i class="bi bi-send me-2"></i> Submit Assignment
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection