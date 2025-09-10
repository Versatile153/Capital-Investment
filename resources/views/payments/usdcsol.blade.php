@extends("layouts.app1")
<style>
        /* Centering and styling the main div */
        .centered-div {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            min-height: 50vh;
            background-color: #fff; /* Light background color */
            color: #0C6B81; /* Dark blue text color for branding */
            padding: 20px;
        }
    </style>
@section("content")


<div class="container my-5 d-flex justify-content-center align-items-center min-vh-90">
    <div class="col-lg-6 col-md-8 col-sm-12">
        <div class="card shadow-lg">
            <!-- Card Header for BTC Transfer Payment -->
            <div class="card-header text-center">
                <h4 class="h4">USDC SOL Transfer Payment</h4>
                <p class="mt-2" style="font-size:14px;color:#000060;">
                    Please copy the USDC SOL wallet details below to complete your payment securely.
                </p>
            </div>

            <!-- Card Body with Wallet Address and QR Code -->
            <div class="card-body">
                <!-- Wallet Address Section -->
                <div class="mb-3">
                    <div class="input-group">
                        <!-- Display Wallet Address -->
                        <input type="text" class="form-control" id="walletAddress" value="2AAN1WG5tkE9G2RnapfW1GtXAGggoA6XB1rt5VMmQV9o" readonly>
                        
                        <!-- Copy Button -->
                        <button class="btn"  style="color:white; background:#ff4136; font-weight:600; border:none;" type="button" id="copyAddressBtn" onclick="copyWalletAddress()">Copy</button>
                    </div>
                </div>

                <!-- QR Code Section for Wallet Address -->
                <div class="mb-3">
                    <label for="qrCode" class="form-label">Wallet Address QR Code</label>
                    <div id="qrCode" class="text-center">
                        <!-- QR Code Image will be generated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include SweetAlert2 Library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Include QR Code Library (QRCode.js) -->
<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>

<script>
    // Generate QR Code for Wallet Address
    window.onload = function() {
        const walletAddress = document.getElementById('walletAddress').value;
        QRCode.toCanvas(document.getElementById('qrCode'), walletAddress, function (error) {
            if (error) console.error(error)
        });
    }

    // Function to copy the wallet address to clipboard and show SweetAlert notification
    function copyWalletAddress() {
        const walletAddress = document.getElementById('walletAddress');
        walletAddress.select();
        document.execCommand('copy');
        
        // Show SweetAlert notification
        Swal.fire({
            title: 'Success!',
            text: 'Wallet Address copied to clipboard!',
            icon: 'success',
            confirmButtonText: 'OK',
            background: '#fff',
            showCloseButton: true,
            position: 'top-end',
            toast: true,
            timer: 3000,
            timerProgressBar: true,
            didClose: () => {
                Swal.close();
            }
        });
    }
</script>



@if (session('deposit_success') || session('deposit_error'))
    <div class="modal fade" id="sessionModal" tabindex="-1" aria-labelledby="sessionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="border-bottom: none;">
                    <h5 class="modal-title" id="sessionModalLabel">
                        @if (session('deposit_success'))
                            <span style="color: #28a745;">Success!</span>
                        @elseif (session('deposit_error'))
                            <span style="color: #dc3545;">Error!</span>
                        @endif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 20px; text-align: center;">
                    <p style="margin: 0; font-size: 16px;">
                        @if (session('deposit_success'))
                            {{ session('deposit_success') }}
                        @elseif (session('deposit_error'))
                            {{ session('deposit_error') }}
                        @endif
                    </p>
                </div>
                <div class="modal-footer" style="border-top: none;">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trigger the modal with JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var sessionModal = new bootstrap.Modal(document.getElementById('sessionModal'));
            sessionModal.show();
        });
    </script>
@endif
<style>
    .modal-content {
    border-radius: 12px;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
}

.modal-header {
    border-bottom: 1px solid #e9ecef;
    padding: 15px 20px;
}

.modal-footer {
    padding: 10px 20px;
    justify-content: center;
}

.modal-body p {
    font-size: 16px;
    line-height: 1.5;
}

</style>



           

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

        </div>
    </div>
</div>


<div class="centered-div text-center">
    <p  style="color:#000060;">Confirm Your Deposit by uploading your transaction receipt below</p>
    

<div class="d-flex justify-content-center container pb-5 align-items-center vh-90" id="dropdown">
    <form action="{{ route('upload.receipt') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="deposit_id" value="{{ session('deposit_id') }}">
    <div class="mb-3">
        <label for="receipt" class="form-label">Upload Receipt</label>
        <input type="file" class="form-control" id="receipt" name="receipt" required>
    </div>
    <button type="submit" class="btn"   style="color: white; font-weight: 600; background: #ff4136 !important;">Upload Receipt</button>
</form>


</div>
    
</div>

@if (session('deposit_success'))
    <div id="session-message" class="alert alert-success alert-dismissible fade show" role="alert" style="background-color: #e9f7ef; color: #28a745; padding: 20px; border-radius: 8px; border-left: 5px solid #28a745; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);">
        <strong>Success!</strong> {{ session('deposit_success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="color: #28a745;"></button>
    </div>
@endif

@if (session('deposit_error'))
    <div id="session-message" class="alert alert-danger alert-dismissible fade show" role="alert" style="background-color: #fcebea; color: #dc3545; padding: 20px; border-radius: 8px; border-left: 5px solid #dc3545; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);">
        <strong>Error!</strong> {{ session('deposit_error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="color: #dc3545;"></button>
    </div>
@endif

<script>
    // Auto-dismiss the session message after 3 seconds
    setTimeout(() => {
        const messageElement = document.getElementById('session-message');
        if (messageElement) {
            messageElement.classList.remove('show');
            messageElement.classList.add('fade');
            setTimeout(() => messageElement.remove(), 300); // Allow time for fade-out
        }
    }, 3000);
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
</style>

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

<script>
    // Automatically close the alert after 3 seconds
    setTimeout(function() {
        let alertMessage = document.getElementById('alertMessage');
        if (alertMessage) {
            alertMessage.classList.remove('show');
            setTimeout(() => alertMessage.remove(), 500); // Remove after fade out
        }
    }, 3000);
</script>

@endsection
