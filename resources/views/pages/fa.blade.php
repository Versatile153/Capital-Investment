@extends('layouts.app1')

@section('content')
<div class="container my-5 d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-lg-6 col-md-8 col-sm-12">
        <div class="card shadow-lg"> <!-- Use shadow-lg for a large shadow -->
            <!-- Header Section -->
            <div class="card-header mt-4 text-center p-4">
                <h4 class="h4 text-primary font-weight-bold">Two-Factor Authentication</h4>
                <p class="mt-2" style="font-size:14px;color:#000060;">For added security, please enable two-factor authentication for your account. This will help protect your account from unauthorized access.</p>
            </div>

            <div class="text-center mt-2">
                @if($user->two_factor_enabled)
                    <p class="text-success">Two-Factor Authentication is <strong>Enabled</strong>.</p>
                @else
                    <p class="text"  style="color:#ff4136;font-weight:600;">Two-Factor Authentication is <strong>Disabled</strong>.</p>
                @endif
            </div>

            <!-- Session Alerts -->
            <div class="p-3">
                @if(session('success'))
                    <div id="alert-success" class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @elseif(session('error'))
                    <div id="alert-error" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <!-- Enable Two-Factor Authentication -->
                <div id="enable-section" class="mb-4">
                    <h5 class="text-center mb-4"style="color:#000060;">Enable Two-Factor Authentication</h5>
                    <p class="text-center mb-4" style="font-size:14px;color:#000060;">Scan the following QR code with Google Authenticator to begin:</p>

                    <div class="text-center mb-4">
                        <img src="{{ $qrCodeUrl }}" alt="QR Code" class="img-fluid" width="250">
                    </div>

                    <form action="{{ route('confirmTwoFactor') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="2fa_code" style="font-size:14px;color:#000060;">Enter the code from Google Authenticator:</label>
                            <input type="text" name="2fa_code" class="form-control" id="2fa_code" required>
                        </div>
                        <button type="submit" class="btn  btn-block mt-3" style="color:white;background:#ff4136;font-weight:600;">Confirm</button>
                    </form>
                </div>

                <!-- Disable Two-Factor Authentication Section -->
                <hr>
                <div id="disable-section" class="text-center">
                    <h5 style="color:#000060;">Already have Two-Factor Authentication enabled?</h5>
                    <p style="font-size:14px;color:#000060;"> To disable it, simply click the button below:</p>
                    <form action="{{ route('disableTwoFactor') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-block"  style="color:white;background:#ff4136;font-weight:600;">Disable Two-Factor Authentication</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Automatically close the alerts after 4 seconds
    setTimeout(function () {
        const alertSuccess = document.getElementById('alert-success');
        const alertError = document.getElementById('alert-error');
        if (alertSuccess) {
            alertSuccess.classList.remove('show');
        }
        if (alertError) {
            alertError.classList.remove('show');
        }
    }, 4000);
</script>
@endpush
@endsection
