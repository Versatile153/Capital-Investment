@extends("layouts.app3")

@section("content")

 <style>
        body {
            
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .hero-section {
            background: linear-gradient(to right, #000060, #0000a0);
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        .hero-section h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        .hero-section .btn-primary {
            background-color: #ff4136;
            border: none;
            font-weight: bold;
            font-size: 1.2rem;
            padding: 10px 30px;
        }
        .market-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .market-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .market-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .market-card-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .market-card-description {
            font-size: 1rem;
            color: #555;
        }
        footer {
            background-color: #000060;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
<style>
    body {
        background-color: #f4f4f9;
        font-family: Arial, sans-serif;
    }

    h1, h2, h3, h4, h5, h6 {
        font-size: 25px;
    }

    p, .market-card-description, .btn, a {
        font-size: 16px;
    }

    .market-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    .market-card:hover {
        transform: translateY(-10px);
        box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
    }

    .market-card img {
        height: 200px;
        object-fit: cover;
    }

    .market-card-title {
        font-size: 25px;
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-top: 10px;
    }

    .market-card-description {
        color: #555;
        text-align: center;
        padding: 10px;
    }

    .action-button {
        background-color: #007bff;
        color: #fff;
        border-radius: 20px;
        font-size: 16px;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .action-button:hover {
        background-color: #0056b3;
        transform: scale(1.1);
    }

    .animated-icon {
        font-size: 2rem;
        margin-right: 10px;
        animation: bounce 1s infinite;
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }
</style>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
 <style>
      body{
        font-family: 'Montserrat', sans-serif;
    }

 </style>
<body>

<section class="" aria-label="hero" style="position: relative; display: flex; align-items: center; justify-content: center; min-height: 100vh; color: white; text-align: center; background-image: url('https://internationalfinance.com/wp-content/uploads/2022/11/ifm-six-reasons-why-invest-in-cryptocurrency.jpg'); background-size: cover; background-position: center; z-index: 1; overflow: hidden;">
    <div class="container" style="position: relative; z-index: 2; padding: 0 15px;">
        <div class="row justify-content-center align-items-center" style="height: 100vh;">
            <div class="col-12 text-center">
                <div class="hero-content">
                   <h1 class="display-4 fw-bold text-center text-shadow" style="letter-spacing: 1px; text-shadow: 2px 2px 5px rgba(0, 0, 0, 1);">
  Welcome to Capital Crest Investments
</h1>

                    <p class="hero-text" style="font-size: 16px; line-height: 1.6; max-width: 600px; margin: 20px auto; text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);">
                        Dive into the dynamic world of digital assets and discover the insights driving today's markets. Analyze trends, make informed decisions, and stay ahead in your investment journey with Capital Crest.
                    </p>
                    <a href="/register" class="btn navbar-link animated-bg" >
                        Get Started Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>





<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Explore Capital Crest Opportunities</h2>
        <div class="row gy-4">
            <!-- Repeating market cards -->
            <div class="col-md-6 col-lg-4">
                <div class="market-card">
                    <img src="https://images.mktw.net/im-02948545" alt="Equity Investments">
                    <div class="p-3">
                        <h3 class="market-card-title">Equity Investments</h3>
                        <p class="market-card-description">Maximize your returns with top-performing equity options.</p>
                        <div class="text-center">
                            <a href="#" class="custom-link">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="market-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTKgp_upKXZGf3i2EPpaNlsm7eCdZlMLbMQrOMnDN6TC07ercw86kfnCEjb7BSjWqkDxjc&usqp=CAU" alt="Real Estate">
                    <div class="p-3">
                        <h3 class="market-card-title">Real Estate</h3>
                        <p class="market-card-description">Invest in premium properties with consistent appreciation.</p>
                        <div class="text-center">
                            <a href="#" class="custom-link">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="market-card">
                    <img src="https://www.emergenresearch.com/images/reportImages/decentralized-finance-market.webp" alt="Fixed Income">
                    <div class="p-3">
                        <h3 class="market-card-title">Fixed Income</h3>
                        <p class="market-card-description">Secure steady returns with fixed-income securities and bonds.</p>
                        <div class="text-center">
                            <a href="#" class="custom-link">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="market-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSM_1WgCuhRJlXW15T0Exw0onfX1uQbeqChXw&s" alt="Mutual Funds">
                    <div class="p-3">
                        <h3 class="market-card-title">Mutual Funds</h3>
                        <p class="market-card-description">Diversify your portfolio with expertly managed mutual funds.</p>
                        <div class="text-center">
                            <a href="#" class="custom-link">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="market-card">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCvd9G-KbwWLFnZFXAbPmzUGVjTo2e4XHLxg&s" alt="Wealth Management">
                    <div class="p-3">
                        <h3 class="market-card-title">Wealth Management</h3>
                        <p class="market-card-description">Personalized wealth strategies to achieve your financial goals.</p>
                        <div class="text-center">
                            <a href="#" class="custom-link">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="market-card">
                    <img src="https://media.assettype.com/analyticsinsight%2F2024-07%2F34b8fc94-d3fb-4e73-ab40-007d1f253ef7%2Fcryptocurrency_1024x576.jpeg" alt="Alternative Investments">
                    <div class="p-3">
                        <h3 class="market-card-title">Alternative Investments</h3>
                        <p class="market-card-description">Explore unique investment opportunities in emerging markets.</p>
                        <div class="text-center">
                            <a href="#" class="custom-link">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .custom-link {
        display: inline-block;
        color: white;
        background: #ff4136;
        font-weight: 600;
        border: none;
        font-size: 18px;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }

    .custom-link:hover {
        background: #d9372f;
    }
</style>

<section class="our-process py-5" style="background-color: #f4f6f9;">
    <div class="container">
        <h2 class="text-center my-5 text-uppercase fw-bold" style="color: #2C3E50;">Our Investment Process</h2>
        <div class="row text-center">
            <!-- Consultation Card -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                    <div class="card-body d-flex flex-column align-items-center">
                        <div class="icon mb-3">
                            <i class="fas fa-headset fa-3x" style="color: #3498db;"></i>
                        </div>
                        <h3 class="card-title fw-bold" style="color: #2C3E50;">1. Consultation</h3>
                        <p class="card-text">Understand your financial goals and risk appetite.</p>
                    </div>
                </div>
            </div>
            <!-- Strategy Card -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                    <div class="card-body d-flex flex-column align-items-center">
                        <div class="icon mb-3">
                            <i class="fas fa-chart-line fa-3x" style="color: #3498db;"></i>
                        </div>
                        <h3 class="card-title fw-bold" style="color: #2C3E50;">2. Strategy</h3>
                        <p class="card-text">Develop a personalized investment strategy.</p>
                    </div>
                </div>
            </div>
            <!-- Execution Card -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                    <div class="card-body d-flex flex-column align-items-center">
                        <div class="icon mb-3">
                            <i class="fas fa-rocket fa-3x" style="color: #3498db;"></i>
                        </div>
                        <h3 class="card-title fw-bold" style="color: #2C3E50;">3. Execution</h3>
                        <p class="card-text">Implement the plan using our market expertise.</p>
                    </div>
                </div>
            </div>
            <!-- Growth Card -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                    <div class="card-body d-flex flex-column align-items-center">
                        <div class="icon mb-3">
                            <i class="fas fa-seedling fa-3x" style="color: #3498db;"></i>
                        </div>
                        <h3 class="card-title fw-bold" style="color: #2C3E50;">4. Growth</h3>
                        <p class="card-text">Monitor and optimize your portfolio for success.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


 

@endsection
