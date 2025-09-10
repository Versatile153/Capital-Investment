
@extends('layouts.app2')

@section('content')



<section class="py-5">
    <div class="container">
        <!-- Welcome Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <div class="p-4 shadow rounded-4 bg-white">
                    <h2 class="fw-semibold mb-3" style="font-size: 24px; color: #002060;">Welcome to Admin Page!</h2>
                    <p class="mb-0" style="font-size: 14px; color: #0056b3;">Easily manage users, approve deposits, withdrawals, add money, and much more!</p>
                </div>
            </div>
        </div>

        <!-- Flash Message -->
        @if(session('error'))
        <div id="flashMessage" class="flash-message alert alert-danger alert-dismissible fade show" role="alert">
            <strong style="font-size: 14px;">Error!</strong> 
            <span style="font-size: 13px;">{{ session('error') }}</span>
            <button type="button" id="closeButton" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- Dashboard Statistics -->
        <div class="row g-4">
            <!-- Wallet Balance -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 shadow rounded-4 bg-white text-center h-100">
                    <h3 class="fw-semibold text-primary mb-3" style="font-size: 18px;">Wallet Balance</h3>
                    <p class="fw-bold text-success" style="font-size: 22px;">${{ number_format($totalWallets, 2) }}</p>
                </div>
            </div>

            <!-- Approved Deposits -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 shadow rounded-4 bg-white text-center h-100">
                    <h3 class="fw-semibold text-success mb-3" style="font-size: 18px;">Approved Deposits</h3>
                    <p class="fw-bold text-success" style="font-size: 22px;">${{ number_format($totalApprovedDeposits, 2) }}</p>
                </div>
            </div>

            <!-- Pending Deposits -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 shadow rounded-4 bg-white text-center h-100">
                    <h3 class="fw-semibold text-warning mb-3" style="font-size: 18px;">Pending Deposits</h3>
                    <p class="fw-bold text-warning" style="font-size: 22px;">${{ number_format($totalPendingDeposits, 2) }}</p>
                </div>
            </div>

            <!-- Approved Withdrawals -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 shadow rounded-4 bg-white text-center h-100">
                    <h3 class="fw-semibold text-info mb-3" style="font-size: 18px;">Approved Withdrawals</h3>
                    <p class="fw-bold text-info" style="font-size: 22px;">${{ number_format($totalApprovedWithdrawals, 2) }}</p>
                </div>
            </div>

            <!-- Pending Withdrawals -->
            <div class="col-md-6 col-lg-4">
                <div class="p-4 shadow rounded-4 bg-white text-center h-100">
                    <h3 class="fw-semibold text-danger mb-3" style="font-size: 18px;">Pending Withdrawals</h3>
                    <p class="fw-bold text-danger" style="font-size: 22px;">${{ number_format($totalPendingWithdrawals, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Session Messages -->
    @if (session('success') || session('error'))
    <div class="alert-container">
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
    </div>
    @endif
    <div class="container">
    <h1 class="mb-4" style="color: #000060;">Manage Users</h1>
    <div class="row">
        @foreach($users as $user)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm" style="border: none;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title" style="font-size: 14px; color: #000060;">{{ $user->name }}</h5>
                    <p class="card-text" style="font-size: 14px; color: #000060;"><strong>Email:</strong> {{ $user->email }}</p>
                    <p style="font-size: 14px; color: #000060;"><strong>Profile:</strong> {{ $user->profile->phone ?? 'N/A' }}</p>

                    <!-- Deposits -->
                    <p style="font-size: 14px; color: #000060;"><strong>Deposits:</strong></p>
                    <div class="dropdown mb-3">
                        <button class="btn btn-outline-primary dropdown-toggle w-100" type="button" id="depositsDropdown{{ $user->id }}" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 14px;">
                            View Deposits
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="depositsDropdown{{ $user->id }}">
                           @if ($user->deposits->count())
    @foreach($user->deposits as $deposit)
    
    <li class="dropdown-item d-flex justify-content-between align-items-center">
        <span>${{ number_format($deposit->amount, 2) }} - {{ $deposit->status }}</span>
        <div class="d-flex align-items-center">
            <!-- Approve and Unapprove Buttons -->
            <a href="{{ route('admin.deposits.approve', $deposit->id) }}" class="text-success me-2" title="Approve">
                <i class="fas fa-check-circle"></i>
            </a>
            <a href="{{ route('admin.deposits.unapprove', $deposit->id) }}" class="text-warning me-2" title="Unapprove">
                <i class="fas fa-times-circle"></i>
            </a>
            <!-- Receipt Tooltip -->
            @if($deposit->receipt)
            <a href="javascript:void(0);" class="text-primary" data-bs-toggle="tooltip" data-bs-html="true" title="<img src='{{ asset($deposit->receipt) }}' alt='Receipt' style='max-width: 200px; border-radius: 8px;'>">
                <i class="fas fa-receipt"></i>
            </a>
            @endif
        </div>
    </li>
    @endforeach
@else
    <li class="dropdown-item" style="font-size: 14px;">No deposits</li>
@endif

                        </ul>
                    </div>

                    <!-- Withdrawals -->
                    <p style="font-size: 14px; color: #000060;"><strong>Withdrawals:</strong></p>
                    <div class="dropdown mb-3">
                        <button class="btn btn-outline-primary dropdown-toggle w-100" type="button" id="withdrawalsDropdown{{ $user->id }}" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 14px;">
                            View Withdrawals
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="withdrawalsDropdown{{ $user->id }}">
                            @if ($user->withdrawals->count())
                                @foreach($user->withdrawals as $withdrawal)
                                <li class="dropdown-item d-flex justify-content-between align-items-center">
                                    <span>${{ number_format($withdrawal->amount, 2) }} - {{ $withdrawal->status }}</span>
                                    <div>
                                        <a href="{{ route('admin.withdrawals.approve', $withdrawal->id) }}" class="text-success me-2" title="Approve">
                                            <i class="fas fa-check-circle"></i>
                                        </a>
                                        <a href="{{ route('admin.withdrawals.unapprove', $withdrawal->id) }}" class="text-warning" title="Unapprove">
                                            <i class="fas fa-times-circle"></i>
                                        </a>
                                    </div>
                                </li>
                                @endforeach
                            @else
                                <li class="dropdown-item" style="font-size: 14px;">No withdrawals</li>
                            @endif
                        </ul>
                    </div>

                    <!-- Wallet -->
                    <p style="font-size: 14px; color: #000060;"><strong>Wallet Balance:</strong></p>
                    <div class="dropdown mb-3">
                        <button class="btn btn-outline-secondary w-100" type="button" style="font-size: 14px;">
    ${{ number_format($user->walletEntries->sum('winning_amount'), 2) }}
</button>

                    </div>

                    <!-- Actions -->
                    <div class="mt-auto">
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="font-size: 14px;">Delete</button>
                        </form>
                        <form action="{{ route('admin.users.addMoney', $user->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            <input type="number" name="amount" placeholder="Amount" required class="form-control form-control-sm mb-2" style="font-size: 14px;">
                            <button type="submit" class="btn btn-success btn-sm" style="font-size: 14px;">Add Money</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    // Auto-dismiss alert after 4 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500); // Additional 500ms for smooth fade-out
        }
    }, 4000);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

    </div>
    
    @endsection
    
  