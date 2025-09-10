@extends('layouts.app1')

@section('content')

<!-- Date Filter Form -->
<div class="container my-5 bg-white shadow-sm p-4 rounded">
    <h3 class="text-center mb-4" style="color:#000060;">Filter game statistics by Date</h3>
    <form method="GET" action="{{ route('stat') }}" class="mb-4">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request()->input('start_date') }}" required>
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request()->input('end_date') }}" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn  w-100 my-2" style="background:#052A4B;color:white;border:none;">Filter</button>
            </div>
        </div>
    </form>

    <!-- Wallet Details Cards -->
    <h3 class="text-center mb-4" style="color:#000060;">Your Investment statistics</h3>
    <div class="row">
        @foreach ($wallets as $wallet)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title" style="color:#000060;font-size:14px;">Transaction Date</h5>
                        <p class="card-text">
                            <strong style="color:#000060;font-size:14px;">Date:</strong> {{ $wallet->created_at->format('d M Y') }}<br>
                            <strong style="color:#000060;font-size:14px;">Winning Amount:</strong> ${{ number_format($wallet->winning_amount, 2) }}
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
