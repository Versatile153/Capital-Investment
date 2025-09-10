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
            title: 'Welcome to our Investment page, choose wisely',
            text: 'We are glad to have you!',
            timer: 3000, // Duration in milliseconds (5 seconds)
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        /* Ensure consistent font size across all elements */
        body {
            font-size: 16px;
        }

        .game-card-title h5,
        .modal-title,
        .modal-body p,
        .btn-learn-more,
        .btn-secondary,
        a.btn-learn-more {
            font-size: 16px; /* Apply 16px font size */
        }

        .btn-learn-more {
            background-color:#ff4136;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-learn-more:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .btn-secondary {
            padding: 10px 20px;
            border-radius: 5px;
        }

        .game-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            transform: scale(1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .game-card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        }

        .game-card img {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .game-card-title {
            background: linear-gradient(45deg, #ff851b, #ffdc00);
            color: #fff;
            padding: 10px;
            text-align: center;
            border-radius: 0 0 15px 15px;
        }

        .btn-learn-more {
            background-color: #ff4136;
            color: #fff;
            font-weight: bold;
            animation: glow 1.5s infinite;
        }

        .btn-learn-more:hover {
            background-color: #ff851b;
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 5px #ff4136;
            }
            50% {
                box-shadow: 0 0 20px #ff4136;
            }
        }

        .modal-content {
            background:#fff;
            color: #000060;
            font-size:16px;
            border-radius: 20px;
        }

        .modal-header {
            border-bottom: none;
        }

        .modal-footer {
            border-top: none;
        }
        
        .swal-title {
    font-size: 20px; /* Increase the font size for the title */
}

.swal-content {
    font-size: 18px; /* Increase the font size for the content */
}

    </style>

 <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    
@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33',
            customClass: {
                title: 'swal-title',
                content: 'swal-content'
            }
        });
    </script>
@endif

@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: '<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            confirmButtonColor: '#d33',
            customClass: {
                title: 'swal-title',
                content: 'swal-content'
            }
        });
    </script>
@endif


<!-- Game Banner Section -->
<section class="game-banner d-flex justify-content-center align-items-center pt-5 bg-white" style="height: 50vh;">
    <div class="container text-center mt-5 pt-5">
        <h1 class="display-4 fw-bold text" style="color:#000060;">Invest Big, Earn Bigger!</h1>
        <p class="lead  my-3 mx-auto" style="max-width: 500px;color:#000060;">
            Join the excitement and invest in your favourite plan at Capital Crest. Invest, win, and cash out!
        </p>
        <a href="/investnow" class="btn btn-learn-more mt-3 fw-semibold">Try it out now</a>
    </div>
</section>

<section id="game-center" class="">
    <div class="container">
        <div class="row g-4">
            @php
                $games = [
                    ['title' => 'Capital Crest Growth Plan', 'description' => 'Achieve financial growth with our tailored investment strategies for long-term wealth. Investment range: $1,000 - $10,000. Daily earnings: 1.2%. Duration: 12 months.', 'image' => 'https://i.imgur.com/Ur3oK1F.png', 'slug' => 'capital-crest-growth-plan', 'min_amount' => 1000, 'max_amount' => 10000],
                    ['title' => 'Capital Crest Wealth Preservation', 'description' => 'Preserve and protect your wealth with low-risk, high-security investment solutions. Investment range: $500 - $5,000. Daily earnings: 0.8%. Duration: 6 months.', 'image' => 'https://i.imgur.com/SIczl3n.png', 'slug' => 'capital-crest-wealth-preservation', 'min_amount' => 500, 'max_amount' => 5000],
                    ['title' => 'Capital Crest Real Estate Fund', 'description' => 'Invest in lucrative real estate opportunities to grow your portfolio. Investment range: $5,000 - $50,000. Daily earnings: 1.5%. Duration: 18 months.', 'image' => 'https://i.imgur.com/ELAV3u3.png', 'slug' => 'capital-crest-real-estate-fund', 'min_amount' => 5000, 'max_amount' => 50000],
                    ['title' => 'Capital Crest Equity Plan', 'description' => 'Maximize your returns by investing in high-performing equities. Investment range: $2,000 - $20,000. Daily earnings: 1.8%. Duration: 9 months.', 'image' => 'https://i.imgur.com/EXDC7xj.jpeg', 'slug' => 'capital-crest-equity-plan', 'min_amount' => 2000, 'max_amount' => 20000],
                    ['title' => 'Capital Crest Fixed Income', 'description' => 'Secure steady returns with our fixed income investment options. Investment range: $1,000 - $15,000. Daily earnings: 1.1%. Duration: 12 months.', 'image' => 'https://i.imgur.com/2q1O99Y.jpeg', 'slug' => 'capital-crest-fixed-income', 'min_amount' => 1000, 'max_amount' => 15000],
                    ['title' => 'Capital Crest Commodities Fund', 'description' => 'Diversify your portfolio by investing in gold, oil, and other commodities. Investment range: $3,000 - $30,000. Daily earnings: 1.6%. Duration: 15 months.', 'image' => 'https://i.imgur.com/TOJzYVE.jpeg', 'slug' => 'capital-crest-commodities-fund', 'min_amount' => 3000, 'max_amount' => 30000],
                    ['title' => 'Capital Crest Start-Up Plan', 'description' => 'Support innovative start-ups and enjoy high-growth potential returns. Investment range: $2,500 - $25,000. Daily earnings: 2.0%. Duration: 24 months.', 'image' => 'https://i.imgur.com/f0IL1aP.jpeg', 'slug' => 'capital-crest-start-up-plan', 'min_amount' => 2500, 'max_amount' => 25000],
                    ['title' => 'Capital Crest Retirement Fund', 'description' => 'Plan your retirement with our secure and reliable investment options. Investment range: $1,500 - $15,000. Daily earnings: 1.0%. Duration: 20 months.', 'image' => 'https://i.imgur.com/Kvh4cjV.jpeg', 'slug' => 'capital-crest-retirement-fund', 'min_amount' => 1500, 'max_amount' => 15000],
                    ['title' => 'Capital Crest Venture Capital', 'description' => 'Invest in emerging businesses with high growth potential. Investment range: $10,000 - $100,000. Daily earnings: 2.5%. Duration: 36 months.', 'image' => 'https://i.imgur.com/Uxe2v3f.jpeg', 'slug' => 'capital-crest-venture-capital', 'min_amount' => 10000, 'max_amount' => 100000],
                    ['title' => 'Capital Crest Infrastructure Fund', 'description' => 'Invest in infrastructure projects for steady long-term returns. Investment range: $5,000 - $50,000. Daily earnings: 1.4%. Duration: 15 months.', 'image' => 'https://i.imgur.com/tFaw4JC.png', 'slug' => 'capital-crest-infrastructure-fund', 'min_amount' => 5000, 'max_amount' => 50000],
                    ['title' => 'Capital Crest Green Energy Plan', 'description' => 'Invest in renewable energy projects for a sustainable future. Investment range: $3,000 - $30,000. Daily earnings: 1.7%. Duration: 12 months.', 'image' => 'https://i.imgur.com/ix3Ao0U.jpeg', 'slug' => 'capital-crest-green-energy-plan', 'min_amount' => 3000, 'max_amount' => 30000],
                    ['title' => 'Capital Crest Innovation Fund', 'description' => 'Back innovative ideas and enjoy exponential returns. Investment range: $8,000 - $80,000. Daily earnings: 2.3%. Duration: 18 months.', 'image' => 'https://i.imgur.com/FknsnRe.png', 'slug' => 'capital-crest-innovation-fund', 'min_amount' => 8000, 'max_amount' => 80000]
                ];
            @endphp
            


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

            <div class="container py-5">
                <div class="row g-4">
                    @foreach($games as $index => $game)
                    <div class="col-lg-4 col-md-6">
                        <div class="card game-card shadow-sm" style="width: 100%; height: 350px;">
                            <img src="{{ $game['image'] }}" class="card-img-top" alt="{{ $game['title'] }}" style="height: 200px; object-fit: cover;">
                            <div class="card-title game-card-title text-center py-2">
                                <h5>{{ $game['title'] }}</h5>
                            </div>
                            <div class="card-body text-center">
                                <button class="btn btn-learn-more" data-bs-toggle="modal" data-bs-target="#gameModal{{ $index }}">
                                    Learn More
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="gameModal{{ $index }}" tabindex="-1" aria-labelledby="gameModalLabel{{ $index }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="gameModalLabel{{ $index }}">{{ $game['title'] }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-dialog modal-dialog-centered" style="max-width: 600px; width: 90%;">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Investment Form</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <p>{{ $game['description'] }}</p>
            <form action="/investments/store" method="POST">
                @csrf
                <!-- Hidden input for pre-filled plan selection -->
                <input type="hidden" name="investmentPlan" value="{{ $game['slug'] }}">
                
                <div class="mb-3">
    <label for="name" class="form-label">Your Name</label>
    <input type="text" name="name" style="font-size:16px;" class="form-control shadow-sm" 
           value="{{ Auth::check() ? Auth::user()->name : '' }}" required>
</div>

<div class="mb-3">
    <label for="email" class="form-label">Your Email</label>
    <input type="email" name="email" style="font-size:16px;" class="form-control shadow-sm" 
           value="{{ Auth::check() ? Auth::user()->email : '' }}" required>
</div>

<!-- If user is not logged in, you can display a login prompt -->
@if (!Auth::check())
    <div class="alert alert-warning">
        <strong>Note:</strong> You need to log in to pre-fill your name and email.
    </div>
@endif

                <div class="mb-3">
                    <label for="amount" class="form-label">Investment Amount</label>
                    <input type="number" style="font-size:16px;" name="amount" class="form-control shadow-sm" required min="{{ $game['min_amount'] }}" max="{{ $game['max_amount'] }}" value="{{ $game['min_amount'] }}">
                    <small class="text-muted">Investment Range: ${{ number_format($game['min_amount']) }} - ${{ number_format($game['max_amount']) }}</small>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input shadow-sm" type="checkbox" id="agreement{{ $index }}" required>
                    <label class="form-check-label" for="agreement{{ $index }}">
                        I agree to the terms and conditions.
                    </label>
                </div>
                <button type="submit" class="btn btn-primary w-100 shadow-sm" style="background-color: #ff4136; font-size:16px; font-weight: bold; border: none;">Submit Investment</button>
            </form>
        </div>
    </div>
</div>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Your page content -->

    <!-- SweetAlert for session messages -->
    <script>
        // Check if a session message exists
        @if(session('success'))
        Swal.fire({
            icon: 'success', // Icon type (success, error, warning, info)
            title: 'Success',
            text: "{{ session('success') }}", // Message text
            timer: 3000, // Duration in milliseconds
            showConfirmButton: false, // Disable confirmation button
            toast: true, // Display as a toast
            position: 'top-right', // Position on the screen
            customClass: {
                popup: 'custom-popup',
                title: 'custom-title',
                content: 'custom-content',
            }
        });
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: "{{ session('error') }}",
            timer: 5000,
            showConfirmButton: false,
            toast: true,
            position: 'top-right',
            customClass: {
                popup: 'custom-popup',
                title: 'custom-title',
                content: 'custom-content',
            }
        });
        @endif
    </script>

    <style>
        /* Custom SweetAlert Styles */
        .custom-popup {
            font-family: 'Arial', sans-serif; /* Use your preferred font */
            font-size: 18px; /* Base font size */
            padding: 20px; /* Add padding for better spacing */
            border: 2px solid #000060; /* Add a blue border */
            border-radius: 10px; /* Rounded corners */
        }

        .custom-title {
            font-size: 24px; /* Increase the title size */
            font-weight: bold; /* Make it bold */
            color: #000060; /* Use a dark blue color */
        }

        .custom-content {
            font-size: 16px; /* Adjust the content size */
            color: #333; /* Use a softer black for text */
        }

        /* Optional: Customize the toast notification */
        .swal2-toast {
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); /* Add a shadow effect */
        }
    </style>


@endsection
