@extends('layouts.app1')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<style>
    /* Your existing CSS code remains unchanged */

    /* New styles for the timer */
    .timer {
        font-size: 1.5rem;
        font-weight: bold;
        color: #ff6600;
        margin-top: 20px;
    }

    .game-container {
        max-width: 800px;
        margin: auto;
        text-align: center;
        padding: 20px;
        position: relative;
    }

    .game-header {
        animation: fadeInDown 1s ease-out;
    }

    .game-title {
        font-size: 3rem;
        margin-bottom: 10px;
        color: #ffd700;
        text-shadow: 0 0 10px #ffd700, 0 0 20px #ff6600;
    }

    .game-description {
        font-size: 1.2rem;
    }

    .arena {
        margin-top: 30px;
        padding: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        animation: fadeIn 1.5s ease-out;
    }

    /* Clue Styles */
    .clue-container h3 {
        font-size: 1.8rem;
        margin-bottom: 10px;
    }

    .clue-text {
        font-size: 1.2rem;
        margin-bottom: 20px;
    }

    .answer-form {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .answer-input {
        width: 80%;
        padding: 10px;
        font-size: 1rem;
        border-radius: 5px;
        border: 2px solid #ffd700;
        margin-bottom: 15px;
    }

    .btn-answer {
        background: #ff6600;
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 1.2rem;
        cursor: pointer;
        border-radius: 5px;
        transition: transform 0.3s ease, background 0.3s ease;
    }

    .btn-answer:hover {
        background: #ffd700;
        transform: scale(1.1);
    }

    /* Background Animations */
    .background-animations {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        pointer-events: none;
    }

    .animation {
        position: absolute;
        animation: float 10s infinite ease-in-out;
        opacity: 0.7;
    }

    .animation.cloud {
        background: url('/images/cloud.png') no-repeat center / contain;
        width: 200px;
        height: 100px;
        top: 20%;
        left: 5%;
        animation-delay: 0s;
    }

    .animation.treasure {
        background: url('/images/treasure.png') no-repeat center / contain;
        width: 100px;
        height: 100px;
        bottom: 10%;
        right: 10%;
        animation-delay: 3s;
    }

    .animation.star {
        background: url('/images/star.png') no-repeat center / contain;
        width: 50px;
        height: 50px;
        top: 10%;
        left: 40%;
        animation-delay: 2s;
    }

    .animation.star:nth-child(4) {
        left: 70%;
        top: 50%;
        animation-delay: 4s;
    }

    /* Keyframes */
    @keyframes fadeInDown {
        0% {
            opacity: 0;
            transform: translateY(-30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-20px);
        }
    }
</style>
<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">{{ $treasureHunt->name }}</h1>
        <p class="game-description">{{ $treasureHunt->description }}</p>
    </div>

    <div class="arena">
        @if ($userProgress)
            <div class="clue-container">
                <h3>🕵️‍♂️ Current Clue</h3>
                <p class="clue-text">{{ $userProgress->clue->clue_text }}</p>
                
                <!-- Timer -->
                <div id="timer" class="timer">Time remaining: 5s</div>

                <form id="answerForm" action="{{ route('treasure-hunt.submitClue', ['id' => $treasureHunt->id]) }}" method="POST" class="answer-form">
                    @csrf
                    <input type="text" name="answer" placeholder="Type your answer..." class="answer-input" required>
                    <button type="submit" class="btn-answer">Submit Answer</button>
                </form>
            </div>
        @else
            <div class="start-message">
                <p>You have not started this treasure hunt yet. 🗺️</p>
            </div>
        @endif
    </div>

    <div class="background-animations">
        <div class="animation cloud"></div>
        <div class="animation treasure"></div>
        <div class="animation star"></div>
        <div class="animation star"></div>
        <div class="animation star"></div>
    </div>
</div>

@if (session('message'))
<script>
    Toastify({
        text: "{{ session('message') }}",
        duration: 3000,
        close: true,
        gravity: "top", // `top` or `bottom`
        position: "center", // `left`, `center` or `right`
        backgroundColor: "#4caf50",
        stopOnFocus: true, // Prevents dismissing of toast on hover
    }).showToast();
</script>
@endif

<script>
    // Timer countdown
    let timeRemaining = 10; // 5 seconds countdown
    const timerElement = document.getElementById("timer");

    const countdown = setInterval(function() {
        if (timeRemaining <= 0) {
            clearInterval(countdown);
            document.getElementById("answerForm").submit();  // Auto submit the form
        } else {
            timerElement.textContent = `Time remaining: ${timeRemaining}s`;
        }
        timeRemaining--;
    }, 1000);
</script>

@endsection
