@extends("layouts.app1")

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
            title: 'Manage and make your deposits here',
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 5000, // Auto close after 5 seconds
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
                timer: 5000,
                showConfirmButton: false
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Warning!',
                text: "{{ session('warning') }}",
                timer: 5000,
                showConfirmButton: false
            });
        @endif

        @if (session('info'))
            Swal.fire({
                icon: 'info',
                title: 'Info',
                text: "{{ session('info') }}",
                timer: 5000,
                showConfirmButton: false
            });
        @endif
    });
</script>

<!-- Deposit Page Main Container -->
<div class="container my-5">
    <!-- Page Title and User Wallet Overview -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">Deposit to Wallet</h1>
        
        <p class="lead" style="font-size:14px;color:#000060;">Fund your wallet to start playing and winning big!</p>
    </div>

    <!-- Wallet Summary Section -->
    <section class="mb-5">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="p-4 shadow-sm rounded-3 bg-light text-center">
                    <h3 class="fw-bold" style="color:#000060;">Total Approved Deposits</h3>
                    <p class="display-6 fw-bold text-success">${{ number_format($totalApprovedDeposits, 2) }}</p>

                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="p-4 shadow-sm rounded-3 bg-light text-center">
                    <h3 class="fw-bold" style="color:#000060;">Pending Deposits</h3>
                    <p class="display-6 fw-bold " style="color:#ff4136;">${{ number_format($totalPendingDeposits, 2) }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Deposit Form Section -->
    <section class="mb-5">
    <div class="shadow-lg p-5 rounded-3 bg-white">
        <h2 class="text-center mb-4 fw-bold" style="color:#000060;">Make a Deposit</h2>
        <form method="POST" action="/deposit" class="row g-3" id="depositForm">
            @csrf
            <div class="col-md-6">
                <label for="amount" class="form-label" style="font-size:14px;">Deposit Amount ($)</label>
                <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount" min="1000" max="50000" required>
            </div>
            <div class="col-md-6">
                <label for="payment_method" class="form-label" style="font-size:14px;">Select Payment Method</label>
                <select class="form-select" id="payment_method" name="payment_method" required>
                    <option value="BTC">BTC</option>
                    <option value="ETH">ETH</option>
                    <option value="SOLANA">SOLANA</option>
                     <option value="USDC ETH">USDC ETH</option>
                     <option value="XRP">XRP</option>
                     <option value="USDC ETH">USDT SOL</option>
                     <option value="USDC ETH">USDT ETH</option>
                     <option value="Dogecoin">Dogecoin</option>
                     <option value="USDC ETH">USDC SOL</option>
                </select>
            </div>
            <div class="col-12">
                <button type="button" id="depositBtn" class="btn w-100 rounded-pill" style="color:white;background:#ff4136;font-weight:600;border:none;" data-bs-toggle="modal" data-bs-target="#confirmationModal">
                    Deposit Now
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Modal Structure -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">Confirm Your Deposit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Amount: $<span id="modalAmount">0</span></p>
                <!--<p>Payment Method: <span id="modalPaymentMethod">None</span></p>-->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn" style="color:white;background:#ff4136;font-weight:600;border:none;" form="depositForm">Confirm Deposit</button>
            </div>
        </div>
    </div>
</div>

<script>
    // JavaScript to update modal content with form data
    document.getElementById("depositBtn").addEventListener("click", function () {
        var amount = document.getElementById("amount").value;
        var paymentMethod = document.getElementById("payment_method").value;

        // Update modal content
        document.getElementById("modalAmount").textContent = amount;
        document.getElementById("modalPaymentMethod").textContent = paymentMethod;
    });
</script>

<div class="col-md-6 mx-auto mb-4">
    <div class="p-4 shadow-sm rounded-3 bg-light">
        <h3 class="fw-bold mb-3 text-center" style="color:#000060;">Search Deposits</h3>

        <!-- Date Range Filter Form -->
        <form action="{{ route('deposits.index') }}" method="GET" class="mb-3">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn  my-2 w-100" style="background:#ff4136;color:#fff;">Filter</button>
                </div>
            </div>
        </form>

        <!-- Deposit List (if needed) -->

    </div>
</div>

    <!-- Recent Deposits and Guidelines Section -->
    <section class="mt-5">
        <div class="row">
            <!-- Recent Deposits Section -->
            <div class="col-md-6 mb-4">
    <div class="p-4 shadow-sm rounded-3 bg-light">
        <h3 class="fw-bold mb-3" style="color:#000060;">Search Results</h3>
        <ul class="list-unstyled">
            @forelse($recentDeposits as $deposit)
                <li class="mb-3 p-3 rounded-3 bg-white d-flex justify-content-between shadow-sm">
                    <span style="color:#555;">${{ number_format($deposit->amount, 2) }}</span>
                    @if ($deposit->status === 'approved')
                        <span class="badge bg-success">Approved</span>
                    @elseif ($deposit->status === 'pending')
                        <span class="badge bg-warning" style="color:black;">Pending</span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($deposit->status) }}</span>
                    @endif
                </li>
            @empty
                <li class="text-muted">No recent deposits found.</li>
            @endforelse
        </ul>
    </div>
</div>

            <!-- Deposit Guidelines Section -->
            <div class="col-md-6 mb-4">
                <div class="p-4 shadow-sm rounded-3 bg-light">
                    <h3 class="fw-bold mb-3" style="color:#000060;">Deposit Guidelines</h3>
                    <ul style="font-size:14px; color:#555;">
                        <li class="mb-3">Minimum deposit amount is $1000.</li>
                        <li class="mb-3">Ensure all payment details are accurate to avoid delays.</li>
                        <li class="mb-3">Deposits may take up to 24 hours for approval.</li>
                        <li class="mb-3">Approved deposits are instantly available in your wallet.</li>
                    </ul>
                    <p style="color:#000060; font-size:14px;" class="fw-bold">
    Need help? <a href="/getint" class="support-link">Contact support for any deposit issues.</a>
</p>

<!-- CSS for Animation -->
<style>
    .support-link {
        color: #000060;
        text-decoration: none;
        animation: colorChange 3s infinite alternate;
    }

    /* Define the animation for color change */
    @keyframes colorChange {
        0% {
            color: #000060; /* Start with the original color */
        }
        25% {
            color: #FF5733; /* Change to red */
        }
        50% {
            color: #33FF57; /* Change to green */
        }
        75% {
            color: #3357FF; /* Change to blue */
        }
        100% {
            color: #F1C40F; /* Change to yellow */
        }
    }

    /* Optional: Add hover effect to underline the link when hovered */
    .support-link:hover {
        text-decoration: underline;
    }
</style>

                </div>
            </div>
        </div>
    </section>
</div>

<!-- Additional Styling for Enhanced Visuals -->
<style>
    .shadow-sm:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
    }

    .list-unstyled li {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .list-unstyled li:hover {
        transform: scale(1.03);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .rounded-pill:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }
</style>

@endsection
