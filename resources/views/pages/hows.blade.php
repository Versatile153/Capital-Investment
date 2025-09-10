@extends("layouts.app")

@section("content")

<style>
    /* General Styles */
    body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
    }

    /* Header Section */
    #header-section {
        background: linear-gradient(135deg, #000060, #ff4136);
        color: white;
        padding: 100px 0;
    }

    #header-section h1 {
        font-size: 3rem;
        font-weight: bold;
        animation: fadeInDown 1s;
    }

    #header-section p {
        font-size: 1.2rem;
        margin: 20px 0;
        animation: fadeInUp 1.5s;
    }

    /* Info Cards Section */
    .info-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        padding: 20px;
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .info-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    }

    .info-card i {
        font-size: 3rem;
        color: #ff4136;
        margin-bottom: 10px;
    }

    .info-card h5 {
        font-weight: bold;
        margin: 15px 0;
    }

    .info-card p {
        font-size: 14px;
        color: #000060;
    }

    /* CTA Section */
    #cta-section {
        background: linear-gradient(135deg, #ff4136, #6a11cb);
        color: white;
        padding: 60px 0;
        text-align: center;
    }

    #cta-section h2 {
        font-size: 2.5rem;
        font-weight: bold;
        animation: fadeInDown 1s;
    }

    #cta-section p {
        font-size: 14px;
        margin: 20px 0;
        animation: fadeInUp 1.5s;
    }

    #cta-section .btn {
        background: white;
        color: #2575fc;
        padding: 10px 20px;
        font-size: 1rem;
        font-weight: bold;
        border-radius: 50px;
        transition: all 0.3s;
    }

    #cta-section .btn:hover {
        background: #fff;
        color: #6a11cb;
    }

    /* Animations */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- Header Section -->
<section id="header-section" class="text-center">
    <div class="container">
        <h1>Welcome to Sure555!</h1>
        <p style="font-size:14px;">Learn how to play and win exciting prizes with our engaging games.</p>
    </div>
</section>

<!-- Info Cards Section -->
<section id="info-section" class="py-5">
    <div class="container">
        <div class="row text-center">
            <!-- Card 1 -->
            <div class="col-md-4 mb-4">
                <div class="info-card animate__animated animate__fadeInUp animate__delay-1s">
                    <i class="fas fa-dice"></i>
                    <h5>Choose Your Game</h5>
                    <p>Pick from a variety of games designed to suit every skill level.</p>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-md-4 mb-4">
                <div class="info-card animate__animated animate__fadeInUp animate__delay-2s">
                    <i class="fas fa-play-circle"></i>
                    <h5>Start Playing</h5>
                    <p>Engage in thrilling gameplay and show off your skills.</p>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-md-4 mb-4">
                <div class="info-card animate__animated animate__fadeInUp animate__delay-3s">
                    <i class="fas fa-trophy"></i>
                    <h5>Win Big</h5>
                    <p>Earn amazing rewards and prizes for your achievements.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="cta-section">
    <div class="container">
        <h2>Are You Ready to Win?</h2>
        <p>Sign up now and start your journey towards incredible rewards!</p>
        <a href="/register" class="btn">Get Started</a>
    </div>
</section>

@endsection
