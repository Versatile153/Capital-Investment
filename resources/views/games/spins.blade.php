@extends("layouts.app1")

@section("content")

<!-- Main Content for Spin Game Page -->
<div class="container my-5">
    <!-- Page Title -->
    <div class="text-center my-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">Spin the Wheel</h1>
        <p class="lead" style="font-size:14px;color:#000060;">Choose your level and start winning big with Spin the Wheel!</p>
    </div>

    <!-- Spin Game Levels Section -->
    <section class="mb-5">
        <div class="row gy-5 justify-content-center">
            <!-- Level 1 Section -->
            <div class="col-lg-4 col-md-6">
                <div class="game-box text-center shadow-lg p-4 rounded-3 position-relative bg-light">
                    <h2 class="mb-3 fw-bold" style="color:#000060;">Level 1</h2>
                    <p style="font-size:14px;color:#555;">Entry Level Starts from ₦500</p>
                    <!-- Image for Level 1 -->
                    <img src="https://i.imgur.com/MAUHwcO.png" alt="Level 1 Image" class="img-fluid mb-3" style="max-height: 200px; object-fit: cover;">
                    <p class="text-muted" style="font-size: 13px;">This level is perfect for beginners. Start small and test your luck with an entry fee of just ₦500.</p>
                    <div class="levels">
                        <a href="/surespin" style="background:#ff4138;color:#fff;" class="btn m-2 btn-level shadow-sm">Join Level 1 - ₦500</a>
                    </div>
                </div>
            </div>

            <!-- Level 2 Section -->
            <div class="col-lg-4 col-md-6">
                <div class="game-box text-center shadow-lg p-4 rounded-3 position-relative bg-light">
                    <h2 class="mb-3 fw-bold" style="color:#000060;">Level 2</h2>
                    <p style="font-size:14px;color:#555;">Entry Level Starts from ₦1000</p>
                    <!-- Image for Level 2 -->
                    <img src="https://i.imgur.com/z1qlpbh.png" alt="Level 2 Image" class="img-fluid mb-3" style="max-height: 200px; object-fit: cover;">
                    <p class="text-muted" style="font-size: 13px;">A step up from Level 1. Challenge yourself with a higher stake and bigger rewards for just ₦1000.</p>
                    <div class="levels">
                        <a href="spinlevel2"  style="background:#ff4138;color:#fff;"  class="btn m-2 btn-level shadow-sm">Join Level 2 - ₦1000</a>
                    </div>
                </div>
            </div>

            <!-- Level 3 Section -->
            <div class="col-lg-4 col-md-6">
                <div class="game-box text-center shadow-lg p-4 rounded-3 position-relative bg-light">
                    <h2 class="mb-3 fw-bold" style="color:#000060;">Level 3</h2>
                    <p style="font-size:14px;color:#555;">Entry Level Starts from ₦2000</p>
                    <!-- Image for Level 3 -->
                    <img src="https://i.imgur.com/1cz8oaq.png" alt="Level 3 Image" class="img-fluid mb-3" style="max-height: 200px; object-fit: cover;">
                    <p class="text-muted" style="font-size: 13px;">For the seasoned players. Take on the highest stakes with an entry fee of ₦2000 and spin to win big!</p>
                    <div class="levels">
                        <a href="/sure/stake"  style="background:#ff4138;color:#fff;"  class="btn m-2 btn-level shadow-sm">Join Level 3 - ₦2000</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Additional Styling for Enhanced Visuals -->
<style>
    .game-box {
        position: relative;
        background-color: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
    }

    .game-box:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
    }

    .game-box h2 {
        color: #000060;
        font-weight: bold;
    }

    .levels {
        display: flex;
        flex-direction: column;
    }

    .btn-level {
        font-size: 14px;
        width: 80%;
        margin: 5px auto;
    }

    .btn-level:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .btn-level {
            width: 100%;
        }
    }
</style>

@endsection
