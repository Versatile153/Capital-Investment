@extends("layouts.app")

@section("content")

    <style>
        /* Custom Styling */
        body {
            background-color: #f8f9fa;
            color: #333;
        }

        .hero-section {
            background-image: url('https://i.imgur.com/znoyel6.png'); /* Replace with relevant image */
            background-size: cover;
            background-position: center;
            position: relative;
            padding: 80px 0;
            color: #fff;
        }

        .hero-overlay {
            background-color: rgba(0, 0, 0, 0.6);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .promo-title {
            font-size: 3rem;
            font-weight: bold;
        }

        .section-title {
            font-size: 2rem;
            font-weight: bold;
            color: #0C6B81;
        }

        .cta-btn {
            background-color: #0C6B81;
            color: #fff;
            padding: 12px 24px;
            border-radius: 30px;
            transition: background-color 0.3s ease;
        }

        .cta-btn:hover {
            background-color: #095667;
            text-decoration: none;
        }
    </style>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1 class="promo-title">Welcome Bonus</h1>
        <p class="lead" style="font-size:14px;">Start your journey with double the fun! Learn how to maximize your winnings with our exclusive 100% Welcome Bonus.</p>
    </div>
</section>

<!-- Promotion Details Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center py-4" style="color:#000060;">How It Works</h2>
        <p class="mb-4" style="color:#000060;font-size:14px;">
            Sign up and make your first deposit to receive a 100% bonus, doubling your balance. Use this bonus to explore our games and maximize your chance of winning big. The bonus is credited instantly upon deposit, so you can start playing right away.
        </p>
        <ul class="list-group list-group-flush mb-4" style="color:#000060; font-size:14px;">
            <li class="list-group-item" style="color:#000060;">Deposit a minimum of 10000 to qualify.</li>
            <li class="list-group-item" style="color:#000060;">Receive a 100% bonus, up to a maximum of 20000.</li>
            <li class="list-group-item" style="color:#000060;">Bonus applies only to your first deposit.</li>
        </ul>
    </div>
</section>

<!-- Terms and Conditions Section -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="section-title text-center py-4" style="color:#000060;">Terms and Conditions</h2>
        <p style="color:#000060;">
            To ensure fair play, some terms and conditions apply to our Welcome Bonus:
        </p>
        <ul class="list-group list-group-flush" style="color:#000060; font-size:14px;">
            <li class="list-group-item" style="color:#000060;">The bonus amount must be wagered at least 10 times before withdrawal.</li>
            <li class="list-group-item" style="color:#000060;">Bonus expires 30 days after issuance.</li>
            <li class="list-group-item" style="color:#000060;">This offer cannot be combined with other promotions.</li>
            <li class="list-group-item" style="color:#000060;">General terms and conditions apply.</li>
        </ul>
    </div>
</section>

<!-- Call-to-Action Section -->
<section class="text-center py-5">
    <div class="container">
        <h2 class="section-title py-4" style="color:#000060;">Ready to Claim Your Bonus?</h2>
        <p style="color:#000060; font-size:14px;" >Sign up today and start your journey with double the excitement. Don’t miss out on this fantastic opportunity to enhance your experience.</p>
        <a href="/register" style="color:white; background:#ff4136;font-weight:600;text-decoration:none;" class="cta-btn">Sign Up Now</a>
    </div>
</section>




@endsection
