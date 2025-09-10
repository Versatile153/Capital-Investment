@extends('layouts.app1')

@section('content')
<div class="container py-5 text-center">
    <div class="results-container p-4 shadow-lg rounded bg-light">
        <h1 class="display-4 text-success mb-3">Congratulations!</h1>
        <p class="lead">You have completed the Sure555 Football Nicknames Quiz.</p>

        <div class="result-summary mt-4 mb-5">
            <h3 class="text-info">Your Results</h3>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="result-box p-3 bg-success text-white rounded shadow">
                        <h4>Total Questions</h4>
                        <p class="display-6">3</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="result-box p-3 bg-primary text-white rounded shadow">
                        <h4>Correct Answers</h4>
                        <p class="display-6">{{ $game->score }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="result-box p-3 bg-warning text-white rounded shadow">
                        <h4>Your Earnings</h4>
                        <p class="display-6">₦{{ number_format($game->winnings, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

       <div class="actions mt-4">
    <a href="/games/sure555-football-jersey-number-quiz" class="btn btn-lg my-2 btn-success px-5 mb-3 mb-md-0 w-80 w-md-auto">Play Again</a>
    <a href="/mygames" class="btn btn-lg  px-5 w-90 w-md-auto" style="background:#ff4136;color:white;">Back to Home</a>
</div>

    </div>
</div>

<!-- Styling -->
<style>
    .results-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .result-summary h3 {
        font-size: 1.75rem;
        font-weight: bold;
    }

    .result-box {
        transition: transform 0.3s ease;
    }

    .result-box:hover {
        transform: scale(1.05);
    }

    .btn-success {
        background-color: #28a745;
        border: none;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }
</style>
@endsection
