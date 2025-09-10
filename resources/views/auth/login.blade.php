<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Primary Meta Tags -->
  <title>Capital Crest - Secure Crypto Investments & Digital Asset Trading</title>
  <meta name="title" content="Capital Crest - Secure Crypto Investments & Digital Asset Trading">
  <meta name="description" content="Capital Crest Investment is your trusted partner for secure cryptocurrency investments and trading digital assets. Explore innovative investment strategies, maximize your returns, and secure your financial future with our expert guidance.">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://www.capitalcrest.com/">
  <meta property="og:title" content="Capital Crest - Secure Crypto Investments & Digital Asset Trading">
  <meta property="og:description" content="Discover Capital Crest Investment - the leading platform for trading cryptocurrencies, diversifying your portfolio, and achieving financial independence.">
  <meta property="og:image" content="https://www.capitalcrest.com/assets/images/og-image.jpg">

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="https://www.capitalcrest.com/">
  <meta property="twitter:title" content="Capital Crest - Secure Crypto Investments & Digital Asset Trading">
  <meta property="twitter:description" content="Trade and invest in cryptocurrencies with Capital Crest. We offer secure platforms, expert strategies, and a range of digital asset options.">
  <meta property="twitter:image" content="https://www.capitalcrest.com/assets/images/twitter-card.jpg">

  <!-- Additional Meta Tags -->
  <meta name="keywords" content="Capital Crest, cryptocurrency investment, digital asset trading, Bitcoin, Ethereum, altcoins, crypto portfolio, blockchain, secure investments, financial freedom">
  <meta name="author" content="Capital Crest Investment">
  <meta name="robots" content="index, follow">
  <meta name="theme-color" content="#003366">
  <meta name="msapplication-TileColor" content="#003366">
  <meta name="msapplication-TileImage" content="https://www.capitalcrest.com/assets/images/favicon.png">
  <link rel="icon" type="image/png" href="https://www.capitalcrest.com/assets/images/favicon.png">
  <link rel="canonical" href="https://www.capitalcrest.com/">

  <!-- Schema.org Markup -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Capital Crest Investment",
    "url": "https://www.capitalcrest.com/",
    "logo": "https://i.imgur.com/VNeO6it.png",
    "description": "Capital Crest Investment offers secure cryptocurrency trading and investment opportunities for financial growth and portfolio diversification.",
    "sameAs": [
      "https://www.facebook.com/capitalcrest",
      "https://twitter.com/capitalcrest",
      "https://www.linkedin.com/company/capitalcrest"
    ],
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+1-800-123-4567",
      "contactType": "Customer Service"
    }
  }
  </script>

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="https://i.imgur.com/A8jfTR0.png" type="image/svg+xml">

    <meta name="twitter:image" content="https://i.imgur.com/f5ltxM3.png">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to bottom, #6a11cb, #2575fc);
            overflow: hidden;
        }

        .center-div {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            border-radius: 1.5rem;
            animation: fadeInUp 1s ease;
            text-align: center;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-primary {
            background-color: #2575fc;
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #6a11cb;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
        }

        .btn-outline-danger {
            border-radius: 30px;
            font-weight: 600;
        }

        .form-control {
            border: none;
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 5px 15px rgba(37, 117, 252, 0.4);
            outline: none;
        }

        .forgot-password,
        .register-link,
        .back-link {
            display: block;
            margin-top: 15px;
            font-size: 14px;
            text-decoration: none;
            color: #2575fc;
            transition: color 0.3s ease;
        }

        .forgot-password:hover,
        .register-link:hover,
        .back-link:hover {
            color: #6a11cb;
        }

        .error-message {
            color: #d9534f;
            font-size: 14px;
            margin-bottom: 15px;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%,
            100% {
                transform: translateX(0);
            }
            25%,
            75% {
                transform: translateX(-5px);
            }
            50% {
                transform: translateX(5px);
            }
        }
    </style>
</head>

<body>
    <div class="center-div">
        <!-- Error Message in Center Div -->
        @if(session('error'))
        <p class="error-message">{{ session('error') }}</p>
        @endif

        <!-- Main Title -->
        <h5 class="fw-bold" style="color:#000060;">Welcome Back to Capital Crest</h5>
        <p class="text-muted mb-4" style="font-size:14px;color:#000060;">Log in to enjoy your Trading experience.</p>
@if ($errors->has('email') || $errors->has('password'))
            <div class="alert alert-danger" role="alert" style="font-size: 14px;">
                Please fix the following errors:
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Google Login Button -->
        <a href="/auth/google/redirect" class="btn btn-outline-danger w-100 mb-3">
            
    <img src="{{ asset('images/Google_2015_logo.svg-removebg-preview.png') }}" alt="Google" width="60" class="me-2"> Log in with Google


        </a>

        <!-- Sign In Button -->
        <button class="btn  w-100 mb-4" data-bs-toggle="modal" data-bs-target="#loginModal" style="color:white;background:#ff4136;font-weight:600;border:none;">Sign In</button>
    </div>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="loginModalLabel"style="color:#000060;">Login to Your Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Error Message -->
                    @if(session('error'))
                    <p class="error-message">{{ session('error') }}</p>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login') }}" style="font-size:14px;color:#000060;">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email"  style="font-size:14px;color:#000060;" value="{{ old('email') }}" required placeholder="Email Address">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                name="password" required placeholder="Password">
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="form-check mb-3 text-start">
                            <input type="checkbox" class="form-check-input" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember Me</label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn  w-100" style="color:white;background:#ff4136;font-weight:600;border:none;">Login</button>

                        <!-- Forgot Password and Register Links -->
                        @if (Route::has('password.request'))
                        <a class="forgot-password" href="{{ route('password.request') }}"  style="font-size:14px;color:#000060;">
                            Forgot Your Password?
                        </a>
                        @endif
                        @if (Route::has('register'))
                        <a class="register-link"  style="font-size:14px;color:#000060;" href="{{ route('register') }}">
                            Don’t have an account? Register here!
                        </a>
                        @endif
                        <a class="back-link"  style="font-size:14px;color:#000060;" href="{{ url()->previous() }}">
                            Go back
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>

<style>
    /* Container for FAB */
    .fab-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
    }

    /* Main FAB button style */
    .fab {
        width: 60px;
        height: 60px;
        background-color: #000060;
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 28px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    /* FAB hover effect */
    .fab:hover {
        background-color: #0056b3;
        transform: scale(1.1);
    }

    /* Hidden action buttons */
    .fab-actions {
        display: none;
        position: absolute;
        bottom: 80px;
        right: 0;
        flex-direction: column;
        gap: 10px;
        transition: all 0.3s ease;
    }

    /* Individual action button style */
    .fab-action {
        background-color: #ffffff;
        color: #333;
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        font-size: 16px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 150px;
    }

    /* FAB action button hover effect */
    .fab-action:hover {
        background-color: #f1f1f1;
        transform: translateX(5px);
    }

    /* Show FAB actions when the FAB is clicked */
    .fab-container.active .fab-actions {
        display: flex;
    }

    /* Optional transition for each action button appearance */
    .fab-action:nth-child(1) {
        animation: fadeIn 0.3s ease 0.2s forwards;
    }
    .fab-action:nth-child(2) {
        animation: fadeIn 0.3s ease 0.4s forwards;
    }
    .fab-action:nth-child(3) {
        animation: fadeIn 0.3s ease 0.6s forwards;
    }

    /* Animation for action button appearance */
    @keyframes fadeIn {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- HTML Structure -->
<div class="fab-container">
    <button class="fab" onclick="toggleFabActions()">+</button>
    <div class="fab-actions">
       
       <a class="fab-action" href="javascript:void(0);" id="back-btn" >
            <i class="fas fa-arrow-left"></i> Back
        </a>
       <a class="fab-action"  href="/">Home</a>
        <a href="" class="fab-action">About Us</a>
         <a href="/register" class="fab-action">Sign Up</a>
    </div>
</div>

<script>
    // Toggle the display of FAB actions
    function toggleFabActions() {
        const fabContainer = document.querySelector('.fab-container');
        fabContainer.classList.toggle('active');
    }
</script>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openActions() {
    const fabActions = document.getElementById('fab-actions');
    fabActions.style.display = fabActions.style.display === 'block' ? 'none' : 'block';
}

    </script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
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
            title: 'Login to Capital Crest Investment',
            text: 'We are glad to have you!',
            timer: 5000, // Duration in milliseconds (5 seconds)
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
</body>

</html>
