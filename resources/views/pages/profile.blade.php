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
            title: 'Manage your profile here',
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

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK',
            timer: 3000,
            timerProgressBar: true
        });
    </script>
@endif

@if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK',
            timer: 3000,
            timerProgressBar: true
        });
    </script>
@endif

<!-- Main Container for Profile Details Page -->
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-8">
        <!-- Page Title -->
        <div class="text-center my-5">
            <h1 class="display-4 fw-bold " style="color:#000060;">Profile Page</h1>
            <p class="lead" style="font-size:14px;color:#000060;">View and manage your account <a class="bg" href="/user" style="text-decoration:none;color:#fff;font-weight:600; background:#ff4136;">your profile here.</a></p>
        </div>

        <!-- Display Validation Errors -->
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Profile Information Section -->
        <div class="shadow-lg p-5 rounded-3 bg-white">
            <h2 class="fw-bold mb-4" style="color:#000060;">Profile Details</h2>
            <form method="POST" action="{{ route('profile.store') }}" enctype="multipart/form-data" class="row g-3">
                @csrf

                <!-- Full Name -->
                <div class="col-md-6">
                    <label for="full_name" class="form-label" style="font-size:14px;">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           value="{{ old('full_name', auth()->user()->name) }}" required>
                </div>

                <!-- Email Address -->
                <div class="col-md-6">
                    <label for="email" class="form-label" style="font-size:14px;">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="{{ old('email', auth()->user()->email) }}">
                </div>

                <!-- Phone Number -->
                <div class="col-md-6">
                    <label for="phone" class="form-label" style="font-size:14px;">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           value="{{ old('phone') }}" required>
                </div>

                <!-- Address -->
                <div class="col-md-6">
                    <label for="address" class="form-label" style="font-size:14px;">Address</label>
                    <input type="text" class="form-control" id="address" name="address" 
                           value="{{ old('address') }}" required>
                </div>

                <!-- Date of Birth -->
                <div class="col-md-6">
                    <label for="dob" class="form-label" style="font-size:14px;">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" 
                           value="{{ old('dob') }}" required>
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <label for="gender" class="form-label" style="font-size:14px;">Gender</label>
                    <select id="gender" name="gender" class="form-select">
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <!-- Profile Picture Upload -->
                <div class="col-md-6">
                    <label for="profile_picture" class="form-label" style="font-size:14px;">Profile Picture</label>
                    <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                </div>

                <!-- Ethereum Address -->
                <div class="col-md-6">
                    <label for="ethereum_address" class="form-label" style="font-size:14px;">Ethereum Address</label>
                    <input type="text" class="form-control" id="ethereum_address" name="ethereum_wallet" 
                           value="{{ old('ethereum_address') }}">
                </div>

                <!-- Bitcoin Address -->
                <div class="col-md-6">
                    <label for="bitcoin_address" class="form-label" style="font-size:14px;">Bitcoin Address</label>
                    <input type="text" class="form-control" id="bitcoin_address" name="bitcoin_wallet" 
                           value="{{ old('bitcoin_wallet') }}">
                </div>

                <!-- USDT Address -->
                <div class="col-md-6">
                    <label for="usdt_address" class="form-label" style="font-size:14px;">USDT Address</label>
                    <input type="text" class="form-control" id="usdt_address" name="usdt_wallet" 
                           value="{{ old('usdt_wallet') }}">
                </div>

                <!-- Submit Button -->
                <div class="col-12">
                    <button type="submit" class="btn w-100 my-4 rounded-pill" style="background:#ff4136;color:white;border:none;">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Additional Styling for Profile Page -->
<style>
    .shadow-lg:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus, .form-select:focus {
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
