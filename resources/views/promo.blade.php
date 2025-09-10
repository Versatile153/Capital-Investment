@extends("layouts.app3")

@section("content")
<!-- Custom Styles -->
<style>
    @keyframes zoomAnimation {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .zoom-text {
        animation: zoomAnimation 3s infinite ease-in-out;
    }

    .promo-card:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-hover {
        transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out;
    }

    .btn-hover:hover {
        background-color: #000060;
        color: #fff;
    }

    .section-title {
        font-size: 2.5rem;
        color: #000060;
        margin-bottom: 1rem;
        font-weight: bold;
    }

    .section-description {
        font-size: 16px;
        color: #000060;
    }

    .card-title {
        color: #000060;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .card-text {
        color: #000060;
        font-size: 16px;
    }

    .card-body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
        text-align: center;
    }

    .card-body .btn {
        transition: background-color 0.3s ease, color 0.3s ease;
    }

   
</style>

<!-- Promotions Section -->
<section class="py-5 my-5 bg-light">
    <div class="container text-center my-5 pt-5">
        <h1 class="fw-bold display-5 zoom-text my-5 section-title">Exclusive Promotions</h1>
        <p class="mb-5 lead section-description">Boost your winnings with these amazing offers! Explore our exciting deals and maximize your rewards today.</p>

        <!-- Promotions Row -->
        <div class="row g-4">
            <!-- Promotion 1 - Welcome Bonus -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg h-100">
                    <div class="card-body">
                        <h5 class="card-title">Welcome Bonus</h5>
                        <p class="card-text">Get a 100% bonus on your first deposit. Start your journey with double the fun!</p>
                        <a href="/bonus" class=" mt-3" style="  color: white;
        background: #ff4136;
        font-weight: 600;
        font-size:16px;
         padding:10px 20px;
        border: none;">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Promotion 2 - Weekly Jackpot -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg h-100">
                    <div class="card-body">
                        <h5 class="card-title">Weekly Jackpot</h5>
                        <p class="card-text">Enter our weekly jackpot for a chance to win up to N100,000!</p>
                        <a href="/weeklybonus" class=" mt-3" style="  color: white;
        background: #ff4136;
        font-weight: 600;
         padding:10px 20px;
        font-size:16px;
        border: none;">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Promotion 3 - Referral Rewards -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg h-100">
                    <div class="card-body">
                        <h5 class="card-title">Referral Rewards</h5>
                        <p class="card-text">Invite your friends and earn cash rewards each time they play!</p>
                        <a href="/refbonus" class="  mt-3" style="  color: white;
        background: #ff4136;
        padding:10px 20px;
        font-weight: 600;
        font-size:16px;
        border: none;">Learn More</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Content Section -->
        
</section>


<!-- Why Join Our Promotions Section -->
<div class="my-5 container" >
    <div class="row">
        <div class="col-md-6">
            <h2 class="fw-bold section-title">Why Join Our Promo?</h2>
            <p class="section-description">
                By participating in our exclusive promotions, you can unlock exciting rewards, bonuses, and chances to win big. Whether you're a new user or a loyal player, there’s always something for everyone. Join today and start earning!
            </p>
        </div>
        <div class="col-md-6 d-flex justify-content-center align-items-center">
            <a href="/promotions" class=" text-white" style="  color: white;
        background: #ff4136;
        padding:10px 20px;
        font-weight: 600;
        font-size:16px;
        border: none;">See All Promotions</a>
        </div>
    </div>
</div>

<!-- How to Claim Section -->
<div class="my-5 container">
    <div class="row">
        <div class="col-md-6">
            <h2 class="fw-bold section-title">How to Claim Your Bonus</h2>
            <p class="section-description">
                Claiming your bonus is easy! Simply follow the instructions for each promotion, and enjoy instant rewards on your account. Don't wait, claim your bonus today and maximize your chances of winning!
            </p>
        </div>
        <div class="col-md-6 d-flex justify-content-center align-items-center">
            <a href="/promotions" class=" text-white" style="  color: white;
        background: #ff4136;
        padding:10px 20px;
        font-weight: 600;
        font-size:16px;
        border: none;">Claim Your Bonus Now</a>
        </div>
    </div>
</div>

@endsection
