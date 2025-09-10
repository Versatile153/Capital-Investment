@extends('layouts.app3')

@section('content')
<style>
    body {
        font-family: Montserrat, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #fff;
    }
</style>
<div class="container d-flex justify-content-center align-items-center" style="height: 90vh;">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 500px; background-color: #fff;">
        
        <!-- Welcome Text -->
        <div class="text-center mb-3">
            <h1 style="font-size: 24px; font-weight: 700; color: #000060;">
                Welcome to Capital Crest Investment!
            </h1>
            <p style="font-size: 14px; color: #6c757d;">
                {{ __('Your gateway to Secure Crypto Investments & Digital Asset Trading') }}
            </p>
        </div>

        <div class="card-header  text-dark text-center"  style="color:white;background:#ff4136;font-weight:600;border:none; font-size:16px;">
            {{ __('Verify Your Email Address') }}
        </div>
        <div class="card-body">
            @if (session('resent'))
                <div class="alert alert-success text-center" role="alert" style="font-size: 14px; color: #000060;">
                    {{ __('A fresh verification link has been sent to your email address.') }}
                </div>
            @endif
            <p class="text-center" style="font-size: 14px; color: #000060;">
                {{ __('Thank you for signing Up to capital Crest Investment!') }}
            </p>
            <p class="text-center" style="font-size: 14px; color: #000060;">
                {{ __('To complete your registration, check your email for the verification link.') }}
            </p>
            <p class="text-center" style="font-size: 14px; color: #000060; font-weight: 600;">
                {{ __('Didn’t receive the email?') }}
            </p>
            <form class="d-flex justify-content-center mt-3" method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="btn  text-dark fw-bold" style="background-color: #fff;color: #000060; font-size:15px; font-weight: 600;">
                    {{ __('Click here to request a new link') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
