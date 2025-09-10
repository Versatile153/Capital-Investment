@extends('layouts.app1')

@section('content')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mt-5">
    <!-- Header with Game Center Style -->
    <h1 class="text-center mb-5 text-light" style="font-family: 'Comic Sans MS', cursive, sans-serif; font-size: 3rem; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);">Spelling Bee Challenge Center</h1>
    
    <div class="text-center" style="max-width: 600px; margin: 0 auto;">
        <p class="mb-4 text-light" style="font-size: 14px; font-family: 'Arial', sans-serif;">
            Welcome to the Spelling Bee Game Center! <br>
            Get ready to test your spelling skills. The rules are simple:
            <ul class="list-unstyled text-light" style="font-size: 14px; line-height: 1.6;">
                <li>This level one game costs N200, make sure you have up to the amount in your wallet!</li>
                <li>Spell all the words correctly within 10 seconds!</li>
                <li>Choose one answer per word and hit "Submit Answer" to submit.</li>
                <li>Your answers will automatically be submitted when the time runs out.</li>
                <li>Click "Start Game" to begin and the words will appear with the timer.</li>
                <li>Each correct answer is N400 and if you get all words correct, you win N1200.</li>
            </ul>
            Good luck and enjoy the game!
        </p>
    </div>
</div>

<!-- SweetAlert to Notify Visitor -->
<script>
    window.onload = function() {
        // SweetAlert notification
        Swal.fire({
            title: 'Game in Progress!',
            text: 'The Sure555 Interactive Stories Challenge is currently in progress. Please check back later.',
            icon: 'info',
            confirmButtonText: 'Go to Games Section',
            allowOutsideClick: false, // Prevent closing the modal by clicking outside
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to the games section if user clicks "Go to Games Section"
                window.location.href = '/games'; // Update with the actual URL of your games section
            }
        });
    };
</script>
@endsection
