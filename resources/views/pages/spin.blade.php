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
                    <h2 class="fw-bold text mb-3" style="color:#000060;">Welcome to Level One Spin!</h2>
                    <p class="lead " style="font-size:14px;color:#000060;">You can play using your available deposits or wallet balance.</p>
                    <p class=""  style="font-size:14px;color:#000060;">Make your choice wisely and enjoy the game!</p>
                    <a href="#spin" class="btn  zoom-button"  style="background:#ff4138;color:#fff;" >Start Playing</a>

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
                    <p class="display-6 fw-bold text-success">₦{{ number_format($approvedDeposits , 2) }}</p>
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
        <h1 class="display-4 text fw-bold"  style="font-size:20px;color:#000060;">Spin and Win</h1>
        <p class="lead" style="font-size:14px;color:#000060;">Try your luck and win amazing prizes! Play for just <strong>₦500</strong> per spin.</p>
    </div>
@if(session('spin_details'))
    <div class="d-flex justify-content-center align-items-center vh-80 bg-light">
        <div id="spinDetailsCard" class="shadow-lg p-4 bg-white rounded position-relative animate__animated animate__fadeInUp col-12 col-sm-8 col-md-6 col-lg-4" style="font-size:14px;">
            <button class="btn-close position-absolute top-0 end-0 m-2" onclick="closeSpinDetails()" aria-label="Close" style="font-size: 1.5rem;"></button>
            <h4 class="text-center text-primary mb-4 fs-4">Spin Results</h4>
            <p class="fw-bold mb-2">Stake Amount: 
                <span class="text-success">N{{ number_format(session('spin_details.stake_amount'), 2) }}</span>
            </p>
            <p class="fw-bold mb-2">Winning Amount: 
                <span class="text-success">N{{ number_format(session('spin_details.winning_amount'), 2) }}</span>
            </p>
            <p class="fw-bold mb-2">Spin Outcome: 
                <span class="text-info">{{ session('spin_details.spin_outcome') }}</span>
            </p>
        </div>
    </div>
@endif





    <!-- Spin Button -->
    <div class="text-center">
    <form id="spinForm" action="{{ route('spin.play') }}" method="POST">
        @csrf
        <div class="spin-wheel-container">
            <div id="spinWheel" class="spin-wheel">
                <div class="spin-segment" data-probability="25%">₦1000</div>
                <div class="spin-segment" data-probability="25%">₦2000</div>
                <div class="spin-segment" data-probability="25%">₦5000</div>
                <div class="spin-segment" data-probability="25%">Better Luck Next Time</div>
            </div>
            <button type="submit" class="btn    text-white text-zoom-effect  rounded-pill shadow mt-4"  style="background:#ff4138;color:#fff;"  id="spinButton">
                <i class="bi bi-arrow-clockwise me-2"  style="font-size:20px;color:#ffff;"></i> Spin Now (₦500)
            </button>
        </div>
    </form>
    <div id="spinResult" class="mt-3"></div>
</div>

</div>

<!-- Footer -->
<div class="text-center mt-5">
    <p class="text" style="font-size:16px;color:#000060;">&copy; {{ date('Y') }} Spin and Win. All rights reserved.</p>
</div>

<!-- JavaScript to auto-hide session messages -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const alertMessages = document.querySelectorAll('.alert');
        if (alertMessages) {
            setTimeout(() => {
                alertMessages.forEach(alert => {
                    alert.classList.add('fade-out');
                });
                setTimeout(() => alert.remove(), 1000); // Remove after fade-out transition
            }, 5000); // 5 seconds
        }
    });
    
   function closeSpinDetails() {
    const card = document.getElementById('spinDetailsCard');
    
    // Add fade-out animation
    card.classList.add('animate__fadeOutUp');
    
    // After the animation, remove the card and make an AJAX request to destroy the session data
    setTimeout(() => {
        card.remove();

        // Make an AJAX request to clear session
        fetch('{{ route('spin.clearSession') }}', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
        })
        .then(response => response.json())
        .then(data => {
            console.log('Session cleared', data); // Optional: Log or handle response if needed
        })
        .catch(error => console.error('Error:', error));
    }, 500); // Wait for the fade-out animation before removing the card
}

document.getElementById('spinForm').addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent form submission (we will handle it with JS)
    
    const spinWheel = document.getElementById('spinWheel');
    const spinButton = document.getElementById('spinButton');
    const spinResult = document.getElementById('spinResult');
    
    // Disable the button during the spin
    spinButton.disabled = true;

    // Start spinning animation (simulate a real spin)
    const randomDegree = Math.floor(Math.random() * 360) + 3600; // Random degree to spin multiple times
    spinWheel.style.transition = "transform 4s ease-out"; // Ensure smooth transition during the spin
    spinWheel.style.transform = `rotate(${randomDegree}deg)`; // Rotate wheel

    // After the animation ends, show the result and submit the form
    setTimeout(() => {
        // Determine the result based on the rotation angle
        const finalAngle = randomDegree % 360; // Get the final angle after spinning
        let resultMessage = '';

        if (finalAngle >= 0 && finalAngle < 90) {
            resultMessage = 'You won ₦1000!';
        } else if (finalAngle >= 90 && finalAngle < 180) {
            resultMessage = 'You won ₦2000!';
        } else if (finalAngle >= 180 && finalAngle < 270) {
            resultMessage = 'You won ₦5000!';
        } else {
            resultMessage = 'Better Luck Next Time!';
        }

        // Display the result
        // spinResult.innerHTML = `<div class="alert alert-info">${resultMessage}</div>`;
        
        // Optionally, you can store the result in the session or perform some backend logic here

        // Enable the button again
        spinButton.disabled = false;

        // Submit the form after 4 seconds (after spin animation)
        document.getElementById('spinForm').submit();
    }, 4000); // Wait for 4 seconds before showing the result and submitting the form
});

</script>

<!-- Add custom CSS for fade-out effect -->
<style>
    .fade-out {
        opacity: 0;
        transition: opacity 1s ease-out;
    }
</style>
@endsection
