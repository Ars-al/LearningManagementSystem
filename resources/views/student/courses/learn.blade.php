@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 order-2 order-lg-1 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary">{{ $course->name }}</h6>
                        <div class="progress mt-2" style="height: 5px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                style="width: {{ $enrollment->progress_percentage }}%;"
                                aria-valuenow="{{ $enrollment->progress_percentage }}" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                        <small class="text-muted">{{ $enrollment->progress_percentage }}% Complete</small>
                    </div>
                    <div class="card-body p-0 overflow-auto" style="max-height: 80vh;">
                        <div class="accordion accordion-flush" id="syllabusAccordion">
                            @foreach($course->modules as $index => $module)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-heading{{ $module->id }}">
                                        <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#flush-collapse{{ $module->id }}"
                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                            {{ $module->title }}
                                        </button>
                                    </h2>
                                    <div id="flush-collapse{{ $module->id }}"
                                        class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                        data-bs-parent="#syllabusAccordion">
                                        <div class="accordion-body p-0">
                                            <div class="list-group list-group-flush">
                                                @foreach($module->lessons as $modLesson)
                                                    @php
                                                        $isLessonCompleted = $modLesson->progress->isNotEmpty() && $modLesson->progress->first()->is_completed;
                                                        $isActive = $lesson->id === $modLesson->id;
                                                    @endphp
                                                    <a href="{{ route('student.courses.learn', ['course' => $course->id, 'lesson' => $modLesson->id]) }}"
                                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $isActive ? 'active' : '' }}">
                                                        <div class="text-truncate" style="max-width: 85%;">
                                                            @if($modLesson->content_type == 'video') <i
                                                                class="bi bi-play-circle me-1"></i>
                                                            @elseif($modLesson->content_type == 'pdf') <i
                                                                class="bi bi-file-earmark-pdf me-1"></i>
                                                            @elseif($modLesson->content_type == 'text') <i
                                                                class="bi bi-file-text me-1"></i>
                                                            @endif
                                                            {{ $modLesson->title }}
                                                        </div>
                                                        @if($isLessonCompleted)
                                                            <i
                                                                class="bi bi-check-circle-fill {{ $isActive ? 'text-white' : 'text-success' }}"></i>
                                                        @endif
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 order-1 order-lg-2 mb-4">
                <div class="card shadow min-vh-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="{{ route('student.courses.index') }}">Courses</a>
                                    </li>
                                    <li class="breadcrumb-item"><a
                                            href="{{ route('student.courses.show', $course->id) }}">{{ Str::limit($course->name, 20) }}</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ $lesson->module->title }}</li>
                                </ol>
                            </nav>

                            <div class="btn-group">
                                @if($previousLesson)
                                    <a href="{{ route('student.courses.learn', ['course' => $course->id, 'lesson' => $previousLesson->id]) }}"
                                        class="btn btn-outline-secondary">
                                        <i class="bi bi-chevron-left"></i> Previous
                                    </a>
                                @else
                                    <button class="btn btn-outline-secondary" disabled>Previous</button>
                                @endif

                                @if($nextLesson)
                                    <a href="{{ route('student.courses.learn', ['course' => $course->id, 'lesson' => $nextLesson->id]) }}"
                                        class="btn btn-outline-secondary">
                                        Next <i class="bi bi-chevron-right"></i>
                                    </a>
                                @else
                                    <button class="btn btn-outline-secondary" disabled>Next</button>
                                @endif
                            </div>
                        </div>

                        <h1 class="h3 mb-3">{{ $lesson->title }}</h1>

                        <!-- Content Rendering -->
                        <div class="lesson-content mb-5">
                            @if($lesson->content_type == 'video' && $lesson->content_url)
                                <div class="ratio ratio-16x9 bg-dark rounded">
                                    <video controls class="w-100 h-100 rounded">
                                        <source src="{{ asset('storage/' . $lesson->content_url) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            @elseif($lesson->content_type == 'pdf' && $lesson->content_url)
                                <div class="ratio ratio-4x3 border rounded">
                                    <iframe src="{{ asset('storage/' . $lesson->content_url) }}" allowfullscreen></iframe>
                                </div>
                                <div class="mt-2 text-end">
                                    <a href="{{ asset('storage/' . $lesson->content_url) }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i> Download PDF
                                    </a>
                                </div>
                            @elseif($lesson->content_type == 'link')
                                <div class="alert alert-info">
                                    <i class="bi bi-link-45deg fs-4 me-2"></i>
                                    This lesson involves external content: <a href="{{ $lesson->content_url }}" target="_blank"
                                        class="alert-link">{{ $lesson->content_url }}</a>
                                </div>
                                @if($lesson->content_text)
                                    <div class="mt-3">{!! $lesson->content_text !!}</div>
                                @endif
                            @else
                                <!-- Text Content -->
                                <div class="typography bg-light p-4 rounded border">
                                    {!! $lesson->content_text ?? $lesson->content_url !!}
                                </div>
                            @endif
                        </div>

                        <!-- Lesson Description -->
                        @if($lesson->description)
                            <div class="alert alert-secondary mb-4">
                                <strong>Overview:</strong> {!! $lesson->description !!}
                            </div>
                        @endif

                        <!-- Completion Action -->
                        <div class="d-flex justify-content-end border-top pt-4">
                            @if($isCompleted)
                                <button class="btn btn-success btn-lg" disabled>
                                    <i class="bi bi-check-circle-fill me-2"></i> Completed
                                </button>
                            @else
                                <form action="{{ route('student.lessons.complete', $lesson->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        Mark as Complete <i class="bi bi-check-circle ms-2"></i>
                                    </button>
                                </form>
                            @endif

                            @if($nextLesson)
                                <a href="{{ route('student.courses.learn', ['course' => $course->id, 'lesson' => $nextLesson->id]) }}"
                                    class="btn btn-outline-secondary btn-lg ms-2">
                                    Next Lesson <i class="bi bi-chevron-right ms-1"></i>
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection