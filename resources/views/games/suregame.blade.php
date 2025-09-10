@extends('layouts.app')

@section('content')

    <style>
        body {
            background: linear-gradient(45deg, #001f3f, #007bff, #39cccc);
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .game-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            transform: scale(1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .game-card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        }

        .game-card img {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .game-card-title {
            background: linear-gradient(45deg, #ff851b, #ffdc00);
            color: #fff;
            padding: 10px;
            text-align: center;
            border-radius: 0 0 15px 15px;
        }

        .btn-learn-more {
            background-color: #ff4136;
            color: #fff;
            font-weight: bold;
            animation: glow 1.5s infinite;
        }

        .btn-learn-more:hover {
            background-color: #ff851b;
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 5px #ff4136;
            }
            50% {
                box-shadow: 0 0 20px #ff4136;
            }
        }

        .modal-content {
            background: linear-gradient(45deg, #007bff, #39cccc);
            color: #fff;
            border-radius: 20px;
        }

        .modal-header {
            border-bottom: none;
        }

        .modal-footer {
            border-top: none;
        }
    </style>
</head>
<body>
    <section id="game-center" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Sure555 Game Center</h2>
            <div class="row g-4">
                <!-- Game Card -->
@php
$games = [
    ['title' => 'Sure555 Trivia Games', 'description' => 'Test your knowledge and win big with exciting trivia challenges!', 'image' => 'https://i.imgur.com/YFSsNdS.jpeg', 'slug' => 'sure555-trivia-games'],
    ['title' => 'Sure555 Spin Wheel', 'description' => 'Spin the wheel and watch your luck turn into prizes!', 'image' => 'https://i.imgur.com/jd9sIfX.png', 'slug' => 'sure555-spin-wheel'],
    ['title' => 'Sure555 Wheel of Fortune', 'description' => 'Take a spin and claim your fortune in this thrilling game!', 'image' => 'https://i.imgur.com/Pvrb5EK.jpeg', 'slug' => 'sure555-wheel-of-fortune'],
    ['title' => 'Sure555 Dice Games', 'description' => 'Roll the dice and see if you’ve got the magic touch!', 'image' => 'https://i.imgur.com/CSiB0b7.jpeg', 'slug' => 'sure555-dice-games'],
    ['title' => 'Sure555 Interactive Stories', 'description' => 'Dive into interactive adventures where your choices matter!', 'image' => 'https://i.imgur.com/K1Yw2OP.jpeg', 'slug' => 'sure555-interactive-stories'],
    ['title' => 'Sure555 Word Search Puzzle', 'description' => 'Find the hidden words in this brain-teasing puzzle game!', 'image' => 'https://i.imgur.com/zbE5ACl.jpeg', 'slug' => 'sure555-word-search-puzzle'],
    ['title' => 'Sure555 Typing Speed Challenge', 'description' => 'Show off your typing skills and climb the leaderboard!', 'image' => 'https://i.imgur.com/jhhPNNo.jpeg', 'slug' => 'sure555-typing-speed-challenge'],
    ['title' => 'Sure555 Treasure Hunt', 'description' => 'Embark on a treasure hunt and uncover hidden riches!', 'image' => 'https://i.imgur.com/ym2Rw8K.jpeg', 'slug' => 'sure555-treasure-hunt'],
    ['title' => 'Sure555 Math Challenge', 'description' => 'Sharpen your math skills with fun and competitive challenges!', 'image' => 'https://i.imgur.com/wHFYWeu.jpeg', 'slug' => 'sure555-math-challenge'],
    ['title' => 'Sure555 Color Matching Game', 'description' => 'Match colors quickly and accurately to score big!', 'image' => 'https://i.imgur.com/L1wvCZc.jpeg', 'slug' => 'sure555-color-matching-game'],
    ['title' => 'Sure555 Penalty Shooting', 'description' => 'Feel the thrill of the stadium as you score the ultimate penalty goals!', 'image' => 'https://i.imgur.com/b1dcOus.jpeg', 'slug' => 'sure555-penalty-shooting'],
    ['title' => 'Sure555 Spelling Bees', 'description' => 'Master spelling challenges and become the champion!', 'image' => 'https://i.imgur.com/1Bf4Q1l.jpeg', 'slug' => 'sure555-spelling-bees'],
    ['title' => 'Sure555 History Quiz', 'description' => 'Test your knowledge of historical events and figures!', 'image' => 'https://i.imgur.com/SdbnBY0.jpeg', 'slug' => 'sure555-history-quiz'],
    ['title' => 'Sure555 Science Quiz', 'description' => 'Explore the wonders of science and prove your expertise!', 'image' => 'https://i.imgur.com/z2SVo4m.jpeg', 'slug' => 'sure555-science-quiz']
];
@endphp


               <div class="container py-5">
    <div class="row g-4">
        @foreach($games as $index => $game)
        <div class="col-lg-4 col-md-6">
            <div class="card game-card shadow-sm" style="width: 100%; height: 350px;">
                <img src="{{ $game['image'] }}" class="card-img-top" alt="{{ $game['title'] }}" style="height: 200px; object-fit: cover;">
                <div class="card-title game-card-title text-center py-2">
                    <h5>{{ $game['title'] }}</h5>
                </div>
                <div class="card-body text-center">
                    <button class="btn btn-learn-more" data-bs-toggle="modal" data-bs-target="#gameModal{{ $index }}">Learn More</button>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="gameModal{{ $index }}" tabindex="-1" aria-labelledby="gameModalLabel{{ $index }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="gameModalLabel{{ $index }}">{{ $game['title'] }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ $game['description'] }}</p>
                    </div>
                    <div class="modal-footer">
                       <div class="">
                    <!-- Each "Play Now" button has a unique link to a game page -->
                    <a href="{{ url('/games/'.$game['slug']) }}" class="btn btn-learn-more">Play Now</a>
                </div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

    </section>




@endsection
