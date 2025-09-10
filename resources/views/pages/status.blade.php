@extends("layouts.app1")

@section("content")

<!-- Withdrawal Requests Status Page -->
<div class="container my-5">
    <!-- Page Title -->
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold" style="color:#000060;">Withdrawal Requests</h1>
        <p class="lead" style="font-size:14px;color:#000060;">View the status of all your withdrawal requests below.</p>
    </div>

    <!-- Withdrawal Summary Section -->
<div class="container my-5">
    <div class="row mb-5 justify-content-center">
        <!-- Total Withdrawals -->
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-lg rounded-3 p-4 d-flex align-items-center justify-content-between" style="min-height: 200px;">
                <div class="text-center">
                    <h5 class="card-title text-primary fs-4 mb-3">Total Withdrawals</h5>
                    <p class="card-text display-6 text-dark fw-bold">${{ number_format($totalWithdrawals, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Approved Withdrawals -->
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-lg rounded-3 p-4 d-flex align-items-center justify-content-between" style="min-height: 200px;">
                <div class="text-center">
                    <h5 class="card-title text-success fs-4 mb-3">Approved Withdrawals</h5>
                    <p class="card-text display-6 text-dark fw-bold">${{ number_format($approvedWithdrawals, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Withdrawals -->
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-lg rounded-3 p-4 d-flex align-items-center justify-content-between" style="min-height: 200px;">
                <div class="text-center">
                    <h5 class="card-title text-warning fs-4 mb-3">Pending Withdrawals</h5>
                    <p class="card-text display-6 text-dark fw-bold">${{ number_format($pendingWithdrawals, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Withdrawal Requests Table -->
    <div class="table-responsive shadow-lg">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                   
                </tr>
            </thead>
            <tbody>
                @foreach ($withdrawals as $withdrawal)
                    <tr>
                        <td>{{ $withdrawal->created_at->format('d F Y') }}</td>

                        <td>${{ number_format($withdrawal->amount, 2) }}</td>
                        <td>
                            @if ($withdrawal->status == 'approved')
                                <i class="bi bi-check-circle-fill text-success" title="Approved"></i>
                            @elseif ($withdrawal->status == 'pending')
                                <i class="bi bi-hourglass-split text-warning" title="Pending"></i>
                            @endif
                        </td>
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Additional Styling for Actions & Responsiveness -->
<style>
    .table thead th {
        font-size: 1.1rem;
        color: #fff;
    }
    .badge {
        font-size: 0.9rem;
        padding: 0.5em;
    }
    .table td, .table th {
        vertical-align: middle;
    }
    .btn-sm {
        font-size: 0.8rem;
        padding: 0.4em 0.8em;
    }
</style>

<!-- Bootstrap Icons (ensure you include the CDN for Bootstrap Icons) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

@endsection
