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
            title: 'Update your profile here',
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
<!-- Main Container for Profile Page with Tabs -->
<div class="container my-5">
    <!-- Page Title -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">User Profile</h1>
        <p class="lead" style="font-size:14px; color:#000060;">Manage your account details here.</p>
    </div>
    
    <div class="d-flex justify-content-center align-items-center vh-70">
    <div class="text-center">
    <!-- Check if the profile picture exists -->
    @if(!empty($profile->profile_picture) && file_exists(public_path('storage/' . $profile->profile_picture)))
        <img src="{{ asset('storage/' . $profile->profile_picture) }}" alt="User Image" 
             class="rounded-circle img-fluid" style="width: 150px; height: 150px; object-fit: cover;">
    @else
        <img src="https://cdn-icons-png.flaticon.com/512/5951/5951752.png" alt="Default User Image" 
             class="rounded-circle img-fluid" style="width: 150px; height: 150px; object-fit: cover;">
    @endif
</div>

</div>

    <!-- Tabs for Profile Overview and Edit Profile -->
    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Profile Overview</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit" type="button" role="tab">Edit Profile</button>
        </li>
    </ul>

    <div class="tab-content mt-4" id="profileTabsContent">
        <!-- Profile Overview Tab Content -->
        <div class="tab-pane fade show active" id="overview" role="tabpanel">
            <div class="card shadow-lg p-4 rounded-3">
                <div class="card-header  text-dark">
                    <h2 class="fw-bold mb-0">Profile Details</h2>
                </div>
               <div class="card-body" style="font-size:14px;color:#000060;">
    <p><strong>Full Name:</strong> {{ $profile->full_name }}</p>
    <p><strong>Email Address:</strong> {{ $profile->email }}</p>
    <p><strong>Phone Number:</strong> {{ $profile->phone }}</p>
    <p><strong>Address:</strong> {{ $profile->address }}</p>
    <p><strong>Date of Birth:</strong> {{ $profile->dob }}</p>
    <p><strong>Gender:</strong> {{ $profile->gender }}</p>
    <p><strong>Account Name:</strong> {{ $profile->account_name }}</p>
    <p><strong>Account Number:</strong> {{ $profile->account_number }}</p>
    <p><strong>Bank Name:</strong> {{ $profile->bank_name }}</p>
</div>

            </div>
        </div>
 @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif
        <!-- Edit Profile Tab Content -->
        <div class="tab-pane fade" id="edit" role="tabpanel">
            <div class="card shadow-lg p-4 rounded-3">
                <div class="card-header bg-outline text-dark">
                    <h2 class="fw-bold mb-0">Edit Profile</h2>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card w-75 shadow">
        <div class="card-header text-center" style="background: #ff4136; color: #fff;">
            <h4>Edit Profile</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')

                <!-- Full Name -->
                <div class="col-md-6">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="name" name="full_name" 
                           value="{{ old('full_name', $profile->full_name) }}" required>
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="col-md-6">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" 
                           value="{{ old('email', $profile->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone Number -->
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" 
                           value="{{ old('phone', $profile->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Address -->
                <div class="col-md-6">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" 
                           value="{{ old('address', $profile->address) }}">
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div class="col-md-6">
                    <label for="dob" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" 
                           value="{{ old('dob', $profile->dob) }}">
                    @error('dob')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <label for="gender" class="form-label">Gender</label>
                    <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                        <option value="male" {{ old('gender', $profile->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $profile->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $profile->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Wallet Name -->
                <div class="col-md-6">
                    <label for="wallet_name" class="form-label">Eth Address</label>
                    <input type="text" class="form-control @error('wallet_name') is-invalid @enderror" id="wallet_name" name="ethereum_wallet" 
                           value="{{ old('ethereum_wallet', $profile->ethereum_address) }}">
                    @error('ethereum_wallet')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                 <div class="col-md-6">
                    <label for="usdt_wallet" class="form-label">USDT wallet</label>
                    <input type="text" class="form-control @error('usdt_wallet') is-invalid @enderror" id="wallet_name" name="usdt_wallet" 
                           value="{{ old('usdt_wallet', $profile->usdt_wallet) }}">
                    @error('usdt_wallet')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Wallet wallet -->
                <div class="col-md-6">
                    <label for="wallet_wallet" class="form-label">BTC wallet</label>
                    <input type="text" class="form-control @error('wallet_wallet') is-invalid @enderror" id="wallet_wallet" name="bitcoin_wallet" 
                           value="{{ old('bitcoin_wallet', $profile->bitcoin_wallet) }}">
                    @error('bitcoin_wallet')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Profile Picture -->
                <div class="col-md-6">
                    <label for="profile_picture" class="form-label">Profile Picture</label>
                    <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" id="profile_picture" name="profile_picture">
                    @error('profile_picture')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="col-12">
                    <button type="submit" class="btn w-100 rounded-pill" style="background:#ff4136;color:#fff;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('status'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('status') }}',
                confirmButtonColor: '#000060'
            });
        });
    </script>
@endif
<!-- JavaScript to Auto-hide Session Messages -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            let statusMessage = document.getElementById("statusMessage");
            if (statusMessage) {
                statusMessage.style.display = 'none';
            }
        }, 4000);
    });
</script>

@endsection
