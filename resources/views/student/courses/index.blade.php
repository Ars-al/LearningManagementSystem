@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0 text-gray-800">Browse Courses</h2>
                <p class="text-muted mb-0">Discover new skills and knowledge</p>
            </div>
            <form action="{{ route('student.courses.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search courses..."
                    value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        <div class="row">
            @forelse($courses as $course)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            @if($course->thumbnail)
                                <img src="{{ asset('storage/' . $course->thumbnail) }}" class="card-img-top h-100 object-fit-cover"
                                    alt="{{ $course->name }}">
                            @else
                                <i class="bi bi-journal-bookmark fs-1 text-secondary"></i>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-dark mb-1">{{ $course->name }}</h5>
                            <p class="text-muted small mb-2">by {{ $course->teacher->name }}</p>

                            <p class="card-text text-secondary mb-4 flex-grow-1">
                                {{ Str::limit($course->description, 100) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-clock me-1"></i> {{ $course->duration }}
                                </span>
                                <a href="{{ route('student.courses.show', $course->id) }}" class="btn btn-outline-primary">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-search fs-1 text-muted"></i>
                    </div>
                    <h5>No courses found</h5>
                    <p class="text-muted">Try adjusting your search terms or check back later.</p>
                    <a href="{{ route('student.courses.index') }}" class="btn btn-secondary mt-2">Clear Search</a>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $courses->links() }}
        </div>
    </div>
@endsection