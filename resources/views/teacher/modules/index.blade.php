@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Modules: {{ $course->name }}</h2>
                <p class="text-muted mb-0">Manage modules and lessons for this course</p>
            </div>
            <div>
                <a href="{{ route('teacher.courses.modules.create', $course) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Add Module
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

        <div class="row">
            <div class="col-md-12">
                @forelse($modules as $module)
                        <div class="card shadow-sm mb-3">
                            <div class="card-header bg-white d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-folder2-open fs-4 me-3 text-primary"></i>
                                    <h5 class="mb-0">{{ $module->title }}</h5>
                                </div>
                                <div>
                                    <a href="{{ route('teacher.modules.edit', $module->id) }}"
                                        class="btn btn-sm btn-outline-secondary me-1">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('teacher.modules.destroy', $module->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this module? All lessons inside will also be deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body">
                                    <div class="text-muted small mb-3">{!! $module->description !!}</div>

                                <div class="list-group list-group-flush border rounded">
                                    @forelse($module->lessons->sortBy('order') as $lesson)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                @if($lesson->content_type == 'video') <i class="bi bi-play-circle me-2 text-danger"></i>
                                                @elseif($lesson->content_type == 'pdf') <i
                                                    class="bi bi-file-earmark-pdf me-2 text-warning"></i>
                                                @elseif($lesson->content_type == 'text') <i class="bi bi-file-text me-2 text-info"></i>
                                                @else <i class="bi bi-link-45deg me-2 text-secondary"></i>
                                                @endif
                                                <span>{{ $lesson->title }}</span>
                                            </div>
                                            <div>
                                                <a href="{{ route('teacher.lessons.edit', $lesson->id) }}"
                                                    class="btn btn-sm btn-link text-secondary p-0 me-2" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('teacher.lessons.destroy', $lesson->id) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('Delete this lesson?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="list-group-item bg-light text-center py-3">
                                            <small class="text-muted">No lessons yet.</small>
                                        </div>
                                    @endforelse

                                    <div class="list-group-item bg-white text-center py-2">
                                        <a href="{{ route('teacher.modules.lessons.create', $module->id) }}"
                                            class="btn btn-sm btn-link text-decoration-none">
                                            <i class="bi bi-plus-circle"></i> Add Lesson
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-journal-plus fs-1 text-muted"></i>
                    </div>
                    <h5>No modules found</h5>
                    <p class="text-muted">Start by adding a module to organize your course content.</p>
                    <a href="{{ route('teacher.courses.modules.create', $course) }}" class="btn btn-primary mt-2">Add First
                        Module</a>
                </div>
            @endforelse
        </div>
    </div>
    </div>
@endsection