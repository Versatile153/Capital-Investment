@extends('layouts.app1')

@section('content')
<div class="container mt-5">
    <!-- Header with Game Center Style -->
    <h1 class="text-center mb-5 text-light" style="font-family: 'Comic Sans MS', cursive, sans-serif; font-size: 3rem; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">Football Quiz Challenge Center</h1>
    
    <div class="text-center" style="max-width: 600px; margin: 0 auto;">
        <p class="mb-4 text-light" style="font-size: 14px; font-family: 'Arial', sans-serif;">
            Welcome to the History Challenge Game Center! <br>
            Get ready to test your knowledge. The rules are simple:
            <ul class="list-unstyled text-light" style="font-size: 14px; line-height: 1.6;">
                <li>This level one game costs N200, make sure you have up to the amount in your wallet!</li>
                <li>Answer all three questions within 10 seconds!</li>
                <li>Choose one answer per question and hit "Submit Answers" to submit.</li>
                <li>Your answers will automatically be submitted when the time runs out.</li>
                <li>Click "Start Game" to begin and the questions will appear with the timer.</li>
                <li>Each correct answer is N200 and if you get all questions correctly, you win N600.</li>
            </ul>
            Good luck and enjoy the game!
        </p>
    </div>

    <!-- Error Alert -->
    @if ($errors->any())
    <div id="errorAlert" class="alert alert-danger alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; max-width: 90%; text-align: center;">
        <strong>Error!</strong> 
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        setTimeout(function() {
            const errorAlert = document.getElementById('errorAlert');
            if (errorAlert) {
                errorAlert.classList.remove('show');
                errorAlert.classList.add('fade');
            }
        }, 5000); // Fade after 5 seconds
    </script>
    @endif
    <style>
        /* Redesigning the Start Game Button */
.start-btn {
    position: relative;
    padding: 15px 40px;
    background: linear-gradient(135deg, #ff416c, #ff4b2b, #ff7e5f, #feb47b);
    background-size: 300% 300%;
    border: none;
    color: white;
    font-size: 1.5rem;
    font-weight: bold;
    border-radius: 30px;
    text-align: center;
    text-transform: uppercase;
    transition: all 0.4s ease;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* Animating the button gradient */
@keyframes gradientAnimation {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.start-btn {
    animation: gradientAnimation 3s ease infinite;
}

/* Hover effect */
.start-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
}

/* Glowing and pulse effect on hover */
.start-btn:hover .btn-text {
    animation: pulseEffect 1.2s infinite;
}

@keyframes pulseEffect {
    0% { text-shadow: 0 0 5px #fff, 0 0 10px #ff416c, 0 0 15px #ff416c; }
    50% { text-shadow: 0 0 10px #fff, 0 0 20px #ff416c, 0 0 30px #ff416c; }
    100% { text-shadow: 0 0 5px #fff, 0 0 10px #ff416c, 0 0 15px #ff416c; }
}

/* Adding a subtle icon on the button */
.start-btn .btn-icon {
    font-size: 1.5rem;
    margin-left: 10px;
}

/* Smooth transition on click */
.start-btn:active {
    transform: scale(0.98);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

/* Text inside the button */
.start-btn .btn-text {
    font-family: 'Comic Sans MS', cursive, sans-serif;
    font-size: 1.5rem;
    transition: text-shadow 0.3s ease;
}
/* Button styling */
.start-btn {
    background: linear-gradient(135deg, #003366, #ffd700); /* Dark blue to gold gradient */
    background-size: 400% 400%;
    color: white; /* Text color */
    border: none; /* No border */
    padding: 12px 30px; /* Padding for the button */
    font-size: 16px; /* Font size */
    text-transform: uppercase; /* Uppercase text */
    cursor: pointer; /* Pointer cursor on hover */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Subtle shadow */
    transition: all 0.3s ease; /* Smooth transition for effects */
}

.start-btn:hover {
    background-position: 100% 50%; /* Shift gradient on hover */
    transform: scale(1.05); /* Slightly enlarge the button */
}

.start-btn:focus {
    outline: none; /* Remove focus outline */
}

.start-btn .btn-text {
    font-weight: bold;
}

.start-btn .btn-icon {
    margin-left: 10px; /* Space between text and icon */
}

/* Animate gradient background */
@keyframes backgroundAnimation {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.animate-gradient {
    animation: backgroundAnimation 10s ease infinite;
}

    </style>

    <!-- Start Game Button with Gradient and Hover Effect -->
    <div class="text-center">
    <button type="button" class="btn btn-lg my-4 animate-gradient start-btn" id="startBtn" data-bs-toggle="modal" data-bs-target="#triviaModal" onclick="startTimer()">
    <span class="btn-text">Start Game</span>
    <span class="btn-icon">&#x1F3AE;</span> <!-- Game controller icon -->
</button>

</div>


    <style>
    
    /* Modal and Timer Design */
    .modal-content {
        background: linear-gradient(135deg, #f6d365, #fda085);
        border-radius: 15px;
        border: none;
    }

    .clock-container {
        display: inline-block;
        width: 100px;
        height: 100px;
        border: 5px solid blue;
        border-radius: 50%;
        background-color: white;
        position: relative;
        margin: 10px auto;
        animation: glow 1s infinite alternate;
        box-shadow: 0 0 20px rgba(255, 193, 7, 0.5);
    }

    .clock-face {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
    }

    .clock-inner {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 80%;
        height: 80%;
        background-color: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
    }

    .time-display {
        font-size: 36px;
        font-weight: bold;
        color: #fff;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.6);
    }

    @keyframes glow {
        0% {
            box-shadow: 0 0 20px rgba(255, 193, 7, 0.5);
        }
        100% {
            box-shadow: 0 0 40px rgba(255, 193, 7, 0.7);
        }
    }

    /* Timer and game text styles */
    .modal-header h5 {
        color: #fff;
        font-size: 1.75rem;
        font-family: 'Comic Sans MS', cursive, sans-serif;
    }

    /* Background transition for Game Center */
  body {
    background: linear-gradient(135deg, #003366, #ffd700); /* Dark blue to gold gradient */
    background-size: 400% 400%;
    animation: backgroundAnimation 10s ease infinite;
    font-size: 14px;
    color: #000060;
}

@keyframes backgroundAnimation {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}


    @keyframes backgroundAnimation {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Card styles */
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
    </style>
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <!-- Modal for History Game -->
    <div class="modal fade" id="triviaModal" tabindex="-1" aria-labelledby="triviaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header text-center">
                    <div class="w-100">
                        <!-- Timer Display -->
                        <div class="clock-container mx-auto">
                            <div class="clock-face">
                                <div class="clock-inner">
                                    <span id="time" class="time-display">10</span>
                                </div>
                            </div>
                        </div>
                        <h5 class="mt-2">Football Quiz Challenge Game</h5>
                    </div>
                </div>
                <div class="modal-body">
                    <!-- Questions -->
                    <form action="{{ route('football.play') }}" method="POST" id="triviaForm">
    @csrf
    <div id="questions">
        @foreach($questions as $question)
            <div class="card mb-4 shadow-lg border-light">
                <div class="card-body">
                    <!-- Display the Question -->
                    <h5 class="card-title text-center text-dark" style="font-size: 18px; font-weight: bold;">
                        {{ $question->question }}
                    </h5>

                    <!-- Display the Options -->
                    <div class="options text-center">
                        @if(is_array($question->options))
                            @foreach($question->options as $key => $option)
                                <div class="form-check form-check-inline">
                                    <!-- Correct Radio Input Names -->
                                    <input 
                                        class="form-check-input" 
                                        type="radio" 
                                        name="answers[{{ $question->id }}]" 
                                        value="{{ $option }}" 
                                        id="option_{{ $key }}_{{ $question->id }}">

                                    <!-- Option Label -->
                                    <label 
                                        class="form-check-label" 
                                        for="option_{{ $key }}_{{ $question->id }}" 
                                        style="color: #000060; font-size: 14px;">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        @else
                            <!-- Error Message if Options are Not Properly Formatted -->
                            <p class="text-danger">Error: Options for this question are not formatted correctly.</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Submit Button -->
    <div class="text-center">
        <button type="submit" class="btn btn-success btn-lg mt-4">Submit Answers</button>
    </div>
</form>

                </div>
            </div>
        </div>
    </div>
<audio id="tickSound" src="{{ asset('sounds/alarm-clock-90867.mp3') }}" preload="auto"></audio>

 <style>
        /* Overlay style */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .overlay .btn {
            font-size: 20px;
            padding: 10px 20px;
        }
    </style>

  <script>
    let time = 10;
    const timeDisplay = document.getElementById("time");
    const tickSound = document.getElementById("tickSound"); // Get the audio element

    // Start Timer when the start button is clicked
    function startTimer() {
        const timer = setInterval(function() {
            if (time <= 0) {
                clearInterval(timer);
                document.getElementById("triviaForm").submit();
            } else {
                timeDisplay.textContent = time;
                time--;

                // Play ticking sound each time the timer updates
                tickSound.currentTime = 0; // Reset audio to start from the beginning
                tickSound.play(); // Play the sound
            }
        }, 1000);
    }
</script>

</div>
@endsection
