@extends("layouts.app")

@section("content")
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
       
        .btn-warning {
            font-weight: 600;
            font-size: 1rem;
        }
       
        .game-banner {
            background: url('https://i.imgur.com/yourbannerimage.png') no-repeat center center;
            background-size: cover;
            padding: 100px 0;
            color: #000060;
            text-align: center;
        }
        /* Game Banner Section */
.game-banner {
    color: #000060;
    padding: 100px 0;
    position: relative;
    text-align: center;
}

.highlight-text {
    color: #ffc107;
    font-weight: bold;
}

/* Animation Styles */
.animated-title {
    animation: fadeInDown 1s ease-in-out;
}

.animated-text {
    animation: fadeInUp 1.5s ease-in-out;
}

.animated-btn {
    animation: fadeIn 2s ease-in-out;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.animated-btn:hover {
    background-color: #e0a800;
    transform: scale(1.05);
}

/* Keyframe Animations */
@keyframes fadeInDown {
    0% { opacity: 0; transform: translateY(-20px); }
    100% { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn {
    0% { opacity: 0; }
    100% { opacity: 1; }
}

        
    </style>

  <style>
       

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

<!-- Game Banner Section -->
<section class="game-banner d-flex justify-content-center align-items-center" style="height: 40vh;">
    <div class="container text-center">
        <h1 class="display-4 animated-title fw-bold" style="color:#000060;">Play Big, Win Bigger!</h1>
        <p class="lead animated-text my-3" style="font-size: 14px; color:#000060; max-width: 500px; margin: 0 auto;">
            Join the excitement and play your favorite games at SURE555. Play, win, and cash out!
        </p>
        <a href="/mygames" class="btn text-zoom-effect btn-lg mt-3" style="font-weight:600;">Try it out now</a>
    </div>
</section>



    <section id="game-center" class="">
        <div class="container">
           
            <div class="row g-4">
                
                 
 @php
$games = [
    ['title' => 'Sure555 Trivia Games', 'description' => 'Test your knowledge and win big with exciting trivia challenges!', 'image' => 'https://i.imgur.com/YFSsNdS.jpeg', 'slug' => 'sure555-trivia-games'],
    ['title' => 'Sure555 Spin Wheel', 'description' => 'Spin the wheel and watch your luck turn into prizes!', 'image' => 'https://i.imgur.com/jd9sIfX.png', 'slug' => 'sure555-spin-wheel'],
    ['title' => 'Sure555 Interactive Stories', 'description' => 'Dive into interactive adventures where your choices matter!', 'image' => 'https://i.imgur.com/K1Yw2OP.jpeg', 'slug' => 'sure555-interactive-stories'],
    ['title' => 'Sure555 Word Search Puzzle', 'description' => 'Find the hidden words in this brain-teasing puzzle game!', 'image' => 'https://i.imgur.com/zbE5ACl.jpeg', 'slug' => 'sure555-word-search-puzzle'],
    ['title' => 'Sure555 Typing Speed Challenge', 'description' => 'Show off your typing skills and climb the leaderboard!', 'image' => 'https://i.imgur.com/jhhPNNo.jpeg', 'slug' => 'sure555-typing-speed-challenge'],
    ['title' => 'Sure555 Treasure Hunt', 'description' => 'Embark on a treasure hunt and uncover hidden riches!', 'image' => 'https://i.imgur.com/ym2Rw8K.jpeg', 'slug' => 'sure555-treasure-hunt'],
     ['title' => 'Sure555 Dice Games', 'description' => 'Roll the dice and see if you’ve got the magic touch!', 'image' => 'https://i.imgur.com/CSiB0b7.jpeg', 'slug' => 'sure555-dice-games'],
    ['title' => 'Sure555 Math Challenge', 'description' => 'Sharpen your math skills with fun and competitive challenges!', 'image' => 'https://i.imgur.com/wHFYWeu.jpeg', 'slug' => 'sure555-math-challenge'],
    ['title' => 'Sure555 Color Matching Game', 'description' => 'Match colors quickly and accurately to score big!', 'image' => 'https://i.imgur.com/L1wvCZc.jpeg', 'slug' => 'sure555-color-matching-game'],
    ['title' => 'Sure555 Football Quiz', 'description' => 'Do you think you know much about football? Oya let us go!', 'image' => 'https://i.imgur.com/3qhos8c.jpeg', 'slug' => 'sure555-footbal-quiz'],
    ['title' => 'Sure555 Spelling Bees', 'description' => 'Master spelling challenges and become the champion!', 'image' => 'https://i.imgur.com/1Bf4Q1l.jpeg', 'slug' => 'sure555-spelling-bees'],
    ['title' => 'Sure555 History Quiz', 'description' => 'Test your knowledge of historical events and figures!', 'image' => 'https://i.imgur.com/SdbnBY0.jpeg', 'slug' => 'sure555-history-quiz'],
    ['title' => 'Sure555 Science Quiz', 'description' => 'Explore the wonders of science and prove your expertise!', 'image' => 'https://i.imgur.com/z2SVo4m.jpeg', 'slug' => 'sure555-science-quiz'],
    ['title' => 'Sure555 Bible Quiz', 'description' => 'Do you think you know the Bible or Qur\'an? Oya let us go!', 'image' => 'https://i.imgur.com/Ekjgqzs.jpeg', 'slug' => 'sure555-bible-quiz'],
    // New Games
    ['title' => 'Sure555 Football Jersey Number Quiz', 'description' => 'Test your knowledge of football jersey numbers!', 'image' => 'https://miro.medium.com/v2/resize:fit:863/1*wvJhn7BpUqrIEvcIMBlFpQ.png', 'slug' => 'sure555-football-jersey-number-quiz'],
    ['title' => 'Sure555 Hall of Fame', 'description' => 'Enter the Hall of Fame and compete to be the best!', 'image' => 'https://i.imgur.com/hbsAoed.jpeg', 'slug' => 'sure555-hall-of-fame'],
    ['title' => 'Sure555 Football Nicknames', 'description' => 'Guess the football player by their nickname!', 'image' => 'https://i.imgur.com/Owd2PE2.png', 'slug' => 'sure555-football-nicknames'],
    ['title' => 'Sure555 Game Rules Quiz', 'description' => 'Test your knowledge of game rules across various sports!', 'image' => 'https://i.imgur.com/Ie2ejHD.png', 'slug' => 'sure555-game-rules-quiz'],
    // Added quizzes
    ['title' => 'Sure555 English Language Quiz', 'description' => 'Test your knowledge of English language rules and grammar!', 'image' => 'https://i.imgur.com/VzkuD4x.jpeg', 'slug' => 'sure555-english-language-quiz'],
    ['title' => 'Sure555 Government Quiz', 'description' => 'Test your understanding of government structures and policies!', 'image' => 'https://i.imgur.com/udXrCaT.jpeg', 'slug' => 'sure555-government-quiz'],
    ['title' => 'Sure555 Literature Language Quiz', 'description' => 'Test your knowledge of literature and literary devices!', 'image' => 'https://i.imgur.com/QSquPk3.jpeg', 'slug' => 'sure555-literature-language-quiz'],
    ['title' => 'Sure555 WAEC Quiz', 'description' => 'Prepare for the WAEC exams with this quiz!', 'image' => 'https://i.imgur.com/RoPXiXA.jpeg', 'slug' => 'sure555-waec-quiz'],
    ['title' => 'Sure555 French Quiz', 'description' => 'Prepare for French exams with this quiz to sharpen your knowledge!', 'image' => 'https://i.imgur.com/0NGcSw2.png', 'slug' => 'sure555-neco-quiz'],
    ['title' => 'Sure555 Proverb Challenge Quiz', 'description' => 'Test your knowledge of proverbs and their meanings!', 'image' => 'https://i.imgur.com/sSmxJGy.jpeg', 'slug' => 'sure555-proverb-challenge-quiz'],
    ['title' => 'Sure555 Biology Quiz', 'description' => 'Dive into the world of biology with this fun quiz!', 'image' => 'https://i.imgur.com/eop0FpL.jpeg', 'slug' => 'sure555-biology-quiz'],
    ['title' => 'Sure555 Nigeria Culture Quiz', 'description' => 'Learn about Nigerian culture and traditions through this quiz!', 'image' => 'https://i.imgur.com/OYFPO3i.jpeg', 'slug' => 'sure555-nigeria-culture-quiz']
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
    
    
<!-- Featured Games Section -->
<section class="games py-4">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color:#000060;">Weekend Select</h2>
        <div id="gamesCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-12">
                            <div class="card game-card bg-dark text-light shadow-sm">
                                <div class="position-relative">
                                    <img src="https://i.imgur.com/h5xbhts.jpeg" class="card-img-top game-img" alt="Game 1">
                                    <div class="card-overlay">
                                        <h5 class="card-title text-white text-center">Spin Game</h5>
                                        <a href="/surespin" style="color:white; background:#ff4136;font-weight:600;" class="btn  d-block mx-auto mt-2">Play Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <div class="card game-card bg-dark text-light shadow-sm">
                                <div class="position-relative">
                                    <img src="https://i.imgur.com/yO2w1wv.jpeg" class="card-img-top game-img" alt="Game 2">
                                    <div class="card-overlay">
                                        <h5 class="card-title text-white text-center">Spin Game</h5>
                                        <a href="/games/spinlevel2" style="color:white; background:#ff4136;font-weight:600;" class="btn  d-block mx-auto mt-2">Try It Out</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <div class="card game-card bg-dark text-light shadow-sm">
                                <div class="position-relative">
                                    <img src="https://i.imgur.com/hSyXzrt.jpeg" class="card-img-top game-img" alt="Game 3">
                                    <div class="card-overlay">
                                        <h5 class="card-title text-white text-center">Spin Game</h5>
                                        <a href="/sure/stake" class="btn  d-block mx-auto mt-2" style="color:white; background:#ff4136;font-weight:600;">Try It Out</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row g-4">
                        <div class="col-lg-4 col-md-12">
                            <div class="card game-card bg-dark text-light shadow-sm">
                                <div class="position-relative">
                                    <img src="https://i.imgur.com/cLibAfN.png" class="card-img-top game-img" alt="Game 4">
                                    <div class="card-overlay">
                                        <h5 class="card-title text-white text-center">Trivia Game</h5>
                                        <a href="/games/sure555-trivia-games" class="btn  d-block mx-auto mt-2"  style="color:white; background:#ff4136;font-weight:600;">Try It Out</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Add more game cards here in groups of three -->
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#gamesCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#gamesCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>



<div class="text-center my-4">
       
        <a href="/sure555/game" class="btn text-zoom-effect btn-lg mt-3" style="font-weight:600;">Explor More Games</a>
    </div>
    
    

<!-- Styling for Overlay -->
<style>
    .card {
        position: relative;
        overflow: hidden;
    }

    .card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .card:hover .card-overlay {
        opacity: 1;
    }
</style>



<!-- Redesigned Promotions Section with Animations -->
<section id="promotions" class="py-5 bg text-white" style="background:#05294A;">
    <div class="container text-center">
        <h2 class="mb-4">Promotions</h2>
        <p class="lead mb-5">Boost your winnings with our exclusive promotions!</p>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4" style="background:#fff;color:#000060;font-size:14px;">
                <div class="card  text-dark shadow-sm promotion-card" style="background:#fff;color:#000060;font-size:14px;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Welcome Bonus</h5>
                        <p class="card-text">Get a 100% bonus on your first deposit.</p>
                        <a href="/bonus" class="text-decoration-none pulse-link">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card  text-dark shadow-sm promotion-card" style="background:#fff;color:#000060;font-size:14px;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Weekly Jackpot</h5>
                        <p class="card-text">Win up to N10,000 every week!</p>
                        <a href="/weeklybonus" class="text-decoration-none pulse-link">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card  text-dark shadow-sm promotion-card"style="background:#fff;color:#000060;font-size:14px;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Referral Rewards</h5>
                        <p class="card-text">Invite friends and earn cash prizes!</p>
                        <a href="/refbonus" class="text-decoration-none pulse-link">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS for Animations -->
<style>
    /* Fade-in and zoom effect */
    .promotion-card {
        transform: scale(0.9);
        opacity: 0;
        transition: transform 0.5s ease, opacity 0.5s ease;
        animation: fadeInZoom 0.8s forwards ease;
    }

    /* Add a slight delay for a staggered effect */
    .promotion-card:nth-child(1) {
        animation-delay: 0.2s;
    }
    .promotion-card:nth-child(2) {
        animation-delay: 0.4s;
    }
    .promotion-card:nth-child(3) {
        animation-delay: 0.6s;
    }

    /* Animation keyframes */
    @keyframes fadeInZoom {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* Hover effect to scale up */
    .promotion-card:hover {
        transform: scale(1.05);
        transition: transform 0.3s ease;
    }

    /* Pulsing animation for the "Learn More" links */
    .pulse-link {
        position: relative;
        display: inline-block;
        font-weight: bold;
        color: #d9534f;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
            color: #d9534f;
        }
        50% {
            transform: scale(1.1);
            color: #c9302c;
        }
    }
</style>
<style>
    .testimonial-card {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s ease;
}

.testimonial-card.show {
    opacity: 1;
    transform: translateY(0);
}

</style>
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="mb-4" style="color:#000060;">What Our Winners Say</h2>
        <div class="row g-4" id="testimonials-container">
            <!-- Testimonial 1 -->
            <div class="col-md-4 testimonial-card d-none">
                <div class="p-4 shadow-sm">
                    <blockquote class="blockquote">
                        <p class="mb-4" style="color:#000060;">"Winning N10,000 felt surreal! SURE555 has changed my life."</p>
                        <footer class="blockquote-footer">Sarah Odera, <cite>N10,000 Winner</cite></footer>
                    </blockquote>
                </div>
            </div>
            <!-- Testimonial 2 -->
<div class="col-md-4 testimonial-card d-none" style="font-size:14px;color:#000060;">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"I never imagined I’d win, but SURE555 made it a reality!"</p>
            <footer class="blockquote-footer">James Ebuka, <cite>N4,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 3 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"It’s amazing how easy it is to participate and win big!"</p>
            <footer class="blockquote-footer">Ngozi okeke, <cite>N6,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 4 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"SURE555 offers the best promotions! I can’t wait to win again."</p>
            <footer class="blockquote-footer">Michael onyeka, <cite>N7,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 5 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"What a fun and rewarding experience! SURE555 is amazing!"</p>
            <footer class="blockquote-footer">Olivia akachi, <cite>N3,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 6 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"The excitement of winning kept me coming back for more. Highly recommended!"</p>
            <footer class="blockquote-footer">Liam onyedika, <cite>N8,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 7 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"I can’t believe how easy it was to win. SURE555 made it so simple!"</p>
            <footer class="blockquote-footer">Chidozie Samson, <cite>N5,500 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 8 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"SURE555 is my go-to for fun and rewarding experiences! Don't miss out!"</p>
            <footer class="blockquote-footer">Daniel Harris, <cite>N4,500 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 9 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"The platform is so user-friendly, and the rewards are fantastic!"</p>
            <footer class="blockquote-footer">Sophia Nkem, <cite>N6,500 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 10 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"I've won multiple times, and the excitement never fades. SURE555 is the best!"</p>
            <footer class="blockquote-footer">David Juliet, <cite>N5,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 11 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"Winning was a dream come true. SURE555 really knows how to reward!"</p>
            <footer class="blockquote-footer">Natalie Osorchi, <cite>N7,500 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 12 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"Such a fun way to win cash prizes! SURE555 is amazing!"</p>
            <footer class="blockquote-footer">Jacob Adams, <cite>N3,200 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 13 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"SURE555 has changed my life with incredible winnings and rewards!"</p>
            <footer class="blockquote-footer">Mia uwakwe, <cite>N4,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 14 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"Joining SURE555 was the best decision I've made! The rewards are unbeatable."</p>
            <footer class="blockquote-footer">Oliver blessing, <cite>N9,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 15 -->
<div class="col-md-4 testimonial-card d-none">
    <div class="p-4 shadow-sm">
        <blockquote class="blockquote">
            <p class="mb-4" style="color:#000060;">"I’ve recommended SURE555 to all my friends. It’s the best platform out there!"</p>
            <footer class="blockquote-footer">Ada Harris, <cite>N5,000 Winner</cite></footer>
        </blockquote>
    </div>
</div>

<!-- Testimonial 16 to 40 can follow the same pattern -->

            <!-- Testimonial 2 -->
            <div class="col-md-4 testimonial-card d-none">
                <div class="p-4 shadow-sm">
                    <blockquote class="blockquote">
                        <p class="mb-4" style="color:#000060;">"Such an easy-to-use platform with incredible rewards!"</p>
                        <footer class="blockquote-footer">James kalu, <cite>N4,000 Winner</cite></footer>
                    </blockquote>
                </div>
            </div>
            <!-- Testimonial 3 -->
            <div class="col-md-4 testimonial-card d-none">
                <div class="p-4 shadow-sm">
                    <blockquote class="blockquote">
                        <p class="mb-4" style="color:#000060;">"SURE555 makes every weekend exciting and rewarding."</p>
                        <footer class="blockquote-footer">Daniel C, <cite>N6,000 Winner</cite></footer>
                    </blockquote>
                </div>
            </div>
            <!-- Testimonial 4 -->
            <div class="col-md-4 testimonial-card d-none">
                <div class="p-4 shadow-sm">
                    <blockquote class="blockquote">
                        <p class="mb-4" style="color:#000060;">"The promotions are the best, and it's so simple to join."</p>
                        <footer class="blockquote-footer">Michael Kingsley, <cite>N7,000 Winner</cite></footer>
                    </blockquote>
                </div>
            </div>
            <!-- Testimonial 5 -->
            <div class="col-md-4 testimonial-card d-none">
                <div class="p-4 shadow-sm">
                    <blockquote class="blockquote">
                        <p class="mb-4" style="color:#000060;">"Never thought I'd win, but SURE555 made it happen!"</p>
                        <footer class="blockquote-footer">Olivia Davis, <cite>N3,000 Winner</cite></footer>
                    </blockquote>
                </div>
            </div>
            <!-- Testimonial 6 -->
            <div class="col-md-4 testimonial-card d-none">
                <div class="p-4 shadow-sm">
                    <blockquote class="blockquote">
                        <p class="mb-4" style="color:#000060;">"The thrill of winning is incredible. Highly recommend!"</p>
                        <footer class="blockquote-footer">Liam Johnson, <cite>N8,000 Winner</cite></footer>
                    </blockquote>
                </div>
            </div>
            <!-- Repeat the block for Testimonial 7 to 40 -->
            <!-- Example -->
            <div class="col-md-4 testimonial-card d-none">
                <div class="p-4 shadow-sm">
                    <blockquote class="blockquote">
                        <p class="mb-4" style="color:#000060;">"I can't believe how easy it was to win. Best experience ever!"</p>
                        <footer class="blockquote-footer">Charlotte Taylor, <cite>N5,500 Winner</cite></footer>
                    </blockquote>
                </div>
            </div>
            <!-- Add 33 more testimonials here with unique content and names -->
        </div>
        <button class="btn text-zoom-effect btn-lg my-4" style="font-weight:600;" id="load-more-btn">Load More</button>
    </div>
</section>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const testimonials = document.querySelectorAll(".testimonial-card");
    const loadMoreBtn = document.getElementById("load-more-btn");
    let testimonialsPerPage = 6; // Number of testimonials to show per click
    let currentVisible = 0;

    // Function to show the next set of testimonials
    function showTestimonials() {
        for (
            let i = currentVisible;
            i < currentVisible + testimonialsPerPage && i < testimonials.length;
            i++
        ) {
            testimonials[i].classList.remove("d-none");
            setTimeout(() => testimonials[i].classList.add("show"), 100);
        }

        currentVisible += testimonialsPerPage;

        // Hide button if all testimonials are displayed
        if (currentVisible >= testimonials.length) {
            loadMoreBtn.style.display = "none";
        }
    }

    // Initial load
    showTestimonials();

    // Attach event to button
    loadMoreBtn.addEventListener("click", showTestimonials);
});

</script>

<!-- CSS for Styling and Animations -->
<style>
    /* Container styles */
    .testimonial-card {
        background-color: #ffffff;
        border-radius: 8px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        transform: translateY(30px);
        opacity: 0;
        animation: fadeInUp 0.6s forwards ease;
    }

    /* Staggered animation delays for cards */
    .testimonial-card:nth-child(1) { animation-delay: 0.2s; }
    .testimonial-card:nth-child(2) { animation-delay: 0.4s; }
    .testimonial-card:nth-child(3) { animation-delay: 0.6s; }

    /* Hover effect to enhance testimonial focus */
    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    /* Blockquote styles for consistency */
    blockquote {
        font-style: italic;
        color: #555;
    }
    
    .blockquote-footer {
        font-size: 0.9rem;
        color: #888;
    }

    /* Fade-in and slide-up animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>



@endsection
