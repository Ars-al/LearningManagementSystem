@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">Edit Lesson: {{ $lesson->title }}</h2>
            <a href="{{ route('teacher.courses.modules.index', $lesson->module->course_id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Modules
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('teacher.lessons.update', $lesson->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Lesson Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                            value="{{ old('title', $lesson->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description (Optional)</label>
                        <textarea class="form-control editor @error('description') is-invalid @enderror" id="description"
                            name="description" rows="2">{{ old('description', $lesson->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="content_type" class="form-label">Content Type</label>
                            <select class="form-select @error('content_type') is-invalid @enderror" id="content_type"
                                name="content_type" required onchange="toggleContentFields()">
                                <option value="text" {{ old('content_type', $lesson->content_type) == 'text' ? 'selected' : '' }}>Text / Article</option>
                                <option value="video" {{ old('content_type', $lesson->content_type) == 'video' ? 'selected' : '' }}>Video Upload</option>
                                <option value="pdf" {{ old('content_type', $lesson->content_type) == 'pdf' ? 'selected' : '' }}>PDF Document</option>
                                <option value="link" {{ old('content_type', $lesson->content_type) == 'link' ? 'selected' : '' }}>External Link</option>
                            </select>
                            @error('content_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="duration_minutes" class="form-label">Duration (Minutes)</label>
                            <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror"
                                id="duration_minutes" name="duration_minutes"
                                value="{{ old('duration_minutes', $lesson->duration_minutes) }}" min="0">
                            @error('duration_minutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="order" class="form-label">Order</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" id="order"
                                name="order" value="{{ old('order', $lesson->order) }}" min="0" required>
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Dynamic Content Fields -->
                    <div id="text_field" class="mb-3 content-field">
                        <label for="content_text" class="form-label">Lesson Content</label>
                        <textarea class="form-control editor @error('content_text') is-invalid @enderror" id="content_text"
                            name="content_text"
                            rows="10">{{ old('content_text', $lesson->content_text ?? $lesson->content_url) }}</textarea>
                        <div class="form-text">Markdown is supported.</div>
                        @error('content_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="file_field" class="mb-3 content-field" style="display: none;">
                        @if($lesson->content_url && ($lesson->content_type == 'video' || $lesson->content_type == 'pdf'))
                            <div class="alert alert-info py-2 mb-2">
                                <i class="bi bi-file-earmark-check"></i> Current file: {{ basename($lesson->content_url) }}
                            </div>
                        @endif

                        <label for="content_file" class="form-label">Replace File (Optional)</label>
                        <input type="file" class="form-control @error('content_file') is-invalid @enderror"
                            id="content_file" name="content_file">
                        <div class="form-text" id="file_help">Max size: 100MB. Leave empty to keep current file.</div>
                        @error('content_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Lesson
                        </button>
                        <a href="{{ route('teacher.courses.modules.index', $lesson->module->course_id) }}"
                            class="btn btn-outline-secondary ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleContentFields() {
            const type = document.getElementById('content_type').value;
            const textField = document.getElementById('text_field');
            const fileField = document.getElementById('file_field');
            const textLabel = document.querySelector('label[for="content_text"]');
            const fileHelp = document.getElementById('file_help');

            if (type === 'text' || type === 'link') {
                textField.style.display = 'block';
                fileField.style.display = 'none';
                textLabel.textContent = type === 'link' ? 'Link URL' : 'Lesson Content';
                document.getElementById('content_text').rows = type === 'link' ? 2 : 10;
            } else {
                textField.style.display = 'none';
                fileField.style.display = 'block';

                if (type === 'video') {
                    document.getElementById('content_file').accept = 'video/*';
                    fileHelp.textContent = 'Upload generic video formats (MP4, WebM). Max 100MB.';
                } else {
                    document.getElementById('content_file').accept = '.pdf';
                    fileHelp.textContent = 'Upload PDF documents only. Max 100MB.';
                }
            }
        }

        // Run on load to set correct state
        document.addEventListener('DOMContentLoaded', toggleContentFields);
    </script>
@endsection