@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">Create Assignment</h2>
            <a href="{{ route('teacher.courses.assignments.index', $course) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Assignments
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('teacher.courses.assignments.store', $course) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="title" class="form-label">Assignment Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="total_marks" class="form-label">Total Marks</label>
                            <input type="number" class="form-control @error('total_marks') is-invalid @enderror"
                                id="total_marks" name="total_marks" value="{{ old('total_marks', 100) }}" min="1" required>
                            @error('total_marks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description & Instructions</label>
                        <textarea class="form-control editor @error('description') is-invalid @enderror" id="description"
                            name="description" rows="5">{{ old('description') }}</textarea>
                        <div class="form-text">Provide detailed instructions for the students.</div>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date & Time</label>
                            <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror"
                                id="due_date" name="due_date" value="{{ old('due_date') }}" required>
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="attachment" class="form-label">Attachment (Optional)</label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror"
                                id="attachment" name="attachment">
                            <div class="form-text">Attach a reference file (PDF, Doc, Zip). Max 10MB.</div>
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Create Assignment
                        </button>
                        <a href="{{ route('teacher.courses.assignments.index', $course) }}"
                            class="btn btn-outline-secondary ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function () {
            // Manual sync for all editors to ensure textarea is populated
            document.querySelectorAll('.editor').forEach(e => {
                if (e.ckeditorInstance) {
                    e.value = e.ckeditorInstance.getData();
                }
            });
        });
    </script>
@endsection