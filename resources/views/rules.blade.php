@extends('layouts.app3')

@section('content')

<!-- Custom Styles -->
<style>
    .intro-section {
        background-color: #f8f9fa;
        padding: 60px 0;
        text-align: center;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }

    .intro-title {
        font-size: 32px;
        color: #000060;
        font-weight: bold;
        margin-bottom: 1rem;
    }

    .intro-description {
        font-size: 18px;
        color: #555;
        margin-bottom: 2rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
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
    }

    .cta-btn:hover {
        background: #ff6347;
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

.cta-btn:hover {
    background: #ff6347;
}

</style>

<!-- Intro Section -->
<section class="intro-section my-5 py-5">
    <div class="container mt-5 pt-5">
        <h1 class="intro-title mt-5">Welcome to Capital Crest Investment Rules</h1>
        <p class="intro-description">At Capital Crest, we believe that informed investments are the key to building long-term wealth. This page introduces you to our essential investment rules designed to help guide your decisions and maximize your potential returns. Whether you're a seasoned investor or just starting out, these rules will give you the knowledge you need to make confident, smart investment choices.</p>
        
        <div class="d-flex justify-content-center">
            <a href="#investment-rules" class="cta-btn">Explore Investment Rules</a>
        </div>
    </div>
</section>
<!-- Investment Rules Section -->
<section id="investment-rules" class="py-5">
    <div class="container text-center">

        <h1 class="fw-bold display-5 section-title">Capital Crest Investment Rules</h1>
        <p class="mb-5 lead section-description">Follow these key rules to help guide your investment decisions and increase your chances of success with Capital Crest Investment.</p>

        <!-- Investment Rules Cards Section -->
        <div class="row g-4">
            <!-- Rule 1 Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Rule 1: Diversify Your Portfolio</h5>
                        <p class="card-text">Spread your investments across multiple asset classes to minimize risks and maximize potential returns. Diversification is a key strategy for building a balanced portfolio.</p>
                    </div>
                </div>
            </div>

            <!-- Rule 2 Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Rule 2: Know Your Risk Tolerance</h5>
                        <p class="card-text">Assess your risk tolerance and align your investments with it. Understanding how much risk you're willing to take will help you make better investment decisions that match your financial goals.</p>
                    </div>
                </div>
            </div>

            <!-- Rule 3 Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Rule 3: Invest for the Long Term</h5>
                        <p class="card-text">Patience is essential. Focus on long-term investments that offer steady returns, and avoid chasing short-term trends that can lead to unnecessary risks.</p>
                    </div>
                </div>
            </div>

            <!-- Rule 4 Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Rule 4: Do Your Research</h5>
                        <p class="card-text">Thorough research is key to informed investment decisions. Before making any move, gather all the necessary information to understand the asset, market conditions, and potential risks.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer CTA Section -->
        <div class="d-flex justify-content-center align-items-center mb-4">
            <a href="/invest" class="btn btn-lg cta-btn mt-4">Explore Investment Plans</a>
        </div>

    </div>
</section>

@endsection
