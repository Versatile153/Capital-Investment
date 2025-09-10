@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="height: 90vh;">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 500px; background-color: #fff;">
        <!-- Card Header -->
        <div class="card-header bg-warning text-dark text-center" style="font-size: 18px; font-weight: 600;">
            {{ __('Confirm Password') }}
        </div>

        <!-- Card Body -->
        <div class="card-body">
            <p class="text-center mb-3" style="font-size: 14px; color: #000060;">
                {{ __('Please confirm your password before continuing.') }}
            </p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <!-- Password Field -->
                <div class="mb-3 shadow-sm p-3 rounded" style="background-color: #f8f9fa; border: none;">
                    <label for="password" class="form-label" style="font-size: 14px; font-weight: 600; color: #000060;">
                        {{ __('Password') }}
                    </label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="current-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn btn-warning text-dark fw-bold shadow-sm" style="width: 100%; max-width: 200px;">
                        {{ __('Confirm Password') }}
                    </button>
                </div>

                <!-- Forgot Password Link -->
                @if (Route::has('password.request'))
                    <div class="text-center mt-3">
                        <a class="text-decoration-none" href="{{ route('password.request') }}" style="font-size: 14px; color: #000060; font-weight: 600;">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
