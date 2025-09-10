@extends("layouts.app1")

@section("content")
<style>
    /* Centering the button */
    .game {
        display: flex;
        justify-content: center;
        align-items: center;
      
    }

    /* Button base style */
    .zoom-effect {
        width: 200px; /* Set a smaller width */
        display: inline-block;
        background: linear-gradient(45deg, #000060, #F46769, #1c7430); /* Gradient background */
        color: white;
        font-weight: bold;
        text-align: center;
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.5s ease-in-out; /* Smooth zoom, shadow, and background transition */
        animation: zoomContinuous 3s ease-in-out infinite; /* Continuous zoom animation */
    }

    /* Continuous zoom effect */
    @keyframes zoomContinuous {
        0% {
            transform: scale(1);
            background: linear-gradient(45deg, #28a745, #000060, #F46769);
        }
        50% {
            transform: scale(1.1); /* Slight zoom */
            background: linear-gradient(45deg, #34d058, #22a45d, #1c7430); /* Lighter green shade */
        }
        100% {
            transform: scale(1); /* Return to normal scale */
            background: linear-gradient(45deg, #F46769, #000060, #1c7430); /* Original background */
        }
    }

    /* Hover effect to enhance zoom and change color */
    .zoom-effect:hover {
        transform: scale(1.2); /* Increase zoom on hover */
        box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.2); /* Stronger shadow on hover */
        background: linear-gradient(45deg, #45a049, #1f5e25, #2e8b57); /* Richer green on hover */
    }
</style>
<!-- Main Content for Transaction History Page -->
<div class="container my-5">
    <!-- Page Title -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text" style="color:#000060;">Transaction History</h1>
        <p class="lead " style="font-size:14px;color:#000060;">Track your deposits, withdrawals, and referrals effortlessly</p>
    </div>
    <div class="d-flex justify-content-center mb-3 game">
   <div class="d-flex justify-content-center">
    <a href="{{ route('spin.stat') }}" class="btn btn-warning btn-lg rounded-pill shadow-sm text-decoration-none text-white zoom-effect">
    Investment Statistics
    </a>
</div>



</div>
<div class="container mt-5">
    <h2>Your Financial Overview</h2>
    <canvas id="chat-chart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chatChartData_loggedin = @json($chat_chartData_loggedin); // Ensure data is being passed to JS

    const ctx = document.getElementById('chat-chart').getContext('2d');
    const chatChart = new Chart(ctx, {
        type: 'bar', // You can change this to 'line' or other types
        data: {
            labels: [
                'Total Deposits',
                'Approved Deposits',
                'Pending Deposits',
                'Total Withdrawals',
                'Approved Withdrawals',
                'Pending Withdrawals',
                'Total Winnings'
            ],
            datasets: [{
                label: 'Amount in N',
                data: [
                    chatChartData_loggedin.total_deposits_loggedin,
                    chatChartData_loggedin.approved_deposits_loggedin,
                    chatChartData_loggedin.pending_deposits_loggedin,
                    chatChartData_loggedin.total_withdrawals_loggedin,
                    chatChartData_loggedin.approved_withdrawals_loggedin,
                    chatChartData_loggedin.pending_withdrawals_loggedin,
                    chatChartData_loggedin.total_winnings_loggedin
                ],
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>



    <!-- Filter Section -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-3">Filters</h5>
        <form method="GET" action="{{ route('profile.activity') }}">
            <div class="row">
                <!-- Transaction Type Filter -->
                <div class="col-md-4 mb-3">
                    <label for="transactionFilter" class="form-label">Transaction Type</label>
                    <select id="transactionFilter" class="form-select" name="transaction_type">
                        <option value="all" {{ request('transaction_type') == 'all' ? 'selected' : '' }}>All Transactions</option>
                        <option value="deposit" {{ request('transaction_type') == 'deposit' ? 'selected' : '' }}>Deposits</option>
                        <option value="withdrawal" {{ request('transaction_type') == 'withdrawal' ? 'selected' : '' }}>Withdrawals</option>
                        <option value="referral" {{ request('transaction_type') == 'referral' ? 'selected' : '' }}>Referrals</option>
                    </select>
                </div>

                <!-- Date Range Filter -->
                <div class="col-md-4 mb-3">
                    <label for="dateRange" class="form-label">Date Range</label>
                    <input type="date" id="dateRange" name="date_range" class="form-control" value="{{ request('date_range') }}">
                </div>

                <!-- Apply Filters Button -->
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn w-100 text-white" style="background: #ff4136;color:#fff;">Apply Filters</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Transaction Table -->
    <div class="card shadow-sm p-4">
        <h5 class="fw-bold mb-4">Your Transactions</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('d-m-Y') }}</td>
                            <td>
                                @if($transaction instanceof \App\Models\Deposit || $transaction instanceof \App\Models\Withdrawal)
                                    ${{ number_format($transaction->amount, 2) }}
                                @else
                                    {{ $transaction->referral_code }}
                                @endif
                            </td>
                            <td>
                                @if($transaction instanceof \App\Models\Deposit)
                                    @if($transaction->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($transaction->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Failed</span>
                                    @endif
                                @elseif($transaction instanceof \App\Models\Withdrawal)
                                    @if($transaction->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($transaction->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Failed</span>
                                    @endif
                                @elseif($transaction instanceof \App\Models\Referral)
                                    <span class="badge bg-primary">Referral</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">No transactions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
