@extends('layouts.teacher')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800">Edit Question</h2>
            <a href="{{ route('teacher.quizzes.show', $question->quiz_id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Quiz
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('teacher.questions.update', $question->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="question_text" class="form-label">Question Text</label>
                        <textarea class="form-control editor @error('question_text') is-invalid @enderror"
                            id="question_text" name="question_text"
                            rows="3">{{ old('question_text', $question->question_text) }}</textarea>
                        @error('question_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Question Type</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type"
                                onchange="toggleOptions()">
                                <option value="multiple_choice" {{ old('type', $question->type) == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                <option value="true_false" {{ old('type', $question->type) == 'true_false' ? 'selected' : '' }}>True / False</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="marks" class="form-label">Marks</label>
                            <input type="number" class="form-control @error('marks') is-invalid @enderror" id="marks"
                                name="marks" value="{{ old('marks', $question->marks) }}" min="1" required>
                            @error('marks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div id="mc_options" class="mb-3 p-3 bg-light rounded border">
                        <label class="form-label fw-bold">Options (Select the correct answer)</label>

                        @php $options = $question->options ?? ['', '', '', '']; @endphp
                        @for($i = 0; $i < 4; $i++)
                            <div class="input-group mb-2">
                                <div class="input-group-text">
                                    <input class="form-check-input mt-0" type="radio" name="correct_answer"
                                        value="{{ $options[$i] ?? '' }}" required {{ (old('correct_answer', $question->correct_answer) == ($options[$i] ?? '')) ? 'checked' : '' }}>
                                </div>
                                <input type="text" class="form-control" name="options[]" placeholder="Option {{ $i + 1 }}"
                                    value="{{ old('options.' . $i, $options[$i] ?? '') }}" required>
                            </div>
                        @endfor
                    </div>

                    <div id="tf_options" class="mb-3 p-3 bg-light rounded border" style="display: none;">
                        <label class="form-label fw-bold">Correct Answer</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="correct_answer" id="tf_true" value="True" {{ old('correct_answer', $question->correct_answer) == 'True' ? 'checked' : '' }}>
                            <label class="form-check-label" for="tf_true">True</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="correct_answer" id="tf_false" value="False"
                                {{ old('correct_answer', $question->correct_answer) == 'False' ? 'checked' : '' }}>
                            <label class="form-check-label" for="tf_false">False</label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Update Question
                        </button>
                        <a href="{{ route('teacher.quizzes.show', $question->quiz_id) }}"
                            class="btn btn-outline-secondary ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleOptions() {
            const type = document.getElementById('type').value;
            const mcOptions = document.getElementById('mc_options');
            const tfOptions = document.getElementById('tf_options');
            const mcInputs = mcOptions.querySelectorAll('input[type="text"]');
            const mcRadios = mcOptions.querySelectorAll('input[type="radio"]');

            if (type === 'multiple_choice') {
                mcOptions.style.display = 'block';
                tfOptions.style.display = 'none';
                mcInputs.forEach(input => input.required = true);

                // Fix radio values for MC
                mcInputs.forEach((input, index) => {
                    mcRadios[index].value = input.value;
                    input.addEventListener('input', function () {
                        mcRadios[index].value = this.value;
                    });
                });
            } else {
                mcOptions.style.display = 'none';
                tfOptions.style.display = 'block';
                mcInputs.forEach(input => input.required = false);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            toggleOptions();

            // Bind input listeners for MC
            const mcOptions = document.getElementById('mc_options');
            const mcInputs = mcOptions.querySelectorAll('input[type="text"]');
            const mcRadios = mcOptions.querySelectorAll('input[type="radio"]');

            mcInputs.forEach((input, index) => {
                input.addEventListener('input', function () {
                    mcRadios[index].value = this.value;
                    if (mcRadios[index].checked) {
                        // Need to ensure the checked value updates if the text changes
                    }
                });
            });
        });
    </script>
@endsection