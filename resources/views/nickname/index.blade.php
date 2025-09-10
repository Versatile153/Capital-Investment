@extends('layouts.app1')

@section('content')
<div class="container">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    @if(session('error'))
            <script>
                Toastify({
                    text: "{{ session('error') }}",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc3a0)",  // You can customize the color
                    className: "info",
                    position: "top-center",  // Position of the toast
                    duration: 5000  // Duration in milliseconds
                }).showToast();
            </script>
        @elseif(session('success'))
            <script>
                Toastify({
                    text: "{{ session('success') }}",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",  // Customize for success
                    className: "info",
                    position: "top-center",
                    duration: 5000
                }).showToast();
            </script>
        @endif

   <!-- Animated title -->
   <div class="animate__animated animate__bounceInDown my-5 pt-4">
       <h1 class="text-center text-uppercase text-white display-3">Sure555 Football Nicknames Quiz</h1>
   </div>

   <!-- Introduction -->
   <div class="text-center my-4">
       <p class="lead text-white" style="font-size: 14px;">Stake <strong>N200</strong> to play and win <strong>N200</strong> per correct answer!</p>
       <p class="text-white" style="font-size: 14px;">Only the best will rise to the top and claim the rewards!</p>
   </div>

   <!-- Game Info Section -->
   <div class="row justify-content-center my-3">
       <div class="col-md-6 text-center">
           <h3 class="text-warning">Are You Ready?</h3>
           <p class="text-light" style="font-size: 14px;">This is your chance to showcase your knowledge. Answer 3 exciting sports questions and claim your rewards!</p>
       </div>
   </div>

   <!-- Start Game Button -->
  <div class="text-center">
        <a href="{{ route('nicknames_of_fame.start') }}" class="btn  btn-lg btn-block" style="background:#ff4136;color:#fff;">Start Quiz</a>
    </div>
   <!-- Footer Section -->
   <div class="text-center mt-5">
       <p class="text-light">Only users with sufficient funds in their account can participate.</p>
   </div>
</div>

<!-- Background and Animations -->
<style>
    body {
        background: linear-gradient(45deg, #000, #4e73df);
        background-size: 200% 200%;
        animation: gradientAnimation 3s ease infinite;
    }

    h1, h3 {
        font-family: 'Roboto', sans-serif;
        text-shadow: 3px 3px 8px rgba(0, 0, 0, 0.6);
    }

    .lead {
        font-size: 1.4rem;
        font-weight: 500;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        font-size: 1.2rem;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-lg {
        font-size: 1.5rem;
    }

    .container {
        max-width: 900px;
    }

    @keyframes gradientAnimation {
        0% {
            background-position: 0% 50%;
        }
        50% {
            background-position: 100% 50%;
        }
        100% {
            background-position: 0% 50%;
        }
    }
</style>

<!-- FontAwesome Icons (for Play button) -->
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
@endsection
