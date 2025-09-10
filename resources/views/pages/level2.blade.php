@extends('layouts.app1')
@section('content')

<!-- Include Toastify CSS and JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<style>
    /* Spin Wheel Container */
    .spin-wheel-container {
        position: relative;
        width: 300px;
        height: 300px;
        margin: 0 auto;
        border-radius: 50%;
        border: 5px solid #1e3a8a;
        background-color: #f4f4f4;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Spin Wheel */
    .spin-wheel {
        position: relative;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background-color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        transform-origin: center;
    }

    /* Spin Segments */
    .spin-segment {
        width: 50%;
        height: 50%;
        position: absolute;
        top: 0;
        left: 0;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        transform-origin: 100% 100%;
        background-color: #ffcc00;
        color: white;
        font-size: 16px;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    /* Pointer */
    .pointer {
        width: 30px;
        height: 30px;
        background: #FFC300;
        clip-path: polygon(50% 0%, 100% 100%, 0% 100%);
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2;
        box-shadow: 0 0 10px #FFC300, 0 0 20px #FF5733;
    }

    /* Spin Button */
    #spinButton {
        margin-top: 20px;
        padding: 10px 20px;
        border: none;
        border-radius: 50px;
        background: linear-gradient(to right, #8E44AD, #F39C12);
        color: white;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    #spinButton:hover {
        background: linear-gradient(to right, #F39C12, #8E44AD);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
    }

    /* Spin Animation */
    @keyframes spin-wheel-animation {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(3600deg); } /* 10 full rotations */
    }

    /* Spinner Active */
    .spin-wheel.spinning {
        animation: spin-wheel-animation 5s ease-out forwards;
    }
</style>

<!-- Flash Messages -->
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

<!-- Main Content -->
<section class="my-5">
    

<div class="container">
        <div class="row justify-content-center">
            <!-- Welcome Section -->
            <div class="col-md-8 mb-4 text-center">
                <div class="p-4 shadow-lg rounded-4 bg-light">
                    <h2 class="fw-bold text mb-3" style="color:#004080;">Welcome to Level Two Spin!</h2>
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
        <!-- Centered Content -->
        <div class="d-flex flex-column align-items-center justify-content-center">
            <!-- Spin Wheel -->
            <div class="spin-wheel-container">
                <div class="pointer"></div>
                <div id="spinWheel" class="spin-wheel"></div>
            </div>

            <!-- Spin Form -->
            <form id="spinForm" action="{{ route('game.stake2') }}" method="POST" class="mt-4 text-center">
                @csrf
                <input type="hidden" name="winning_amount" id="winningAmount" value="">
                <button type="button" id="spinButton">Spin Now (₦1000)</button>
            </form>

            <!-- Spin Result -->
            <div id="spinResult" class="mt-3 text-success"></div>
        </div>
    </div>
</section>



<script>
    // Function to generate price levels
    function generatePriceLevels() {
        return [2000, 1800, 1600, 1400, 1200, 1000, 800, 600, 400, 200];
    }

    // Create the spin wheel dynamically
    function createSpinWheel() {
        const wheel = document.getElementById('spinWheel');
        const levels = generatePriceLevels();
        const numSegments = levels.length;

        wheel.innerHTML = ''; // Clear existing segments

        levels.forEach((amount, index) => {
            const segment = document.createElement('div');
            segment.classList.add('spin-segment');
            segment.style.transform = `rotate(${(360 / numSegments) * index}deg)`;
            segment.textContent = `₦${amount}`;
            wheel.appendChild(segment);
        });
    }

    // Spin Button Logic
    document.getElementById('spinButton').addEventListener('click', function(event) {
        const spinWheel = document.getElementById('spinWheel');
        const result = document.getElementById('spinResult');
        const winningAmountInput = document.getElementById('winningAmount');
        const spinForm = document.getElementById('spinForm');

        spinWheel.classList.add('spinning'); // Add spinning class

        setTimeout(() => {
            const levels = generatePriceLevels();
            const randomIndex = Math.floor(Math.random() * levels.length);
            const winningAmount = levels[randomIndex];

            result.textContent = `You won: ₦${winningAmount}`; // Display the result
            winningAmountInput.value = winningAmount; // Set the hidden input value
            spinWheel.classList.remove('spinning'); // Remove spinning class

            spinForm.submit(); // Automatically submit the form
        }, 5000); // Match the animation duration
    });

    // Initialize Spin Wheel on Page Load
    window.onload = createSpinWheel;
</script>

@endsection
