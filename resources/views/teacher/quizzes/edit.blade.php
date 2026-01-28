@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">Edit Quiz: {{ $quiz->title }}</h2>
            <a href="{{ route('teacher.courses.quizzes.index', $quiz->course_id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Quizzes
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('teacher.quizzes.update', $quiz->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Quiz Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                            value="{{ old('title', $quiz->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description (Optional)</label>
                        <textarea class="form-control editor @error('description') is-invalid @enderror" id="description"
                            name="description" rows="3">{{ old('description', $quiz->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="time_limit" class="form-label">Time Limit (Minutes)</label>
                            <input type="number" class="form-control @error('time_limit') is-invalid @enderror"
                                id="time_limit" name="time_limit" value="{{ old('time_limit', $quiz->time_limit) }}"
                                min="1">
                            <div class="form-text">Leave blank for no limit.</div>
                            @error('time_limit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="total_marks" class="form-label">Total Marks</label>
                            <input type="number" class="form-control @error('total_marks') is-invalid @enderror"
                                id="total_marks" name="total_marks" value="{{ old('total_marks', $quiz->total_marks) }}"
                                min="1" required>
                            @error('total_marks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="passing_marks" class="form-label">Passing Marks</label>
                            <input type="number" class="form-control @error('passing_marks') is-invalid @enderror"
                                id="passing_marks" name="passing_marks"
                                value="{{ old('passing_marks', $quiz->passing_marks) }}" min="1" required>
                            @error('passing_marks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Quiz
                        </button>
                        <a href="{{ route('teacher.courses.quizzes.index', $quiz->course_id) }}"
                            class="btn btn-outline-secondary ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection