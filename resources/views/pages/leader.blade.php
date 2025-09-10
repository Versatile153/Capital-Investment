@extends("layouts.app1")

@section("content")

<!-- Main Content for Leaderboard Page -->
<div class="container my-5">
    <!-- Page Title -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">Leading Deposits</h1>
        <p class="lead" style="font-size:14px;color:#000060;">Recognizing the top contributors based on their deposit amounts. The takes place every weekend.</p>
    </div>

    <!-- Leaderboard Table Section -->
    <div class="table-responsive">
        <ul class="list-group">
    @forelse ($leadingDeposits as $index => $deposit)
        <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
                <div class="fw-bold">
                    {{ $index + 1 }}. {{ $deposit->user->name ?? 'N/A' }}
                </div>
                <small>Deposit Amount: ₦{{ number_format($deposit->amount, 2) }}</small><br>
                <small>Status: <span class="text-success">{{ ucfirst($deposit->status) }}</span></small>
            </div>
            <span class="badge {{ $index == 0 ? 'bg-warning text-dark' : ($index == 1 ? 'bg-primary' : ($index == 2 ? 'bg-success' : 'bg-secondary')) }}">
                @if ($index == 0)
                    ₦5,000
                @elseif ($index == 1)
                    ₦3,000
                @elseif ($index == 2)
                    ₦1,000
                @else
                    No Reward
                @endif
            </span>
        </li>
    @empty
        <li class="list-group-item text-center text-muted">
            No deposits available
        </li>
    @endforelse
</ul>


    </div>

    <!-- Reward Threshold Section -->
    <div class="text-center mt-5">
        <h4 style="font-size:18px;color:#000060;">Reward Thresholds</h4>
        <p class="lead" style="font-size:14px;color:#000060;">Earn rewards based on your deposit rankings:</p>

        <!-- Reward Breakdown -->
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center">
                1st Place
                <span class="badge bg-warning text-dark">₦5,000</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                2nd Place
                <span class="badge bg-primary">₦3,000</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                3rd Place
                <span class="badge bg-success">₦1,000</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                4th-10th Place
                <span class="badge bg-secondary">No Reward</span>
            </li>
        </ul>
    </div>

</div>

<!-- Additional Styling for Leaderboard Section -->
<style>
    .table td, .table th {
        text-align: center;
        vertical-align: middle;
    }
    .badge {
        font-size: 16px;
    }
</style>

@endsection
