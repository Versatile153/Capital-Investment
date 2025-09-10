@extends("layouts.app1")

@section("content")

<!-- Main Content for Referral Program Page -->
<div class="container my-5">
    <!-- Page Title -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;"> Referral Program</h1>
        <p class="lead" style="font-size:14px;color:#000060;">Earn by referring friends</p>
    </div>

    <!-- Referral Statistics Section -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title" style="font-size:18px;color:#000060;">Total Referrals</h5>
                    <p class="card-text" style="font-size:24px;color:#000060;">{{ $referralsCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title" style="font-size:18px;color:#000060;">Total Earnings</h5>
                    <p class="card-text" style="font-size:24px;color:#000060;">${{ number_format($totalEarnings, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Referral Link Section -->
    <div class="mb-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="input-group">
                    <input type="text" id="referralLink" class="form-control" value="{{ $referralLink }}" readonly />
                    <button class="btn btn-outline" style="background: #ff4136;color:#fff;" onclick="copyReferralLink()">Copy Link</button>
                </div>
                <small class="form-text text-muted">Share this link to refer friends and earn commissions.</small>
            </div>
        </div>
    </div>

<div class="container d-flex justify-content-center align-items-center p-4 shadow-sm mb-4 bg-light" style="border: none; border-radius: 10px; min-height: 200px;">
    <div class="text-center">
        <h5 class="mb-3">Share Your Referral Link</h5>
        <p class="mb-4">Invite your friends to join this platform and earn rewards!</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="https://twitter.com/intent/tweet?text=Join%20this%20awesome%20platform!&url={{ urlencode($referralLink) }}" 
               target="_blank" 
               class="btn btn btn-sm shadow-sm"  style="background: #ff4136;color:#fff;">
                <i class="bi bi-twitter"></i> Share on Twitter
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($referralLink) }}" 
               target="_blank" 
               class="btn  btn-sm shadow-sm"  style="background: #000060;color:#fff;">
                <i class="bi bi-facebook"></i> Share on Facebook
            </a>
            <a href="https://wa.me/?text=Welcome%20to%20Sure555%20Play%20and%20Win%20game,%20Join%20Now%20and%20enjoy%20amazing%20offers!%20{{ urlencode($referralLink) }}" 
   target="_blank" 
   class="btn btn-outline btn-sm shadow-sm">
    <i class="bi bi-whatsapp"></i> Share on WhatsApp
</a>

        </div>
    </div>
</div>
 <div class="container py-5">
    <div class="text-center mb-3">
        <h1>Your Referral Dashboard</h1>
        <p class="text-muted" style="font-size: 14px;">Track your referral stats and monitor the earnings from your network.</p>
    </div>

    @if ($referredUsersWithFirstDeposit->isEmpty())
        <div class="d-flex justify-content-center align-items-center" style="height: 200px;">
            <div class="text-center">
                <h3 style="color: #000060;">No Referrals Yet</h3>
                <p class="text-muted" style="font-size: 14px;">
                    Start sharing your referral code to earn 10% of every deposit made by those you refer!
                </p>
               
            </div>
        </div>
    @else
        <div class="mb-3">
            <p style="font-size: 14px; color: #000060;"><strong>Total Referrals:</strong> {{ $referralsCount }}</p>
           
            
        </div>

        <h2 class="mb-4" style="color: #000060;">Referred Users</h2>
        <div class="row">
            @foreach ($referredUsersWithFirstDeposit as $index => $referredUser)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow" style="font-size: 14px; color: #000060;">
                        <div class="card-body">
                            <h5 class="card-title" style="color: #000060;">{{ $referredUser->name }}</h5>
                            <p class="card-text">
                                <strong>Email:</strong> {{ $referredUser->email }}
                            </p>
                            <p class="card-text">
                                <strong>Referal Deposit:</strong> 
                                @if ($referredUser->first_approved_deposit)
                                    N{{ number_format($referredUser->first_approved_deposit->amount, 2) }}
                                @else
                                    <span class="text-muted">The person you reffered is yet to make a deposit</span>
                                @endif
                            </p>
                            <p class="card-text">
                                <strong>Deposit Date:</strong> 
                                @if ($referredUser->first_approved_deposit)
                                    {{ $referredUser->first_approved_deposit->created_at->format('d-m-Y') }}
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </p>
                        </div>
                        <div class="card-footer text-center bg-light">
                            <small class="text-muted">Referral #{{ $index + 1 }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    /* Enhance the modal appearance */
.modal-content {
    box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2); /* Enhanced shadow */
    animation: fadeIn 0.4s ease-in-out; /* Smooth fade-in animation */
}

/* Notification style header */
.modal-header {
    background-color: #004080; /* Dark blue */
    color: white;
    border-bottom: none; /* Remove default border */
}

/* Button styles */
.btn-success {
    background-color: #28a745;
    border-color: #28a745;
    font-size: 16px;
    padding: 10px 20px;
    border-radius: 25px; /* Rounded button */
}

.btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

/* Smooth fade-in effect */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>
<!-- Bootstrap Modal -->
<div class="modal fade" id="referralModal" tabindex="-1" aria-labelledby="referralModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg" style="font-size: 14px; color: #000060; border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="referralModalLabel" style="font-weight: 600;">
                    @if ($referralsCount > 0)
                        🎉 Your Referral Stats
                    @else
                        💡 Start Earning with Referrals
                    @endif
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                @if ($referralsCount > 0)
                    <p>You have referred <strong>{{ $referralsCount }}</strong> people.</p>
                    <p>Your total earnings so far: <strong>${{ number_format($totalEarnings, 2) }}</strong></p>
                    <p>Share your referral link to earn more:</p>
                    <a href="https://wa.me/?text=Join%20this%20platform%20using%20my%20referral%20link:%20{{ urlencode($referralLink) }}" 
                        class="btn btn-success btn-lg" target="_blank">📤 Share on WhatsApp</a>
                @else
                    <p>You haven't referred anyone yet.</p>
                    <p>Earn <strong>3%</strong> from every referred user's approved deposit!</p>
                    <p>Share your referral link now:</p>
                    <a href="https://wa.me/?text=Join%20this%20platform%20using%20my%20referral%20link:%20{{ urlencode($referralLink) }}" 
                        class="btn btn-success btn-lg" target="_blank">📤 Share on WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Include JavaScript -->
<script>
    // Show the modal every 10 seconds
    document.addEventListener("DOMContentLoaded", () => {
        setInterval(() => {
            const referralModal = new bootstrap.Modal(document.getElementById('referralModal'));
            referralModal.show();
        }, 10000); // 10 seconds = 10000ms
    });
</script>




<!-- Additional Styling for Table Design -->
<style>
    .table-hover tbody tr:hover {
        background-color: #f5f5f5; /* Adds hover effect on rows */
    }
    .badge {
        font-size: 14px;
        padding: 8px 12px;
        border-radius: 12px;
    }
    .thead-light th {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: bold;
    }
</style>


</div>

<!-- Additional Styling for Referral Section -->
<style>
    .input-group button {
        margin-left: 5px;
    }
</style>

<script>
    function copyReferralLink() {
        var copyText = document.getElementById("referralLink");
        copyText.select();
        document.execCommand("copy");
        alert("Referral link copied to clipboard!");
    }
</script>

@endsection
