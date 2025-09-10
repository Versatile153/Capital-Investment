@extends('layouts.app1')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">My Investments</h2>

    @if ($investments->isEmpty())
        <div class="alert alert-info text-center">
            <p>No investments yet. Start investing to see them here!</p>
        </div>
    @else
       <div class="row mb-4">
    <div class="col-md-6 offset-md-3">
        <div class="d-flex justify-content-between p-4 shadow-lg rounded">
            <div>
                <p class="mb-1"><strong>Total Investments:</strong></p>
                <h5>{{ $investmentCount }}</h5>
            </div>
            <div>
                <p class="mb-1"><strong>Total Earnings:</strong></p>
                <h5>${{ number_format($totalEarnings, 2) }}</h5>
            </div>
        </div>
        <div class="d-flex justify-content-between mt-3">
            <a href="/investnow" class="btn " style="color:white;background:#232368;font-weight:600;border:none;">Invest More</a>
            <a href="/mywithdrawal" class="btn" style="color:white;background:#ff4136;font-weight:600;border:none;">Withdraw Now</a>
        </div>
    </div>
</div>


        <div class="row">
            @foreach ($investments as $investment)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-lg h-100 rounded">
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary">
                                {{ ucfirst(str_replace('-', ' ', $investment->investment_plan)) }}
                            </h5>
                            <p class="card-text">
                                <strong>Amount:</strong> ${{ number_format($investment->amount, 2) }}
                            </p>
                            <p class="card-text">
                                <strong>Daily Earnings:</strong> ${{ number_format($investment->earnings, 2) }}
                            </p>
                            <p class="card-text">
                                <small class="text-muted">Invested on: {{ $investment->created_at->format('M d, Y') }}</small>
                            </p>
                        </div>
                        <div class="card-footer text-center bg-white">
                            <button class="btn btn-sm" style="color:white;background:#ff4136;font-weight:600;border:none;">View Details</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
