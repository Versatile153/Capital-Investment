@extends("layouts.app3")

@section("content")

    <style>
        /* Custom Styling */
        body {
            background-color: #f8f9fa;
            color: #333;
        }

        .hero-section {
            background-image: url('https://i.imgur.com/yCWFwUK.jpeg'); /* Replace with a referral-relevant image */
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
            .cta-btn {
    background: #ff4136;
    color: white;
    font-weight: 600;
    border: none;
    padding: 12px 30px;
    font-size: 16px;
    text-decoration: none;
    transition: background 0.3s ease-in-out;
    border-radius: 8px;
    width: auto;  /* Ensures button width is not too wide */
    display: inline-block;  /* Makes the button behave like an inline element */
}
    </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-section text-center my-5 py-5">
    <div class="hero-overlay"></div>
    <div class="container hero-content my-5 pt-5">
        <h1 class="promo-title">Referral Rewards</h1>
        <p class="lead" style="font-size:14px;">Invite friends and earn cash rewards every time they play!</p>
    </div>
</section>

<!-- Promotion Details Section -->
<section class="py-5 my-4">
    <div class="container">
        <h2 class="section-title text-center py-4" style="color:#000060;">How the Referral Program Works</h2>
        <p class="mb-4" style="color:#000060;font-size:14px;">
            Earn rewards by inviting friends to join. For each friend who signs up and invests, you'll receive a referral bonus directly to your account!
        </p>
        <ul class="list-group list-group-flush mb-4" style="color:#000060; font-size:14px;">
            <li class="list-group-item" style="color:#000060;">Share your unique referral link with friends.</li>
            <li class="list-group-item" style="color:#000060;">When they sign up and make their first deposit, you receive a cash reward.</li>
            <li class="list-group-item" style="color:#000060;">There’s no limit—invite as many friends as you like and boost your rewards!</li>
        </ul>
    </div>
</section>

<!-- Terms and Conditions Section -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="section-title text-center pb-4" style="color:#000060;">Terms and Conditions</h2>
        <p style="color:#000060;fontt-size:14px;">Please review the following conditions before participating in the referral program:</p>
        <ul class="list-group list-group-flush" style="color:#000060; font-size:14px;">
            <li class="list-group-item" style="color:#000060;">Only users with verified accounts are eligible for referral rewards.</li>
            <li class="list-group-item" style="color:#000060;">Your friend must make a minimum qualifying deposit for the referral to count.</li>
            <li class="list-group-item" style="color:#000060;">Referral rewards are credited within 24 hours of your friend's first deposit.</li>
            <li class="list-group-item" style="color:#000060;">General terms and conditions apply to all promotions.</li>
        </ul>
    </div>
</section>

<!-- Call-to-Action Section -->
<section class="text-center py-5">
    <div class="container">
        <h2 class="section-title text-center py-4" style="color:#000060;">Ready to Start Earning?</h2>
        <p style="color:#000060;font-size:14px;">Invite friends now and start accumulating rewards. There’s no limit—so refer, earn, and enjoy!</p>
        <a href="/link" style="color:white; text-decoration:none; background:#ff4136;font-weight:600; width:auto;" class="cta-btn">Get My Referral Link</a>
    </div>
</section>



@endsection