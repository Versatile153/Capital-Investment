@extends('layouts.app1')

@section('content')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<section class="my-5">
    <div class="container">
        <div class="row justify-content-center">
            <!-- Welcome Section -->
            <div class="col-md-8 mb-4 text-center">
                <div class="p-4 shadow-lg rounded-4 bg-light">
                    <h2 class="fw-bold text mb-3" style="color:#004080;">Welcome to Level Three Spin!</h2>
                    <p class="lead" style="font-size:14px;color:#004080;">Play with higher stakes and enjoy bigger rewards!</p>
                    <p class="" style="font-size:14px;color:#004080;">Choose wisely and win amazing prizes. Let’s get spinning!</p>
                    <a href="#spin" class="btn zoom-button" style="background:#008000;color:#fff;">Start Level Three</a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <!-- Wallet Balance -->
            <div class="col-md-4 mb-4 d-flex">
                <div class="p-4 shadow-lg rounded-4 bg-light text-center w-100 h-100 d-flex flex-column justify-content-between">
                    <h3 class="fw-bold text-primary mb-3">Wallet Balance</h3>
                    <p class="display-6 fw-bold text-success">₦{{ number_format($totalWinnings, 2) }}</p>
                </div>
            </div>

            <!-- Approved Deposits -->
            <div class="col-md-4 mb-4 d-flex">
                <div class="p-4 shadow-lg rounded-4 bg-light text-center w-100 h-100 d-flex flex-column justify-content-between">
                    <h3 class="fw-bold text-success mb-3">Approved Deposit</h3>
                    <p class="display-6 fw-bold text-success">₦{{ number_format($approvedDeposits, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if (session('error'))
<script>
    Toastify({
        text: "{{ session('error') }}",
        backgroundColor: "linear-gradient(to right, #FF5F6D, #FFC371)",
        close: true,
        position: "top-center",
        duration: 3000
    }).showToast();
</script>
@endif

@if (session('info'))
<script>
    Toastify({
        text: "{{ session('info') }}",
        backgroundColor: "linear-gradient(to right, #1E90FF, #00BFFF)",
        close: true,
        position: "top-center",
        duration: 3000
    }).showToast();
</script>
@endif

@if (session('success'))
<script>
    Toastify({
        text: "{{ session('success') }}",
        backgroundColor: "linear-gradient(to right, #4CAF50, #8BC34A)",
        close: true,
        position: "top-center",
        duration: 3000
    }).showToast();
</script>
@endif

<div class="container py-2 my-4" id="spin">
    <!-- Header Section -->
    <div class="text-center mb-3">
        <h1 class="display-4 fw-bold" style="font-size:20px;color:#004080;">Level Two Spin</h1>
        <p class="lead" style="font-size:14px;color:#004080;">Win bigger prizes with just <strong>₦1,000</strong> per spin!</p>
    </div>

    <!-- Spin Button -->
    <div class="text-center">
        <form id="spinForm" action="{{ route('game.stake') }}" method="POST">
            @csrf
            <div class="spin-wheel-container">
                <div id="spinWheel" class="spin-wheel">
                    <div class="spin-segment" data-probability="20%">₦2,000</div>
                    <div class="spin-segment" data-probability="20%">₦5,000</div>
                    <div class="spin-segment" data-probability="20%">₦10,000</div>
                    <div class="spin-segment" data-probability="40%">Better Luck Next Time</div>
                </div>
                <button type="submit" class="btn text-white text-zoom-effect rounded-pill shadow mt-4" style="background:#008000;color:#fff;" id="spinButton">
                    <i class="bi bi-arrow-clockwise me-2" style="font-size:20px;color:#ffff;"></i> Spin Now (₦2,000)
                </button>
            </div>
        </form>
      
    </div>
</div>

<!-- Footer -->
<div class="text-center mt-5">
    <p class="text" style="font-size:16px;color:#004080;">&copy; {{ date('Y') }} Spin and Win. All rights reserved.</p>
</div>
<script>
document.getElementById('spinForm').addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent the default immediate submission

    const spinWheel = document.getElementById('spinWheel');
    const spinButton = document.getElementById('spinButton');

    // Disable the spin button to prevent multiple clicks during the animation
    spinButton.disabled = true;

    // Generate a random degree for the wheel to spin
    const randomDegree = Math.floor(Math.random() * 360) + 3600;
    spinWheel.style.transition = "transform 4s ease-out";
    spinWheel.style.transform = `rotate(${randomDegree}deg)`;

    // Wait for the spinning animation to finish before submitting
    setTimeout(() => {
        const finalAngle = randomDegree % 360;
        let resultMessage = '';

       


        // Re-enable the spin button (optional, depends on your use case)
        spinButton.disabled = false;

        // Submit the form
        e.target.submit();
    }, 4000); // Match the spinning duration (4 seconds)
});
</script>

@endsection
