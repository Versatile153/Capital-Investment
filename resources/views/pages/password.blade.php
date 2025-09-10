@extends("layouts.app1")

@section("content")

<!-- Change Password Page Main Container -->
<div class="container my-5">
    <!-- Page Title and User Instructions -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">Change Password</h1>
        <p class="lead" style="font-size:14px;color:#000060;">Secure your account by updating your password regularly.</p>
    </div>
@if (session('success'))
    <div class="alert alert-success" role="alert" id="success-message">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert" id="error-message">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- JavaScript to hide the messages after 4 seconds -->
<script>
    // Function to hide the success message
    setTimeout(function() {
        const successMessage = document.getElementById('success-message');
        if (successMessage) {
            successMessage.style.display = 'none';
        }
    }, 4000);

    // Function to hide the error message
    setTimeout(function() {
        const errorMessage = document.getElementById('error-message');
        if (errorMessage) {
            errorMessage.style.display = 'none';
        }
    }, 4000);
</script>

    <!-- Change Password Form Section -->
    <section class="mb-5">
        <div class="shadow-lg p-5 rounded-3 bg-white">
            <h2 class="text-center mb-4 fw-bold" style="color:#000060;">Update Your Password</h2>
            <form method="POST" action="{{ route('password.updatepwd') }}" class="row g-3">
    @csrf
    <div class="col-12 mb-3">
        <label for="current_password" class="form-label" style="font-size:14px;">Current Password</label>
        <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter current password" required>
    </div>
    <div class="col-12 mb-3">
        <label for="new_password" class="form-label" style="font-size:14px;">New Password</label>
        <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required>
    </div>
    <div class="col-12 mb-4">
        <label for="confirm_password" class="form-label" style="font-size:14px;">Confirm New Password</label>
        <input type="password" class="form-control" id="confirm_password" name="new_password_confirmation" placeholder="Re-enter new password" required>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary w-100 rounded-pill">Change Password</button>
    </div>
</form>

        </div>
    </section>

    <!-- Password Security Guidelines Section -->
    <section class="mt-5">
        <div class="p-4 shadow-sm rounded-3 bg-light">
            <h3 class="fw-bold mb-3" style="color:#000060;">Password Security Guidelines</h3>
            <ul style="font-size:14px; color:#555;">
                <li class="mb-3">Use at least 8 characters, including uppercase, lowercase, numbers, and symbols.</li>
                <li class="mb-3">Avoid using easily guessed information, such as your name or birthdate.</li>
                <li class="mb-3">Ensure your new password is different from previous passwords.</li>
                <li class="mb-3">Never share your password with anyone, and update it regularly for enhanced security.</li>
            </ul>
            <p style="color:#000060; font-size:14px;" class="fw-bold">Need help? Contact support for password assistance.</p>
        </div>
    </section>
</div>

<!-- Additional Styling for Enhanced Visuals -->
<style>
    .shadow-sm:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
    }

    .rounded-pill:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .form-control:focus {
        border-color: #000060;
        box-shadow: 0 0 5px rgba(0, 0, 96, 0.3);
    }

    .btn-primary {
        background-color: #000060;
        border-color: #000060;
    }

    .btn-primary:hover {
        background-color: #333399;
        border-color: #333399;
    }
</style>

@endsection
