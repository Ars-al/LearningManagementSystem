@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">Edit Assignment: {{ $assignment->title }}</h2>
            <a href="{{ route('teacher.courses.assignments.index', $assignment->course_id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Assignments
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('teacher.assignments.update', $assignment->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="title" class="form-label">Assignment Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                name="title" value="{{ old('title', $assignment->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="total_marks" class="form-label">Total Marks</label>
                            <input type="number" class="form-control @error('total_marks') is-invalid @enderror"
                                id="total_marks" name="total_marks"
                                value="{{ old('total_marks', $assignment->total_marks) }}" min="1" required>
                            @error('total_marks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description & Instructions</label>
                        <textarea class="form-control editor @error('description') is-invalid @enderror" id="description"
                            name="description" rows="5">{{ old('description', $assignment->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date & Time</label>
                            <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror"
                                id="due_date" name="due_date"
                                value="{{ old('due_date', \Carbon\Carbon::parse($assignment->due_date)->format('Y-m-d\TH:i')) }}"
                                required>
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            @if($assignment->attachment)
                                <div class="alert alert-info py-2 mb-2">
                                    <i class="bi bi-file-earmark-check"></i> Current file:
                                    {{ basename($assignment->attachment) }}
                                </div>
                            @endif

                            <label for="attachment" class="form-label">Replace Attachment (Optional)</label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror"
                                id="attachment" name="attachment">
                            <div class="form-text">Max size: 10MB. Leave empty to keep current file.</div>
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Assignment
                        </button>
                        <a href="{{ route('teacher.courses.assignments.index', $assignment->course_id) }}"
                            class="btn btn-outline-secondary ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection