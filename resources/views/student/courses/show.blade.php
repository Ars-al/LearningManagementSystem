@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Course Header -->
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-body p-0">
                        <div class="bg-primary text-white p-5 rounded-top">
                            <span class="badge bg-warning text-dark mb-2">COURSE</span>
                            <h1 class="fw-bold mb-3">{{ $course->name }}</h1>
                            <div class="lead mb-4">{!! $course->description !!}</div>
                            <div class="d-flex align-items-center">
                                <div class="me-4">
                                    <i class="bi bi-person-circle me-2"></i>
                                    <span>Instructor: <strong>{{ $course->teacher->name }}</strong></span>
                                </div>
                                <div>
                                    <i class="bi bi-clock me-2"></i>
                                    <span>Duration: <strong>{{ $course->duration }}</strong></span>
                                </div>
                            </div>

                            @if($isEnrolled)
                                <div class="mt-4 pt-3 border-top border-white-50">
                                    <a href="{{ route('student.courses.assignments.index', $course->id) }}"
                                        class="btn btn-outline-light btn-sm me-2">
                                        <i class="bi bi-clipboard-check me-1"></i> Assignment
                                    </a>
                                    <a href="{{ route('student.courses.quizzes.index', $course->id) }}"
                                        class="btn btn-outline-light btn-sm">
                                        <i class="bi bi-lightning-charge me-1"></i> Quizzes
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Course Syllabus -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white">
                        <h5 class="m-0 font-weight-bold text-primary">Course Content</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="courseAccordion">
                            @forelse($course->modules->sortBy('order') as $index => $module)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $module->id }}">
                                        <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $module->id }}">
                                            {{ $module->title }}
                                            <span
                                                class="ms-2 badge bg-light text-secondary border">{{ $module->lessons->count() }}
                                                Lessons</span>
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $module->id }}"
                                        class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                        data-bs-parent="#courseAccordion">
                                        <div class="accordion-body p-0">
                                            <ul class="list-group list-group-flush">
                                                @foreach($module->lessons->sortBy('order') as $lesson)
                                                    <li
                                                        class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                                                        <div class="d-flex align-items-center">
                                                            <i class="bi bi-play-circle text-muted me-3"></i>
                                                            @if($isEnrolled)
                                                                <a href="{{ route('student.courses.learn', ['course' => $course->id, 'lesson' => $lesson->id]) }}" class="text-decoration-none text-dark stretched-link">
                                                                    <span>{{ $lesson->title }}</span>
                                                                </a>
                                                            @else
                                                                <span>{{ $lesson->title }}</span>
                                                            @endif
                                                        </div>
                                                        @if($isEnrolled)
                                                            <!-- Lock icon or status could go here -->
                                                        @else
                                                            <i class="bi bi-lock text-muted"></i>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted p-3">No modules available yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrollment Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow mb-4 sticky-top" style="top: 20px; z-index: 1;">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            @if($course->thumbnail)
                                <img src="{{ asset('storage/' . $course->thumbnail) }}" class="img-fluid rounded mb-3"
                                    alt="{{ $course->name }}">
                            @else
                                <div class="bg-light rounded p-5 mb-3">
                                    <i class="bi bi-journal-bookmark fs-1 text-secondary"></i>
                                </div>
                            @endif
                        </div>

                        @if($isEnrolled)
                            <div class="alert alert-success text-center">
                                <i class="bi bi-check-circle-fill me-2"></i> You are enrolled!
                            </div>
                            <a href="{{ route('student.courses.learn', $course->id) }}"
                                class="btn btn-primary w-100 btn-lg mb-3">
                                <i class="bi bi-play-fill"></i> Continue Learning
                            </a>
                        @else
                            <h3 class="text-center font-weight-bold mb-3">Free</h3>
                            <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100 btn-lg mb-3">
                                    Enroll Now
                                </button>
                            </form>
                        @endif

                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span><i class="bi bi-people me-2"></i> Students Enrolled</span>
                                <strong>{{ $course->enrollments->count() }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span><i class="bi bi-journal-text me-2"></i> Modules</span>
                                <strong>{{ $course->modules->count() }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span><i class="bi bi-globe me-2"></i> Language</span>
                                <strong>English</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection