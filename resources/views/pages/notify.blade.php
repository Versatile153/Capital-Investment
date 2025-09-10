@extends("layouts.app1")

@section("content")

<!-- Main Content for Notification Center -->
<div class="container my-5">
    <!-- Page Title -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">Notification Center</h1>
        <p class="lead" style="font-size:14px;color:#000060;">Stay updated with all your important alerts and messages.</p>
    </div>

    <!-- Notification List Section -->
    <div class="list-group">
        <!-- Loop through deposits -->
        @foreach($deposits as $deposit)
            <div class="list-group-item d-flex justify-content-between align-items-center shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-wallet2 text-primary" style="font-size: 24px;"></i>
                    <div class="ms-3">
                        <h6 class="mb-1">Deposit Status: {{ ucfirst($deposit->status) }}</h6>
                        <p class="mb-1 text-muted">Your deposit of ${{ number_format($deposit->amount, 2) }} is currently {{ $deposit->status }}.</p>
                        <small class="text-muted">{{ $deposit->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <button class="btn btn-outline-success btn-sm mark-read" data-id="{{ $deposit->id }}"><i class="bi bi-check-circle"></i> Mark as Read</button>
            </div>
        @endforeach

        <!-- Loop through withdrawals -->
        @foreach($withdrawals as $withdrawal)
            <div class="list-group-item d-flex justify-content-between align-items-center shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-arrow-down-circle text-danger" style="font-size: 24px;"></i>
                    <div class="ms-3">
                        <h6 class="mb-1">Withdrawal Status: {{ ucfirst($withdrawal->status) }}</h6>
                        <p class="mb-1 text-muted">Your withdrawal of ${{ number_format($withdrawal->amount, 2) }} is currently {{ $withdrawal->status }}.</p>
                        <small class="text-muted">{{ $withdrawal->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <button class="btn btn-outline-success btn-sm mark-read" data-id="{{ $withdrawal->id }}"><i class="bi bi-check-circle"></i> Mark as Read</button>
            </div>
        @endforeach

        <!-- Loop through referrals -->
        @foreach($referrals as $referral)
            <div class="list-group-item d-flex justify-content-between align-items-center shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="bi bi-person-plus-fill text-success" style="font-size: 24px;"></i>
                    <div class="ms-3">
                        <h6 class="mb-1">Referral Bonus Earned</h6>
                        <p class="mb-1 text-muted">You have referred a new user (ID: {{ $referral->referred_user_id }})!</p>
                        <small class="text-muted">{{ $referral->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <button class="btn btn-outline-success btn-sm mark-read" data-id="{{ $referral->id }}"><i class="bi bi-check-circle"></i> Mark as Read</button>
            </div>
        @endforeach

        <!-- Empty Notification State -->
        <div id="empty-state" class="text-center mt-5" style="display:none;">
            <i class="bi bi-bell-slash" style="font-size: 50px; color:#000060;"></i>
            <h4 class="mt-3" style="color:#000060;">No New Notifications</h4>
            <p class="text-muted" style="font-size: 14px;">You're all caught up! Check back later for new updates.</p>
        </div>
    </div>
</div>

<!-- Additional Styling for Notification Section -->
<style>
    .list-group-item {
        border-radius: 8px;
        margin-bottom: 15px;
        padding: 15px;
    }

    .list-group-item .btn {
        border-radius: 20px;
    }

    .list-group-item .btn:hover {
        background-color: #d4edda;
    }

    .list-group-item .bi {
        margin-right: 15px;
    }

    .mark-read {
        border-radius: 50px;
    }

    .list-group-item-secondary {
        background-color: #f8f9fa;
    }

    #empty-state i {
        color: #000060;
    }
</style>

<!-- Javascript for Marking Notifications as Read -->
<script>
    document.querySelectorAll('.mark-read').forEach(button => {
        button.addEventListener('click', function() {
            const notificationId = this.dataset.id;
            this.disabled = true; // Disable the button after clicking
            this.closest('.list-group-item').classList.add('list-group-item-secondary'); // Change to "read" style
            this.closest('.list-group-item').querySelector('.btn').innerHTML = '<i class="bi bi-check-circle"></i> Read'; // Change button text
            updateNotificationStatus(notificationId); // Optional: Make an AJAX request to mark it as read in the backend
        });
    });

    function updateNotificationStatus(id) {
        // Simulate updating the notification status in the backend
        console.log('Notification ID ' + id + ' marked as read.');
    }
</script>

@endsection
