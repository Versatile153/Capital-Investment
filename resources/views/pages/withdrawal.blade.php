@extends("layouts.app1")

@section("content")

<!-- Withdrawal Page Main Container -->
<div class="container my-5">
    <!-- Page Title and User Wallet Overview -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">Withdraw from Wallet</h1>
        <p class="lead" style="font-size:14px;color:#000060;">Request a withdrawal from your wallet balance.</p>
        <p class="lead" style="font-size:14px;color:#000060;">Click <a style="font-size:14px;color:blue;" href="/txnstatus">here</a> to check your withdrawal status.</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="error-alert">
        <strong>Error!</strong> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="validation-alert">
        <strong>Validation Errors!</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Wallet Summary Section -->
    <section class="mb-5">
        
        <div class="container">
            <div class="row justify-content-center">
                <!-- Wallet Balance -->
                <div class="col-md-4 mb-4 d-flex">
                    <div class="p-4 shadow-lg rounded-4 bg-light text-center w-100 h-100 d-flex flex-column justify-content-between">
                        <h3 class="fw-bold  mb-3" style="color:#000060;">Wallet Balance</h3>
                        <p class="display-6 fw-bold text-success">${{ number_format($totalWinnings, 2) }}</p>
                    </div>
                </div>

                <!-- Pending Withdrawals -->
                <div class="col-md-4 mb-4 d-flex">
                    <div class="p-4 shadow-lg rounded-4 bg-light text-center w-100 h-100 d-flex flex-column justify-content-between">
                        <h3 class="fw-bold  mb-3" style="color:#ff4136;">Pending Withdrawals</h3>
                        <p class="display-6 fw-bold text-warning">${{ number_format($pendingWithdrawals, 2) }}</p>
                    </div>
                </div>

                <!-- Approved Withdrawals -->
                <div class="col-md-4 mb-4 d-flex">
                    <div class="p-4 shadow-lg rounded-4 bg-light text-center w-100 h-100 d-flex flex-column justify-content-between">
                        <h3 class="fw-bold text-success mb-3">Approved Withdrawals</h3>
                        <p class="display-6 fw-bold text-success">${{ number_format($approvedWithdrawals, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Withdrawal Request Form Section -->
    <section class="mb-5">
        <div class="shadow-lg p-5 rounded-3 bg-white">
            <h2 class="text-center mb-4 fw-bold" style="color:#000060;">Request a Withdrawal</h2>
            <form id="withdrawalForm" method="POST" action="{{ route('withdrawals.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="withdraw_amount" class="form-label" style="font-size:14px;">Withdrawal Amount (₦)</label>
                    <input type="number" class="form-control" id="withdraw_amount" name="withdraw_amount" placeholder="Enter amount" min="1000" max="10000" required>
                </div>
                <div class="col-md-6">
                    <label for="withdrawal_method" class="form-label" style="font-size:14px;">Select Withdrawal Method</label>
                    <select class="form-select" id="withdrawal_method" name="withdrawal_method" required>
                        <option value="USDT">USDT</option>
                        <option value="ETH">ETH</option>
                         <option value="btc">BTC</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="button" class="btn w-100 rounded-pill" style="color:#fff;background:#000060;" data-bs-toggle="modal" data-bs-target="#confirmationModal">Request Withdrawal</button>
                </div>
            </form>
        </div>
    </section>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirm Withdrawal Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Amount:</strong> $<span id="confirm-amount">0</span></p>
                    <p><strong>Transfer Fee (3%):</strong> $<span id="confirm-fee">0</span></p>
                    <p><strong>Total (Including Fee):</strong> $<span id="confirm-total">0</span></p>
                    <p><strong>Payment Method:</strong> <span id="confirm-method">Bank Transfer</span></p>
                    <p>Are you sure you want to proceed with this withdrawal request?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn " style="background:#ff4136;color:#fff;" id="confirmWithdrawalBtn">Confirm Withdrawal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to Populate Modal with Form Data -->
    <script>
        document.querySelector('[data-bs-toggle="modal"]').addEventListener('click', function() {
            // Get the values from the form fields
            const amount = document.getElementById('withdraw_amount').value;
            const method = document.getElementById('withdrawal_method').value;

            // Calculate 2% fee
            const fee = (amount * 0.03).toFixed(2);
            const total = (parseFloat(amount) + parseFloat(fee)).toFixed(2);

            // Set the modal content with the user's input
            document.getElementById('confirm-amount').textContent = amount;
            document.getElementById('confirm-fee').textContent = fee;
            document.getElementById('confirm-total').textContent = total;
            document.getElementById('confirm-method').textContent = method.charAt(0).toUpperCase() + method.slice(1).replace('_', ' '); // Format method for display
        });

        // When the user confirms the withdrawal, submit the form
        document.getElementById('confirmWithdrawalBtn').addEventListener('click', function() {
            // Submit the form
            document.getElementById('withdrawalForm').submit();
        });
    </script>

    <!-- Date Filter Form -->
    <form method="GET" action="{{ route('withdrawals.index') }}" class="mb-4">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-5 col-12 mb-3 mb-md-0">
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $startDate->toDateString()) }}" placeholder="Start Date">
            </div>
            <div class="col-md-5 col-12 mb-3 mb-md-0">
                <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $endDate->toDateString()) }}" placeholder="End Date">
            </div>
            <div class="col-md-2 col-12">
                <button type="submit" class="btn btn w-100" style="background:#ff4136;color:#fff;">Filter</button>
            </div>
        </div>
    </form>

    <!-- Recent Withdrawals and Guidelines Section -->
    <section class="mt-5">
        <div class="row">
            <!-- Recent Withdrawals Section -->
            <div class="col-md-6 mb-4">
                <div class="p-4 shadow-sm rounded-3 bg-light">
                    <h3 class="fw-bold  mb-3" style="color:#000060;">Recent Withdrawals</h3>
                    <ul class="list-group">
                        @forelse ($withdrawals as $withdrawal)
                            <li class="list-group-item">
                                <strong>{{ $withdrawal->method }}</strong> - ${{ number_format($withdrawal->amount, 2) }} 
                                <small class="text-muted">{{ $withdrawal->created_at->diffForHumans() }}</small>
                                <small class="text" style="color:#000060; font-weight:600;">{{ $withdrawal->status }}</small>
                            </li>
                        @empty
                            <li class="list-group-item">No recent withdrawals.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- Withdrawal Guidelines Section -->
            <div class="col-md-6">
                <div class="p-4 shadow-sm rounded-3 bg-light">
                    <h3 class="fw-bold text mb-3" style="color:#000060;">Withdrawal Guidelines</h3>
                    <ul class="list-group" style="color:#000060;font-size:14px;">
                        <li class="list-group-item">Minimum withdrawal amount is $1000.</li>
                        <li class="list-group-item">Processing time for withdrawals is 24-48 hours.</li>
                        <li class="list-group-item">Withdrawal requests are subject to a 3% transfer fee.</li>
                         <li class="list-group-item">Multiple withdrawal requests are proccessed one after the other.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
