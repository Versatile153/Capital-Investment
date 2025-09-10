@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: Montserrat, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8f9fa;
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="height:90vh;">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 500px; background-color: #fff;">
        
        <!-- Reset Password Header -->
        <div class="text-center mb-3">
            <h1 style="font-size: 24px; font-weight: 700; color: #000060;">
                Reset Your Password
            </h1>
            <p style="font-size: 14px; color: #000060;">
                Enter your email address and a new password to regain access to your  Sure555 Play & Win account.
            </p>
        </div>

        <!-- Reset Password Form -->
        <div class="card-body">
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <!-- Email Address -->
        <div class="mb-3 shadow-sm p-3 rounded" style="background-color: #f8f9fa; border: none;">
            <label for="email" class="form-label" style="font-size: 14px; font-weight: 600; color: #000060;">
                {{ __('Email Address') }}
            </label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                   name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
            
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3 shadow-sm p-3 rounded" style="background-color: #f8f9fa; border: none;">
            <label for="password" class="form-label" style="font-size: 14px; font-weight: 600; color: #000060;">
                {{ __('Password') }}
            </label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                   name="password" required autocomplete="new-password">
            
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3 shadow-sm p-3 rounded" style="background-color: #f8f9fa; border: none;">
            <label for="password-confirm" class="form-label" style="font-size: 14px; font-weight: 600; color: #000060;">
                {{ __('Confirm Password') }}
            </label>
            <input id="password-confirm" type="password" class="form-control" 
                   name="password_confirmation" required autocomplete="new-password">
        </div>

        <!-- Submit Button -->
        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-warning text-dark  shadow-sm" style="width: 100%; max-width: 200px;">
                {{ __('Reset Password') }}
            </button>
        </div>
    </form>
</div>

    </div>
</div>
@endsection
