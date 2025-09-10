@extends('layouts.app')

@section('content')
<div class="container py-2">
    <!-- Initial Congratulations message and Check Results button -->
    <div id="initial-view" class="d-flex justify-content-center align-items-center" style="height: 60vh; position: relative;">
        <div class="text-center">
            <h1 class="display-4 text-center mb-4 animated fadeIn text-gradient">Game Result</h1>

            <!-- Conditional User Message -->
            @if($game->winning_amount > 0)
                <p class="lead text-center mb-4 text-success animated fadeIn">Congratulations, {{ $game->user->name }}! You reached this far!</p>
            @else
                <p class="lead text-center mb-4 text-danger animated fadeIn">Sorry, {{ $game->user->name }}! Better luck next time. Try again!</p>
            @endif

            <!-- Button to trigger the results -->
            <a href="javascript:void(0)" id="check-results-btn" class="btn btn-lg" style="font-size:18px; padding: 18px 35px; background: linear-gradient(45deg, #ff6a00, #ee0979); color: white; border-radius: 50px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); transition: all 0.3s ease;">
                Check Results
            </a>
        </div>
    </div>
<!-- Game result information will appear as an overlay -->
<div id="result-overlay" class="d-none" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.75); color: white; z-index: 9999; padding: 0;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg animate__animated animate__fadeInUp" style="background-color: #ffffff; color: #000060;">
                    <div class="card-body position-relative">
                        <!-- Close Button -->
                        <button type="button" class="btn-close position-absolute top-0 end-0 p-3" style="color: #000060;" onclick="closeResultOverlay()"></button>

                        <!-- Header with animation -->
                        <div class="text-center mb-4">
                            <h5 class="card-title mb-3" style="font-size: 20px; color: #000060; animation: slideIn 1s ease-out;">
                                {{ $game->user->name }}! Congratulations on your feat!
                            </h5>
                            <p class="lead mb-3" style="font-size: 14px; color: #000060; animation: fadeIn 2s ease-out;">
                                You did great! Keep playing, and you could win even bigger rewards next time. Don’t give up!
                            </p>
                        </div>

                        <!-- Game result list -->
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-gradient-to-r from-blue-500 to-green-500 text-white border-0">
                                Game Type: 
                                <span class="badge bg-light text-dark">{{ $game->game_type }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-gradient-to-r from-orange-400 to-yellow-500 text-white border-0">
                                Stake Amount: 
                                <span class="badge bg-dark text-light">N{{ number_format($game->stake_amount, 2) }}</span>
                            </li>
                            
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-gradient-to-r from-orange-400 to-yellow-500 text-white border-0">
    Correct Answers: 
    <span class="badge bg-dark text-light">
        {{ $correctAnswers }} <!-- Display the number of correct answers -->
    </span>
</li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-gradient-to-r from-green-400 to-blue-500 text-white border-0">
                                Winning Amount: 
                                <span class="badge bg-light text-dark">N{{ number_format($game->winning_amount, 2) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-gradient-to-r from-pink-400 to-purple-500 text-white border-0">
                                Deposit Balance: 
                                <span class="badge bg-light text-dark">
                                    N{{ number_format($game->user->deposits()->where('status', 'approved')->sum('amount'), 2) }}
                                </span>
                               
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-gradient-to-r from-pink-400 to-purple-500 text-white border-0">
                                Wallet Balance: 
                               <span class="badge bg-light text-dark">
                                    N{{ number_format($game->user->walletEntries()->sum('winning_amount'), 2) }}
                                </span>
                               
                            </li>
                             
                        </ul>

                        <!-- Play Again Button -->
                        <div class="text-center mt-5">
                            <a href="/games/sure555-trivia-games" class="btn btn-lg" style="font-size:18px; padding: 18px 35px; background: linear-gradient(45deg, #ff6a00, #ee0979); color: white; border-radius: 50px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); transition: all 0.3s ease;">
                                Play Again
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Close result overlay
    function closeResultOverlay() {
        document.getElementById('result-overlay').classList.add('d-none');
    }
</script>

<style>
    /* Slide in animation for header */
    @keyframes slideIn {
        0% {
            transform: translateX(-100%);
            opacity: 0;
        }
        100% {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Fade in animation for the paragraph */
    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    /* Full width on mobile */
    #result-overlay {
        width: 100%;
        left: 0;
        right: 0;
        z-index: 9999;
    }

    /* Ensuring the card takes full width on mobile */
    .card {
        width: 100%;
    }

    /* Close button style */
    .btn-close {
        color: #000060;
        font-size: 1.5rem;
        background: transparent;
        border: none;
    }

    /* Ensure the card background color is white and content is well spaced */
    .card-body {
        padding: 25px;
    }

    /* Button transition effects */
    .btn {
        font-size: 18px;
        padding: 18px 35px;
        background: linear-gradient(45deg, #ff6a00, #ee0979);
        color: white;
        border-radius: 50px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .btn:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
        transform: translateY(-3px);
    }

    /* Badge color styling for consistency */
    .badge {
        font-size: 1rem;
    }
</style>

<script>
    // Close result overlay
    function closeResultOverlay() {
        document.getElementById('result-overlay').classList.add('d-none');
    }
</script>

<style>
    /* Slide in animation for header */
    @keyframes slideIn {
        0% {
            transform: translateX(-100%);
            opacity: 0;
        }
        100% {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Fade in animation for the paragraph */
    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    /* Full width on mobile */
    #result-overlay {
        width: 100%;
        left: 0;
        right: 0;
    }

    /* Ensuring the card takes full width on mobile */
    .card {
        width: 100%;
    }
</style>

           

    <!-- Audio Element -->
    <audio id="resultSound" src="{{ asset('sounds/mixkit-small-group-cheer-and-applause-518.wav') }}" preload="auto"></audio>
</div>

<script>
    // Function to trigger sound and display the result overlay
    document.getElementById('check-results-btn').addEventListener('click', function() {
        // Play sound
        var audio = document.getElementById('resultSound');
        audio.play().catch(function(error) {
            console.log('Autoplay blocked, please interact with the page first');
        });

        // Hide the initial view
        document.getElementById('initial-view').style.display = 'none';

        // Show the result overlay
        document.getElementById('result-overlay').classList.remove('d-none');
    });
</script>

<!-- Additional styles for animations and colors -->
<style>
    /* Gradient text effect for the title */
    .text-gradient {
        background: linear-gradient(to right, #FF7E5F, #FEB47B);
        -webkit-background-clip: text;
        color: transparent;
    }

    /* Add fade-in and animation effects */
    .animated {
        animation-duration: 1s;
    }

    .fadeIn {
        animation-name: fadeIn;
    }

    /* Custom fade-in effect */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Card animation for a slide-up effect */
    .animate__fadeInUp {
        animation-name: fadeInUp;
        animation-duration: 1s;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Adding gradients to the list items for a colorful feel */
    .bg-gradient-to-r {
        background: linear-gradient(to right, #6a11cb, #2575fc);
    }
</style>
@endsection
