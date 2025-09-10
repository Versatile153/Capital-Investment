@extends("layouts.app1")

@section("content")
<head>
    <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
    <style>
        body {
            background-color: #f0f4f7;
        }

        .card {
            border-radius: 12px;
            /*box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);*/
            background: linear-gradient(135deg, #6b7c93, #232368);
            color: #000060;
            overflow: hidden;
        }

        .card-body {
            padding: 30px;
            color:#000060;
            /*background: rgba(0, 0, 0, 0.4);*/
            backdrop-filter: blur(10px);
            border-radius: 12px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .card-text {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .investment-card {
            background-image: url('https://www.example.com/investment-background.jpg');
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        .row {
            margin-top: 50px;
        }

        .btn-invest {
            background-color: #232368;
            border: none;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 15px 30px;
            font-size: 16px;
        }

        .btn-invest:hover {
            background-color: #2b3aaf;
            transform: scale(1.05);
        }

        .btn-invest:focus {
            outline: none;
        }
    </style>
</head>

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            confirmButtonColor: '#d33',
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
        });
    </script>
@endif


<div class="container">
    <!-- Cards to show sums -->
    <div class="row">
        <!-- Deposit Sum Card -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body bg-white">
                    <h5 class="card-title">Total Deposit</h5>
                    <p class="card-text">${{ number_format($totalDeposit, 2) }}</p>
                    <img src="https://icons.veryicon.com/png/o/commerce-shopping/common-icons-of-ping-an-corporate-business/investment-13.png" alt="Deposit Icon" class="img-fluid" style="max-width: 50px;">
                </div>
            </div>
        </div>

        <!-- Investment Sum Card -->
        <div class="col-md-6 mb-4">
            <div class="card investment-card">
                <div class="card-body">
                    <h5 class="card-title">Total Earnings</h5>
                    <p class="card-text">${{ number_format($totalInvestment, 2) }}</p>
                    <img src="https://icons.veryicon.com/png/o/business/bank-related/deposit-in.png" alt="Investment Icon" class="img-fluid" style="max-width: 50px;">
                </div>
            </div>
        </div>
    </div>
    


    <!-- Button to open form -->
    <div class="row my-5">
        <div class="col-md-12 text-center">
            <button class="btn btn-invest text-white" data-bs-toggle="modal" data-bs-target="#investmentModal">Make an Investment</button>
        </div>
    </div>

    <!-- Modal for investment form -->
    <div class="modal fade" id="investmentModal" tabindex="-1" aria-labelledby="investmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="investmentModalLabel">Invest Now</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/investments/store" method="POST">
                        @csrf
                        <!-- Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ auth()->user()->name }}" placeholder="Enter your full name" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ auth()->user()->email }}" placeholder="Enter your email" required>
                        </div>

                        <!-- Investment Plan -->
                        <div class="mb-4">
                            <label for="investmentPlan" class="form-label">Investment Plan</label>
                            <select class="form-select" id="investmentPlan" name="investmentPlan" required>
                                <option value="" disabled selected>Select a Plan</option>
                                <option value="growth-plan">Capital Crest Growth Plan</option>
                                <option value="wealth-preservation">Capital Crest Wealth Preservation</option>
                                <option value="real-estate">Capital Crest Real Estate Fund</option>
                                <option value="equity-plan">Capital Crest Equity Plan</option>
                                <option value="fixed-income">Capital Crest Fixed Income</option>
                                <option value="commodities-fund">Capital Crest Commodities Fund</option>
                                <option value="start-up-plan">Capital Crest Start-Up Plan</option>
                                <option value="retirement-fund">Capital Crest Retirement Fund</option>
                                <option value="venture-capital">Capital Crest Venture Capital</option>
                                <option value="infrastructure-fund">Capital Crest Infrastructure Fund</option>
                                <option value="green-energy-plan">Capital Crest Green Energy Plan</option>
                                <option value="innovation-fund">Capital Crest Innovation Fund</option>
                            </select>
                        </div>

                        <!-- Amount -->
                        <div class="mb-4">
                            <label for="amount" class="form-label">Investment Amount (USD)</label>
                            <input type="number" class="form-control" id="amount" name="amount" min="1000" max="500000" placeholder="Enter the amount to invest" required>
                            <small class="text-muted">Minimum investment amount is $1000.</small>
                        </div>

                        <!-- Agreement -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="/terms" target="_blank">terms and conditions</a>.
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn w-100 py-3" style="color:white;background:#ff4136;font-weight:600;border:none;">Submit Investment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
