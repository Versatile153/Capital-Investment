@extends('layouts.app1')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold" style="color:#000060;">Promotions & Bonuses</h1>
        <p class="lead" style="font-size:16px;color:#003366;">Unlock rewards, bonuses, and active promotions tailored just for you!</p>
    </div>

    <!-- Session Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($promotions as $promotion)
            <div class="col">
                <div class="card shadow-lg border-light" style="border-radius: 10px;">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#000060;">{{ $promotion->title }}</h5>
                        <p class="card-text text-muted" style="font-size:14px;">{{ $promotion->description }}</p>
                        <span class="badge bg-success text-white">{{ ucfirst($promotion->status) }}</span>

                        @foreach($promotion->promoCodes as $promoCode)
                            <p class="text-center text-success mt-2" style="font-size: 16px; font-weight: bold;">{{ $promoCode->code }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Promo Code Section -->
    <div class="mt-5">
        <h3 class="text-center" style="color:#000060;">Activate Promo Code</h3>
        <p class="text-center text-muted" style="font-size:14px;">Enter your promo code below to unlock exclusive rewards and bonuses.</p>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="{{ route('activate.promo') }}" method="POST">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="text" name="code" class="form-control" placeholder="Enter Promo Code" required>
                        <button class="btn"  style="color:white; background:#ff4136; font-weight:600; border:none;" type="submit">Activate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Admin Promotion Assignment Section -->
<div class="d-flex justify-content-center align-items-center mb-4" style="height: 10vh;">
    @if(Auth::check() && Auth::user()->role==='admin') <!-- Assuming you have an 'is_admin' field or role check -->
        <a href="/assign-promo" class="btn btn-lg btn-block"  style="color:white; background:#ff4136; font-weight:600; border:none;">Assign Promo Code</a>
    @endif
</div>

<script>
    // Automatically hide alerts after 3 seconds
    setTimeout(() => {
        const alertElements = document.querySelectorAll('.alert');
        alertElements.forEach(alert => {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500); // Remove element after fade-out
        });
    }, 3000);
</script>
@endsection
