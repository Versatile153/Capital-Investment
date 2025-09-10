@extends('layouts.app')

@section('content')

<style>
    /* Hover effect on cards */
    .card:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    /* Hover effect on titles */
    .card-title:hover {
        color: #ffffff;
        text-shadow: 2px 2px 10px #ff4136;
    }

    /* Hover effect on buttons */
    .animated-btn:hover {
        background-color: #ff6f61;
        transform: scale(1.1);
    }

    /* Add fade-in animation on page load */
    .container {
        animation: fadeIn 2s ease-in-out;
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    /* Styling for the page */
    .container {
        font-size: 14px;
        background-color: #181818;
        color: #ffffff;
    }

    h1 {
        color: #000060;
        font-size: 36px;
        font-weight: bold;
        text-shadow: 2px 2px 10px #ff4136;
        text-align: center;
        margin-bottom: 30px;
    }

    .card-body {
        transition: transform 0.3s ease;
    }

    .card-text {
        color: #b0b0b0;
        font-size: 14px;
        transition: color 0.3s ease;
    }

    .btn {
        background-color: #ff4136;
        color: white;
        border-radius: 5px;
        padding: 10px 20px;
        font-weight: bold;
        text-transform: uppercase;
        transition: transform 0.3s ease, background-color 0.3s ease;
    }

    .btn:hover {
        background-color: #ff6f61;
        transform: scale(1.1);
    }

    .card {
        background-color: #212121;
        color: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Responsive card layout */
    @media (max-width: 768px) {
        .card-body {
            padding: 20px;
        }

        h1 {
            font-size: 30px;
        }
    }
</style>

<div class="container py-5">
    <h1 class="mb-4">Treasure Hunts</h1>

    <div class="row">
        @foreach($treasureHunts as $treasureHunt)
        <div class="col-md-4 mb-4">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $treasureHunt->name }}</h5>
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($treasureHunt->description, 100, '...') }}</p>
                    <a href="{{ route('treasure-hunt.show', $treasureHunt->id) }}" class="btn animated-btn">
                        View Treasure Hunt
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection
