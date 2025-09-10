<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SURE555betu - Play, Bet, Win</title>
 <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  
    <style>
        body,
        html {
            height: 100%;
            font-family: Montserrat, sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fff;
         
            font-size: 14px;
            color: #000060;
        }

        .card {
            border: none;
            border-radius: 1.5rem;
            padding: 40px;
            background-color: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
        }

        .card-header {
            font-size: 18px;
            font-weight: bold;
            color: #000060;
            text-align: center;
            margin-bottom: 20px;
        }

        .card-header .description {
            font-size: 14px;
            font-weight: normal;
            margin-top: 10px;
        }

        .form-label {
            font-weight: 500;
            color: #000060;
        }

        .input-group-text {
            background-color: #000060;
            color: white;
        }

        .form-control {
            border-radius: 1rem;
        }

        .btn-primary {
            background-color: #000060;
            border: none;
            padding: 10px;
            border-radius: 1rem;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #333399;
        }

        .forgot-password,
        .register-link,
        .back-link {
            text-align: center;
            display: block;
            margin-top: 10px;
            color: #000060;
            text-decoration: none;
        }

        .forgot-password:hover,
        .register-link:hover,
        .back-link:hover {
            text-decoration: underline;
        }

        .d-grid {
            margin-top: 20px;
        }
        .social-buttons a {
            border-radius: 1rem;
        }
    </style>
</head>

<body>


    <div class="card shadow-lg mt-5">
        <!-- Header with Title and Description -->
       <!-- Card Header -->
<div class="card-header bg-white shadow-sm text-center py-2">
    <!-- Main Title -->
    <h5 class="mb-2 text-dark fw-bold">{{ __('Login to SURE555') }}</h5>
    
    <!-- Subtitle/Description -->
    <p class="text-muted mx-auto" style="font-size: 14px; max-width: 300px;">
        Play and Win with ease on our trusted platform.
    </p>
</div>



        <div class="card-body">
            @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Input -->
                <div class="mb-4">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                            value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Password Input -->
                <div class="mb-4">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" required autocomplete="current-password" placeholder="Enter your password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        {{ __('Remember Me') }}
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="d-grid mx-auto" style="max-width: 250px;">
    <button type="submit" class="btn btn-primary w-auto">
        {{ __('Login') }}
    </button>
</div>


                <!-- Forgot Password and Register Links -->
                @if (Route::has('password.request'))
                    <a class="forgot-password" href="{{ route('password.request') }}">
                        {{ __('Forgot Your Password?') }}
                    </a>
                @endif
                @if (Route::has('register'))
                    <a class="register-link" href="{{ route('register') }}">
                        {{ __('Don’t have an account? Register here!') }}
                    </a>
                @endif
                <a class="back-link" href="{{ url()->previous() }}">
                    {{ __('Go back') }}
                </a>
            </form>
        </div>
        <!-- Social Login Section -->
<div class="text-center my-4">
    <p class="mb-3">Or log in with</p>
    <div class="social-buttons d-flex justify-content-center gap-3 flex-wrap" style="max-width: 100%; overflow-x: hidden;">
        <!-- Google Login Button -->
        <a href="/auth/google/redirect" class="btn btn-outline-danger">
            <i class="bi bi-google me-2"></i> Google
        </a>

        <!-- Facebook Login Button -->
        <a href="" class="btn btn-outline-primary">
            <i class="bi bi-facebook me-2"></i> Facebook
        </a>

        <!-- Twitter Login Button -->
        <a href="" class="btn btn-outline-info">
            <i class="bi bi-twitter me-2"></i> Twitter
        </a>
    </div>
</div>

     
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
