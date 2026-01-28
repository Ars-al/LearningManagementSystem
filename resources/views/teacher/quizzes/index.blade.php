@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Quizzes: {{ $course->name }}</h2>
                <p class="text-muted mb-0">Manage quizzes and assessments</p>
            </div>
            <div>
                <a href="{{ route('teacher.courses.quizzes.create', $course) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Quiz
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
                                <th>Questions</th>
                                <th>Total Marks</th>
                                <th>Time Limit</th>
                                <th>Passing Score</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($quizzes as $quiz)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $quiz->title }}</div>
                                        <small class="text-muted">{!! Str::limit(strip_tags($quiz->description), 50) !!}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $quiz->questions_count }} Questions</span>
                                    </td>
                                    <td>{{ $quiz->total_marks }}</td>
                                    <td>{{ $quiz->time_limit ? $quiz->time_limit . ' mins' : 'No Limit' }}</td>
                                    <td>{{ $quiz->passing_marks }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('teacher.quizzes.show', $quiz->id) }}"
                                                class="btn btn-sm btn-outline-success" title="Manage Questions">
                                                <i class="bi bi-list-check"></i> Questions
                                            </a>
                                            <a href="{{ route('teacher.quizzes.edit', $quiz->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit Quiz Details">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('teacher.quizzes.destroy', $quiz->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Delete this quiz? All questions will be deleted.');">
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
                                    <td colspan="6" class="text-center py-4">No quizzes found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection