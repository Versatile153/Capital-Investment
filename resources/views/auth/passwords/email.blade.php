@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: Montserrat, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f6f9;
        overflow-x: hidden;
    }
    .fade-in {
        animation: fadeIn 1.5s ease-in-out;
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .header {
        font-size: 24px;
        font-weight: 700;
        color: #003366;
        text-align: center;
        margin-bottom: 10px;
        text-shadow: 0px 3px 6px rgba(0, 0, 0, 0.2);
    }
    .description {
        font-size: 16px;
        color: #555;
        text-align: center;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    .btn-custom {
        color: white;
        background-color: #ff4136;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-custom:hover {
        background-color: #e63228;
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="height: 80vh;">
    <div class="card shadow fade-in" style="width: 100%; max-width: 500px; background-color: #fff; border-radius: 10px;">
        <!-- Header -->
        <div class="header pt-4">
            Sure555 Play and Win
        </div>

        <!-- Description -->
        <div class="description" style="font-size:14px;color:#000060;">
            Welcome back! Forgot your password? No worries—we’ve got you covered. Enter your email below, and we’ll send you a link to reset your password.
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <!-- Success Message -->
            @if (session('status'))
                <div class="alert alert-success text-center fade-in" role="alert" style="font-size: 14px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-3 shadow-sm rounded" style="background-color: #f8f9fa; border: none;">
                    <label for="email" class="form-label" style="font-size: 14px; font-weight: 600; color: #003366;">
                        {{ __('Email Address') }}
                    </label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn btn-custom shadow">
                        {{ __('Send Password Reset Link') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
