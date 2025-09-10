@extends("layouts.app3")

@section("content")
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Custom CSS to style the SweetAlert popup */
        .custom-popup {
            font-size: 18px; /* Increase font size */
            border-radius: 10px; /* Rounded corners */
            padding: 20px; /* Padding for the popup */
            background-color: #f0f8ff; /* Light background color */
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1); /* Shadow for the popup */
        }

        .custom-title {
            font-size: 24px; /* Larger title font */
            font-weight: bold; /* Bold title */
            color: #2c3e50; /* Dark color for the title */
        }

        .custom-content {
            font-size: 20px; /* Increase content font size */
            color: #34495e; /* Darker content text color */
        }
    </style>

    <!-- Your page content here -->

    <script>
        Swal.fire({
            icon: 'info',
            title: 'Learn More about Capital Crest Investment',
            text: 'We are glad to have you!',
            timer: 2000, // Duration in milliseconds (5 seconds)
            showConfirmButton: false, // Disable confirmation button
            toast: true, // Display as a toast
            position: 'top-right', // Position on the screen
            customClass: {
                popup: 'custom-popup',
                title: 'custom-title',
                content: 'custom-content',
            }
        });
    </script>
<section class="" aria-label="hero" style="position: relative; display: flex; align-items: center; justify-content: center; min-height: 100vh; color: white; text-align: center; background-image: url('https://internationalfinance.com/wp-content/uploads/2022/11/ifm-six-reasons-why-invest-in-cryptocurrency.jpg'); background-size: cover; background-position: center; z-index: 1; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 1;"></div> <!-- Dark overlay -->
    <div class="container" style="position: relative; z-index: 2; padding: 0 15px;">
        <div class="row justify-content-center align-items-center" style="height: 100vh;">
            <div class="col-12 text-center py-5 mt-5">
                <div class="hero-content py-5">
                    <h1 class="h1 hero-title pt-5 mt-5" style="font-size: 4rem; font-weight: bold; letter-spacing: 1px; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);">
                        About Us - Capital Crest
                    </h1>
                    <p class="hero-text" style="font-size: 16px; line-height: 1.6; max-width: 800px; margin: 20px auto; text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);">
                        Capital Crest is a forward-thinking company that specializes in digital assets and investment strategies. Our mission is to provide investors with comprehensive insights, data-driven market trends, and innovative tools to make well-informed decisions in the ever-evolving world of cryptocurrency. We are committed to helping you navigate the complexities of modern markets and unlock new investment opportunities.
                    </p>
                    <p class="hero-text" style="font-size: 16px; line-height: 1.6; max-width: 800px; margin: 20px auto; text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);">
                        With a team of experts dedicated to analysis, trends, and future forecasts, we provide the resources needed to help you stay ahead in the investment game. Join us on a journey toward financial growth and success in the world of digital finance.
                    </p>
                   <li class="navbar-item" style="text-align: center;"> <!-- Center the button in the navbar -->
    <a href="/register" class="navbar-link animated-bg" style="color:white; font-weight:600; border:none; display:inline-block; width:50%;" data-nav-link>Sign Up</a>
</li>



                </div>
            </div>
        </div>
    </div>
</section>

<div class="tradingview-widget-container mb-1-5m" style="position: sticky; top:0;">
                <div class="tradingview-widget-container__widget"></div>
                <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
                    {
                        "symbols": [
                            {
                                "proName": "OANDA:SPX500USD",
                                "title": "S&P 500"
                            },
                            {
                                "proName": "OANDA:NAS100USD",
                                "title": "Nasdaq 100"
                            },
                            {
                                "proName": "FX_IDC:EURUSD",
                                "title": "EUR/USD"
                            },
                            {
                                "proName": "BITSTAMP:BTCUSD",
                                "title": "BTC/USD"
                            },
                            {
                                "proName": "BITSTAMP:ETHUSD",
                                "title": "ETH/USD"
                            }
                        ],
                        "colorTheme": "light",
                        "isTransparent": false,
                        "displayMode": "regular",
                        "locale": "en"
                    }
                </script>
            </div>
<!-- Why Choose Us Section -->
<section class="py-5 my-5 text-center" style="background-color: #f4f6f9;">
  <div class="container">
    <h2 class="text-uppercase fw-bold mb-5" style="color: #2C3E50;">Why Choose Capital Crest Investment</h2>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm border-0 h-100">
          <img src="https://i.imgur.com/Ur3oK1F.png" class="card-img-top" alt="Client Focus">
          <div class="card-body text-center">
            <h5 class="fw-bold" style="color: #2C3E50;">Client Focus</h5>
            <p class="text-muted">At Capital Crest Investment, the client always comes first, regardless of their investment size or capital.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm border-0 h-100">
          <img src="https://www.webtechriser.com/wp-content/uploads/2022/07/cryptocurrency-good-or-bad.png" class="card-img-top" alt="Trading Instruments">
          <div class="card-body text-center">
            <h5 class="fw-bold" style="color: #2C3E50;">Diverse Instruments</h5>
            <p class="text-muted">We provide access to forex, CFDs, stocks, metals, and energies with unparalleled flexibility at Capital Crest Investment.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card shadow-sm border-0 h-100">
          <img src="https://stridefuture.com/wp-content/uploads/Cryptocurrency-Blog-Image.png" class="card-img-top" alt="Convenience">
          <div class="card-body text-center">
            <h5 class="fw-bold" style="color: #2C3E50;">Ease of Use</h5>
            <p class="text-muted">Our systems at Capital Crest Investment are designed with ease of use in mind, from setup to fund management.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-<!-- Mission & Vision Section -->
<section class="py-5 my-5 text-center" style="background-color: #f4f6f9; overflow: hidden;">
  <div class="container">
    <h2 class="text-uppercase fw-bold mb-5" style="color: #2C3E50;">Our Mission & Vision</h2>
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="card shadow-sm border-0 rounded p-4 bg-white">
          <img src="https://img.freepik.com/premium-vector/bitcoin-exchange-smartphone-blockchain-technology_64478-1065.jpg" class="card-img-top" alt="Mission Image" style="height: 200px; object-fit: cover;">
          <h4 class="fw-bold text-gray my-4">Mission</h4>
          <p class="text-muted">Empowering investors with innovative financial solutions to achieve their financial goals. We believe in providing the tools, knowledge, and support needed to succeed in an ever-evolving financial world.</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded p-4 bg-white">
          <img src="https://static.vecteezy.com/system/resources/previews/003/486/119/non_2x/golden-bitcoin-cryptocurrency-with-laptop-vector.jpg" class="card-img-top" alt="Vision Image" style="height: 200px; object-fit: cover;">
          <h4 class="fw-bold text-gray my-4">Vision</h4>
          <p class="text-muted">To be the most trusted and customer-centric trading platform globally. Our goal is to set new standards of excellence in financial innovation and customer service.</p>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- Core Values Section -->
<section class="py-5 my-5 text-center" style="background-color: #232368; color:white;">
  <div class="container">
    <h2 class="text-uppercase fw-bold mb-5" style="color: #fff;">Our Core Values</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded p-4">
          <h4 class="fw-bold text-dark">Integrity</h4>
          <p class="text-muted">We uphold the highest standards of honesty and transparency. By fostering trust and ethical practices, we ensure our relationships with stakeholders remain solid.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded p-4">
          <h4 class="fw-bold text-dark">Innovation</h4>
          <p class="text-muted">We continuously improve to provide cutting-edge solutions. By embracing creativity and leveraging technology, we stay ahead of the curve in a competitive market.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded p-4">
          <h4 class="fw-bold text-dark">Client Focus</h4>
          <p class="text-muted">Your satisfaction drives everything we do. We are committed to understanding your unique needs and tailoring solutions that exceed your expectations.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Timeline Section -->
<section class="py-5 text-center text-white" style="background-color: #2C3E50;">
  <div class="container">
    <h2 class="text-uppercase text-warning fw-bold mb-4">Our Journey</h2>
    <div class="row">
      <div class="col-md-4">
        <div class="card shadow-lg bg-primary text-center text-white p-4 rounded">
          <h4 class="fw-bold">2015</h4>
          <p>Company Founded</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-lg bg-primary text-center text-white p-4 rounded">
          <h4 class="fw-bold">2020</h4>
          <p>Reached 1M Users</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-lg bg-primary text-center text-white p-4 rounded">
          <h4 class="fw-bold">2023</h4>
          <p>Expanded to 10+ Countries</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 text-center text-white" style="background-color: #000060;">
  <div class="container">
    <h2 class="fw-bold mb-4">Ready to Transform Your Financial Future?</h2>
    <a href="/register" class="btn btn-lg navbar-link animated-bg px-5 py-3 text-white">Join Now</a>
  </div>
</section>

@endsection
