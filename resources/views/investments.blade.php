@extends('layouts.app1')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center">My Investments</h2> <!-- Centered the title -->

    @if ($investments->isEmpty())
        <div class="alert alert-info text-center">
            <p>No investments yet. Start investing to see them here!</p>
        </div>
    @else
        <div class="row">
            @foreach ($investments as $investment)
                <div class="col-md-4 mb-4">
                    <div class="card shadow h-100 border-0"> <!-- Removed borders and added shadow -->
                        <div class="card-body text-center"> <!-- Centered text inside the card body -->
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
                        <div class="card-footer text-center bg-white border-0">
                            <button class="btn btn-sm" style="color:white;background:#ff4136;font-weight:600;border:none;">View Details</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
