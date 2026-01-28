<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hero-section {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 100px 0;
        }

        .feature-icon {
            font-size: 2.5rem;
            color: #4e73df;
            margin-bottom: 1rem;
        }

        .card-course {
            transition: transform 0.2s;
        }

        .card-course:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15);
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i> LMS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#courses">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                </ul>
                <div class="d-flex">
                    @if (Route::has('login'))
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light me-2">Dashboard</a>
                            @elseif(auth()->user()->isTeacher())
                                <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-light me-2">Dashboard</a>
                            @else
                                <a href="{{ route('student.dashboard') }}" class="btn btn-outline-light me-2">My Learning</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary">Sign up</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-4">Master New Skills Today</h1>
            <p class="lead mb-5 opacity-75">Join thousands of learners achieving their goals with our comprehensive
                learning management system.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 fw-bold text-primary">Get Started</a>
            @else
                <a href="{{ route('student.courses.index') }}" class="btn btn-light btn-lg px-5 fw-bold text-primary">Browse
                    Courses</a>
            @endguest
        </div>
    </header>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Why Choose Us?</h2>
                <p class="text-muted">Everything you need to succeed in one place</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="p-4 bg-white rounded shadow-sm h-100">
                        <i class="bi bi-laptop feature-icon"></i>
                        <h4>Learn Anywhere</h4>
                        <p class="text-muted">Access your courses from any device, anytime. Learn at your own pace.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4 bg-white rounded shadow-sm h-100">
                        <i class="bi bi-people feature-icon"></i>
                        <h4>Expert Instructors</h4>
                        <p class="text-muted">Learn from industry professionals who are experts in their fields.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4 bg-white rounded shadow-sm h-100">
                        <i class="bi bi-award feature-icon"></i>
                        <h4>Earn Certificates</h4>
                        <p class="text-muted">Get recognized for your achievements with verifiable certificates.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Courses -->
    <section id="courses" class="py-5">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold mb-0">Featured Courses</h2>
                    <p class="text-muted mb-0">Explore our most popular content</p>
                </div>
                <a href="{{ route('student.courses.index') }}" class="btn btn-outline-primary">View All Courses</a>
            </div>

            <div class="row g-4">
                @forelse($featuredCourses as $course)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm card-course">
                            <div class="bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center"
                                style="height: 200px;">
                                @if($course->thumbnail)
                                    <img src="{{ asset('storage/' . $course->thumbnail) }}"
                                        class="card-img-top h-100 object-fit-cover" alt="{{ $course->name }}">
                                @else
                                    <i class="bi bi-journal-bookmark fs-1 text-secondary"></i>
                                @endif
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $course->name }}</h5>
                                <p class="card-text text-muted small mb-3">{{ Str::limit($course->description, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-clock me-1"></i> {{ $course->duration }}
                                    </span>
                                    <span class="text-muted small">By {{ $course->teacher->name }}</span>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 pt-0 pb-4">
                                <div class="d-grid">
                                    <a href="{{ route('student.courses.show', $course->id) }}"
                                        class="btn btn-primary">Enroll Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">New courses coming soon!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Learning Management System. All rights reserved.</p>
        </div>
    </footer>

    @include('partials.theme-toggle')
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>