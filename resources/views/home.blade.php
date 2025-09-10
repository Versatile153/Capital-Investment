@extends("layouts.app1")

@section("content")


<!-- Main Content Wrapper -->
<!--<div class="main-content mt-4">-->
<!--    <div class="header-container">-->
<!--    <h1 id="welcome-text"></h1>-->
<!--</div>-->

<div class="d-flex justify-content-center align-items-center" style="min-height: 10vh;">
 <!-- Digital Clock -->
    <div id="digital-clock" class="text-center text-gray fw-bold ms-3"></div>
  </div>
</div>



<script>
  function updateClock() {
    const clockElement = document.getElementById("digital-clock");
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, "0");
    const minutes = String(now.getMinutes()).padStart(2, "0");
    const seconds = String(now.getSeconds()).padStart(2, "0");
    clockElement.textContent = `${hours}:${minutes}:${seconds}`;
  }

  // Update the clock every second
  setInterval(updateClock, 1000);
  // Initialize the clock
  updateClock();
</script>


<div class="container mt-3">
    <div class="row justify-content-center">
        
        <!-- Successful Deposits Section -->
      <div class="col-lg-4 col-md-6 mb-4">
    <div class="dashboard-widget shadow-sm p-4 rounded">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="text-secondary">Deposits</h5>
        </div>
      <h3 class="text-success my-4">
    <i class="fas fa-wallet me-2"></i> ${{ number_format($approvedDeposits, 2) }}
</h3>
        <div class="widget-lists">
            <div class="row">
                <div class="col-4">
                    <p class="fw-bold">Submitted</p>
                    <span>${{ number_format($totalDeposits, 2) }}</span>
                </div>
                <div class="col-4">
                    <p class="fw-bold">Pending</p>
                    <span>${{ number_format($pendingDeposits, 2) }}</span>
                </div>
                <div class="col-4">
                    <p class="fw-bold">Approved</p>
                    <span>${{ number_format($approvedDeposits, 2) }}</span>
                </div>
            </div>
            <hr>
            <p><small><i>You've made a total deposit of ${{ number_format($totalDeposits, 2) }}, where ${{ number_format($pendingDeposits, 2) }} is just initiated but not approved yet.</i></small>
            <br><small>You also won a welcome bonus of $500.</small></p>
        </div>
        <hr>
        @php
    $totalInvestment = \App\Models\Investment::where('user_id', auth()->id())->sum('amount');
@endphp

@php
    $totalearn = \App\Models\Investment::where('user_id', auth()->id())->sum('earnings');
@endphp
         <div class="widget-lists">
            <div class="row">
                <div class="col-4">
                  <p class="fw-bold">Wallet Earnings</p>
<span class="text-success my-4">
    <i class="fas fa-wallet me-2"></i>${{ number_format($totalearn, 2) }}
</span>


                </div>
            </div>
            <hr>
            <p><small><i>You've made a total deposit of ${{ number_format($approvedDeposits, 2) }}, where ${{ number_format($totalInvestment, 2) }} has been invested.</i></small>
            <br><small>You also have earned ${{ number_format($totalearn, 2) }} so far.</small></p>
        </div>
    </div>
</div>


        <div class="col-lg-4 col-md-6 mb-4">
    <div class="dashboard-widget shadow-sm p-4 rounded bg-light">
        <div class="d-flex justify-content-between mb-3">
           <div class="welcome-message bg-white text-center py-4 rounded shadow-lg">
    <h5 class="text-uppercase fw-bold" style="color: #232368;">Welcome, {{ ucwords(Auth::user()->name) }}! to your dashboard</h5>
    
  </div>
        </div>
        <h3 class="text my-4" style="color:#000060;">Capital Crest Analysis</h3>
        <div class="widget-lists">
            <!-- Circular Progress Bars (Clock-like Design) -->
            <div class="row">
                <!-- Pending -->
                <div class="col-6 text-center">
                    <div class="clock-circle bg position-relative">
                        <div class="circle-progress" data-progress="{{ $pendingProgress }}"></div>
                        <div class="circle-center">
                            <p class="fw-bold text-white mb-1">{{ number_format($pendingProgress, 0) }}%</p>
                            <p class="fw-bold text-white">${{ number_format($pendingDeposits, 2) }}</p>
                        </div>
                    </div>
                </div>
                <!-- In Progress -->
                <div class="col-6 text-center">
                    <div class="clock-circle bg position-relative">
                        <div class="circle-progress" data-progress="{{ $inProgressProgress }}"></div>
                        <div class="circle-center">
                            <p class="fw-bold text-white mb-1">{{ number_format($inProgressProgress, 0) }}%</p>
                            <p class="fw-bold text-white">${{ number_format($inProgressDeposits, 2) }}</p>
                        </div>
                    </div>
                </div>
                
            </div>
            <hr>
            <p><small><i>Analysis is ongoing for the Capital Crest Investment, with a pending balance of ${{ number_format($pendingDeposits, 2) }} and an in-progress amount of ${{ number_format($inProgressDeposits, 2) }}.</i></small></p>
        </div>
    </div>
</div>

<!-- CSS for Clock-like Design -->
<style>
    .clock-circle {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        margin: 0 auto 10px;
        overflow: hidden;
        background: #ff4136;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .circle-progress {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: conic-gradient(
            #ff4136 0% {{ $pendingProgress }}%, 
            #ccc {{ $pendingProgress }}% 100%
        );
        transform: rotate(-90deg);
    }

    .circle-center {
        position: absolute;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 2;
        color: black;
    }

    .circle-center p {
        margin: 0;
        font-size: 14px;
    }

    @media (max-width: 576px) {
        .clock-circle {
            width: 100px;
            height: 100px;
        }

        .circle-center p {
            font-size: 12px;
        }
    }
</style>

        <!-- Successful Withdrawals Section -->
        <div class="col-lg-4 col-md-6 mb-4">
    <div class="dashboard-widget shadow-sm p-4 rounded">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="text-secondary">Withdrawal Summary</h5>
        </div>
       <h3 class="text-danger my-4">
    <i class="fas fa-arrow-down me-2"></i> ${{ number_format($approvedWithdrawals, 2) }}
</h3>
        <div class="widget-lists">
            <div class="row">
                <div class="col-4">
                    <p class="fw-bold">Submitted</p>
                    <span>$ {{ number_format($totalWithdrawals, 2) }}</span>
                </div>
                <div class="col-4">
                    <p class="fw-bold">Pending</p>
                    <span>$ {{ number_format($pendingWithdrawals, 2) }}</span>
                </div>
                <div class="col-4">
                    <p class="fw-bold">Approved</p>
                    <span>$ {{ number_format($approvedWithdrawals, 2) }}</span>
                </div>
            </div>
            <hr>
            <p>
                <small>
                    <i>
                        You've requested to withdraw $ {{ number_format($totalWithdrawals, 2) }},
                        where $ {{ number_format($pendingWithdrawals, 2) }} is pending, and $ {{ number_format($approvedWithdrawals, 2) }} has been approved.
                    </i>
                </small>
            </p>
        </div>
    </div>
</div>


    </div>
</div>


<!-- In your dashboard.blade.php -->
<div class="container mt-5">
    <h2> Capital Crest Chart Analysis</h2>
    <canvas id="chat-chart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chatChartData = @json($chat_chartData); // Data passed from controller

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
                    chatChartData.total_deposits,
                    chatChartData.approved_deposits,
                    chatChartData.pending_deposits,
                    chatChartData.total_withdrawals,
                    chatChartData.approved_withdrawals,
                    chatChartData.pending_withdrawals,
                    chatChartData.total_winnings
                ],
               backgroundColor: 'rgba(255, 65, 54, 0.8)',  // Adjust alpha value for opacity
borderColor: 'rgba(0, 0, 96, 0.8)',        // Adjust alpha value for opacity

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


<style>
    .alert-custom {
        position: fixed;
        top: 20px;
        right: 20px;
        min-width: 250px;
        padding: 15px;
        border-radius: 8px;
        color: #fff;
        font-size: 16px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        z-index: 1050;
        opacity: 0.95;
    }
    .alert-custom-success {
        background-color: #4CAF50; /* Green for success */
    }
    .alert-custom-danger {
        background-color: #F44336; /* Red for error */
    }
    .rotating-border-link {
    position: relative;
    display: inline-block;
    padding: 10px 20px;
    border-radius: 8px; /* Ensure the border radius matches */
    z-index: 1; /* Keep the button above the pseudo-element */
    text-decoration: none;
    color: white;
    background-color: #000060; /* Main button color */
    overflow: hidden; /* Prevent the pseudo-element from overflowing */
}

.rotating-border-link::before {
    content: '';
    position: absolute;
    top: -4px; /* Adjust for spacing */
    left: -4px;
    right: -4px;
    bottom: -4px;
    border: 2px solid #000060; /* Border color */
    border-radius: inherit; /* Matches the button's border radius */
    animation: rotate-border 2s linear infinite; /* Continuous rotation */
    box-sizing: border-box; /* Ensures sizing includes the border */
    z-index: -1; /* Push behind the button */
}

@keyframes rotate-border {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

</style>


<div class="container mt-5">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-4 shadow-sm" role="alert" style="border-left: 5px solid #000060; background-color: #f0f9ff;">
            <strong style="color: #000060;">Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.remove('show');
                alert.classList.add('fade');
                alert.addEventListener('transitionend', () => alert.remove());
            }, 5000); // 5 seconds
        }
    });
</script>

@if (session('success'))
    <div id="alertMessage" class="alert alert-custom alert-custom-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div id="alertMessage" class="alert alert-custom alert-custom-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="container d-flex justify-content-center align-items-center p-4 shadow-sm mb-4 bg-light" style="border: none; border-radius: 10px; min-height: 200px;">
    <div class="text-center">
        <h5 class="mb-3">Share Your Referral Link</h5>
        <p class="mb-4">Invite your friends to join this platform and earn rewards!</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center">
           <a href="https://twitter.com/intent/tweet?text=Join%20this%20awesome%20platform!&url={{ urlencode($referralLink) }}" 
   target="_blank" 
   class="btn btn-primary btn-sm shadow-sm rotating-border-link position-relative" style="border:none;">
    <i class="bi bi-twitter"></i> Share on Twitter
</a>

            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($referralLink) }}" 
               target="_blank" 
               class="btn  btn btn-sm shadow-sm d-flex align-items-center justify-content-center" style="background:#ff4136;color:#fff;">
                <i class="bi bi-facebook"></i> Share on Facebook
            </a>
            <a href="https://wa.me/?text=Welcome%20to%20Capital Crest%20Play%20and%20Win%20Investment,%20Join%20Now%20and%20enjoy%20amazing%20offers!%20{{ urlencode($referralLink) }}" 
   target="_blank" 
   class="btn btn-sm shadow-sm d-flex align-items-center justify-content-center"
   style="background:#ff4138; color:white;">
    <i class="bi bi-whatsapp me-2"></i> Share on WhatsApp
</a>


        </div>
    </div>
</div>

<section class="container my-3">

    <!-- Stats Section -->
    <div class="row justify-content-center dashboard-stats">
        <div class="col-lg-4 col-md-6 mb-4">
    <div class="dashboard-card shadow-sm p-4 rounded bg-light">
        <h5>Total Plans Invested</h5>
        <p>Showcases total investment plans by the user</p>
        <div class="d-flex justify-content-between">
            <!-- Left side: Total Wins -->
            <h6 class="text-success font-weight-bold mb-0 fw-bold">{{ number_format($investmentCount, 0) }} investments</h6>

            <a href="/invest" class="btn btn-outline-danger rounded-pill px-4 py-2 text-decoration-none d-inline-flex align-items-center">
  Invest More
</a>

        </div>
    </div>
</div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="dashboard-card shadow-sm p-4 rounded bg-light">
                <h5>Referral Earnings</h5>
                <p>Earnings from referred users</p>
                <h6 class="text-primary font-weight-bold">$ {{ $totalEarnings}}</h6>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="dashboard-card shadow-sm p-4 rounded bg-light">
                <h5>Wallet Balance</h5>
                <p>Current balance for further Investment or cash out</p>
              

<h6 class="text-danger font-weight-bold">
    <i class="fas fa-wallet me-2"></i> ${{ number_format($totalearn, 0) }}
</h6>

            </div>
        </div>
    </div>


    <!-- Cards Section -->
    <div class="dashboard-cards mt-4">
        <!-- Chat Room Card -->
        <div class="dashboard-card shadow-sm p-4 rounded bg-light mb-4">
    <h5>Community Chat 
        <button onclick="refreshChat()" class="btn btn-sm btn-outline-secondary float-end">
            <i class="bi bi-arrow-clockwise"></i>
        </button>
    </h5>
    <div id="chat-room" class="chat-room mt-2">
        @foreach($messages as $message)
        <div class="chat-message">
            <span class="avatar bg-primary text-white">
                @foreach(explode(' ', $message->player_name) as $name)
                    {{ strtoupper(substr($name, 0, 1)) }}.
                @endforeach
            </span>
            <p>
                <strong>
                    @foreach(explode(' ', $message->player_name) as $name)
                        {{ ucfirst(substr($name, 0, 1)) }}.
                    @endforeach:
                </strong> 
                {{ $message->message }}
            </p>
        </div>
    @endforeach
    </div>
    <form method="POST" action="{{ route('community.chat.store') }}" class="mt-3">
        @csrf
        <div class="input-group">
            <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
            <button type="submit" class="btn btn" style="background:#ff4136;color:#fff;">Send</button>
        </div>
    </form>
</div>
<script>
    function refreshChat() {
        fetch('{{ route('community.chat.refresh') }}')
            .then(response => response.json())
            .then(messages => {
                const chatRoom = document.getElementById('chat-room');
                chatRoom.innerHTML = ''; // Clear current messages

                messages.forEach(message => {
                    const chatMessage = document.createElement('div');
                    chatMessage.classList.add('chat-message');

                    const avatar = document.createElement('span');
                    avatar.classList.add('avatar', 'bg-primary', 'text-white');
                    avatar.innerText = message.player_name.charAt(0);

                    const text = document.createElement('p');
                    text.innerHTML = `<strong>${message.player_name}:</strong> ${message.message}`;

                    chatMessage.appendChild(avatar);
                    chatMessage.appendChild(text);
                    chatRoom.appendChild(chatMessage);
                });
            });
    }

    // Refresh the chat every 3 seconds
    setInterval(refreshChat, 3000);
</script>


        <!-- Recent Activity Card -->
        <div class="dashboard-card shadow-sm p-4 rounded bg-light mb-4">
    <h5>Recent Activity</h5>
    <ul class="list-unstyled mt-3" style="font-size:14px;color:#000060;">
        @if($latestWallet)
    <li>💼 You Recently Invested: ${{ number_format($latestWallet, 2) }}</li>
@else
    <li>💼 Wallet: No Investment activity yet</li>
@endif


        @if($latestDeposit)
            <li>💰 You recently deposited: ${{ number_format($latestDeposit->amount, 2) }} on {{ $latestDeposit->created_at->format('M d, Y') }}</li>
        @else
            <li>💰 Latest Deposit: No deposits yet</li>
        @endif

        @if($latestWithdrawal)
            <li>🏦 You recently withdrew: ${{ number_format($latestWithdrawal->amount, 2) }} on {{ $latestWithdrawal->created_at->format('M d, Y') }}</li>
        @else
            <li>🏦 Latest Withdrawal: No withdrawals yet</li>
        @endif
    </ul>
</div>


        <!-- Referral Section -->
        <div class="dashboard-card referral-section shadow-sm p-4 rounded bg-light mb-4">
    <h5>Your Referral Link</h5>
    <p style="font-size:14px;color:#000060;">Share your referral link to earn rewards!</p>
    <div class="d-flex justify-content-between align-items-center">
        <input style="font-size:14px;color:#000060;" type="text" id="referralLink" class="form-control text-center" value="{{ $referralLink }}" readonly>
        <button onclick="copyReferralLink()" class="btn btn-sm" style="color:#fff; background-color:#ff4136;">Copy Link</button>
    </div>
    <p id="copyMessage" class="text-success mt-2" style="display: none;">Link copied to clipboard!</p>
</div>

    </div>

</section>


<!-- CSS for Design Enhancements -->
<style>
    .dashboard-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .dashboard-card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transform: translateY(-5px);
    }

    .chat-message {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
    }

    .avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 16px;
        margin-right: 10px;
    }

    .chat-message p {
        background-color: #f1f1f1;
        padding: 8px 12px;
        border-radius: 8px;
        max-width: 80%;
    }

    .chat-room {
        max-height: 250px;
        overflow-y: scroll;
        padding-right: 5px;
    }

    .dashboard-cards .dashboard-card {
        margin-bottom: 15px;
    }

    .input-group input {
        border-radius: 50px;
        padding: 10px 15px;
    }

    .input-group button {
        border-radius: 50px;
        background-color: #000060;
        color: white;
        padding: 10px 15px;
    }

    .input-group button:hover {
        background-color: #2f4f91;
    }

    .referral-section input {
        max-width: 70%;
        margin-right: 10px;
    }

    .referral-section button {
        background-color: #000060;
        color: white;
    }

    .referral-section button:hover {
        background-color: #2f4f91;
    }
</style>

<script>
    function copyReferralLink() {
        var copyText = document.getElementById("referralLink");
        copyText.select();
        copyText.setSelectionRange(0, 99999); /* For mobile devices */
        document.execCommand("copy");

        var copyMessage = document.getElementById("copyMessage");
        copyMessage.style.display = "block";
        setTimeout(function() {
            copyMessage.style.display = "none";
        }, 2000);
    }
</script>



</div>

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
            title: 'Welcome to our Dashboard, Explore!',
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
    
@endsection
