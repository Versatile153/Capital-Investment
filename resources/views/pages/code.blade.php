@extends('layouts.app1')

@section('content')

<div class="container my-5 py-3">
    <h1 class="mb-4 text-center" style="color:#000060;">Assign Promo Code to User</h1>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

   <div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card shadow-lg" style="width: 100%; max-width: 600px;">
        <div class="card-body">
            <h4 class="card-title text-center mb-4">Assign Promo Code</h4>

            <form action="{{ route('assign.promo') }}" method="POST">
                @csrf

                <!-- User Selection -->
                <div class="mb-3">
                    <label for="user_id" class="form-label">Select User</label>
                    <select id="user_id" name="user_id" class="form-select" required>
                        <option value="" disabled selected>Choose a user</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Promo Code Selection -->
                <div class="mb-3">
                    <label for="promo_code_id" class="form-label">Select Promo Code</label>
                    <select id="promo_code_id" name="promo_code" class="form-select" required>
                        <option value="" disabled selected>Choose a promo code</option>
                        @foreach($promoCodes as $promoCode)
                            <option value="{{ $promoCode->id }}">{{ $promoCode->code }} - {{ $promoCode->description }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-lg w-100" style="background: #ff4136; color: #fff;">Assign Promo Code</button>
            </form>
        </div>
    </div>
</div>

</div>


@endsection