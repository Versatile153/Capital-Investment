@extends('layouts.app')

@section('content')
<div class="landing-page-container d-flex justify-content-center align-items-center text-center text-light" style="height: 80vh; background: linear-gradient(90deg, #003366, #000044);">
    <div class="hero-section container text-center py-5">
    <h1 class="hero-title display-4 fw-bold animated fadeInDown">
        Welcome to the Sure555 Football Nicknames Quiz!
    </h1>
    <p class="hero-subtitle lead animated fadeInUp delay-1s" style="font-size:14px;">
        Put your knowledge to the test and win exciting rewards!
    </p>
    <button class="btn btn-lg btn-success start-btn animated fadeInUp delay-2s" id="start-quiz-btn">
        Start Now
    </button>
</div>

</div>


<!-- Quiz Modal -->
<div class="modal fade" id="quizModal" tabindex="-1" aria-labelledby="quizModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quizModalLabel">Sure555 Football Nicknames Qiz</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="quiz-timer text-center mb-4">
                    <h4 id="timer" class="text-danger fw-bold">Time Left: <span id="timer-value">10</span> seconds</h4>
                </div>
                <form action="{{ route('nicknames_of_fame.submitGame') }}" method="POST" id="quiz-form" class="needs-validation" novalidate>
                    @csrf
                    <div class="quiz-questions">
                        @foreach ($questions as $question)
                            <div class="question mb-4 p-3 rounded shadow-sm bg-light">
                                <h5 class="question-text mb-3">{{ $question->question }}</h5>
                                <div class="options">
                                    @foreach ($question->options as $option)
                                        <div class="form-check">
                                            <input 
                                                type="radio" 
                                                name="answers[{{ $question->id }}]" 
                                                value="{{ $option }}" 
                                                class="form-check-input" 
                                                id="option-{{ $question->id }}-{{ $loop->index }}" 
                                                required
                                            >
                                            <label class="form-check-label" for="option-{{ $question->id }}-{{ $loop->index }}">{{ $option }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-lg btn-success px-5" id="submit-quiz-btn">Submit Answers</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Include Toast.js CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<!-- Include Toast.js JS -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>


<script>
        // Check for success message
        @if(session('success'))
            Toastify({
                text: "{{ session('success') }}",
                duration: 3000,
                close: true,
                gravity: "top", // `top` or `bottom`
                position: "right", // `left`, `center` or `right`
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();
        @endif

        // Check for error message
        @if(session('error'))
            Toastify({
                text: "{{ session('error') }}",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
            }).showToast();
        @endif
    </script>

<!-- Styling -->
<style>
    .landing-page-container {
        background: url('/images/quiz-background.jpg') no-repeat center center;
        background-size: cover;
        height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .hero-section {
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
    }

    .hero-title {
        font-size: 3rem;
        margin-bottom: 20px;
    }

    .hero-subtitle {
        font-size: 1.5rem;
        margin-bottom: 30px;
    }

    .quiz-questions {
        max-height: 400px;
        overflow-y: auto;
    }

    .quiz-timer {
        font-size: 2rem;
        font-weight: bold;
    }

    .question {
        border: 1px solid #ddd;
        padding: 15px;
        background-color: #f9f9f9;
        border-radius: 10px;
    }

    .form-check-label {
        font-size: 1.1rem;
    }

    .btn-success {
        font-size: 1.25rem;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #28a745;
        color: #fff;
    }
</style>
<!-- Audio for ticking sound -->
<audio id="tick-sound" src="{{ asset('sounds/the-mechanical-wall-clock-ticks-one-minute-253101.mp3') }}" preload="auto"></audio>

<!-- JavaScript -->
<script>
    document.getElementById('start-quiz-btn').addEventListener('click', function () {
        const modal = new bootstrap.Modal(document.getElementById('quizModal'));
        modal.show();
        startTimer();
    });

    function startTimer() {
        let timer = 10;
        const timerElement = document.getElementById('timer-value');
        const tickSound = document.getElementById('tick-sound'); // Get the audio element
        const interval = setInterval(() => {
            timer--;
            timerElement.textContent = timer;

            // Play the ticking sound each time the timer ticks
            tickSound.currentTime = 0;  // Reset to the start of the sound
            tickSound.play();

            if (timer <= 0) {
                clearInterval(interval);
                document.getElementById('quiz-form').submit();
            }
        }, 1000);
    }
</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection
