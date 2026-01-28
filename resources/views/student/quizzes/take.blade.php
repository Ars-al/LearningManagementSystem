@extends('layouts.student')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form action="{{ route('student.quizzes.submit', $attempt->id) }}" method="POST" id="quizForm">
                    @csrf

                    <div class="d-flex justify-content-between align-items-center mb-4 sticky-top bg-light p-3 rounded shadow-sm"
                        style="top: 20px; z-index: 100;">
                        <h4 class="m-0">{{ $quiz->title }}</h4>
                        <div class="text-end">
                            @if($quiz->time_limit)
                                <span class="badge bg-warning text-dark fs-6" id="timer">
                                    <i class="bi bi-stopwatch"></i> <span id="timeRemaining">--:--</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    @foreach($quiz->questions as $index => $question)
                        <div class="card shadow mb-4">
                            <div class="card-header bg-white py-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Question {{ $index + 1 }}</h6>
                                    <span class="badge bg-secondary">{{ $question->marks }} Marks</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="lead mb-4">{{ $question->question_text }}</p>

                                <div class="list-group">
                                    @if($question->type == 'multiple_choice')
                                        @foreach($question->options as $option)
                                            <label class="list-group-item list-group-item-action">
                                                <input class="form-check-input me-2" type="radio" name="answers[{{ $question->id }}]"
                                                    value="{{ $option }}">
                                                {{ $option }}
                                            </label>
                                        @endforeach
                                    @elseif($question->type == 'true_false')
                                        <label class="list-group-item list-group-item-action">
                                            <input class="form-check-input me-2" type="radio" name="answers[{{ $question->id }}]"
                                                value="True">
                                            True
                                        </label>
                                        <label class="list-group-item list-group-item-action">
                                            <input class="form-check-input me-2" type="radio" name="answers[{{ $question->id }}]"
                                                value="False">
                                            False
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="d-grid pb-5">
                        <button type="submit" class="btn btn-primary btn-lg"
                            onclick="return confirm('Submit your answers?');">
                            Submit Quiz
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($quiz->time_limit)
        <script>
            // Timer Logic
            const timeLimitMinutes = {{ $quiz->time_limit }};
            const startTime = new Date("{{ $attempt->started_at }}").getTime();
            const endTime = startTime + (timeLimitMinutes * 60 * 1000);

            const timerElement = document.getElementById('timeRemaining');

            function updateTimer() {
                const now = new Date().getTime();
                const distance = endTime - now;

                if (distance < 0) {
                    clearInterval(timerInterval);
                    timerElement.innerHTML = "EXPIRED";
                    document.getElementById('quizForm').submit();
                    return;
                }

                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                timerElement.innerHTML = minutes + "m " + seconds + "s";
            }

            const timerInterval = setInterval(updateTimer, 1000);
            updateTimer(); // Initial call
        </script>
    @endif
@endsection