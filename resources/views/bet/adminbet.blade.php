@extends('layouts.app1')

@section('content')
<style>
    .card {
        border: 1px solid #ddd;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .card-body {
        padding: 20px;
    }

    h3.card-title {
        color: #4CAF50;
        font-size: 1.5rem;
    }

    .list-group-item {
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        margin-bottom: 5px;
    }

    .btn-block {
        background-color: #28a745;
        color: white;
        border: none;
        font-size: 1rem;
    }

    .btn-block:hover {
        background-color: #218838;
    }

    .match-card {
        margin-bottom: 30px;
    }

    .match-card h3 {
        font-size: 1.3rem;
    }

    .match-card p {
        font-size: 0.9rem;
    }
</style>

<div class="container">
    <h1 class="text-center mb-5">Manage Bets and Matches</h1>

    <div class="row">
        @foreach($matches as $match)
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card match-card">
                    <div class="card-body">
                        <h3 class="card-title">{{ $match->team_1 }} vs {{ $match->team_2 }}</h3>
                        <p>Status: <strong>{{ $match->status }}</strong></p>
                        <p>Match Time: <strong>{{ $match->match_time }}</strong></p>
                        <p>Outcome: <strong>{{ $match->outcome ?? 'Pending' }}</strong></p>

                        <h4 class="mt-4">Bets:</h4>
                        @if($match->bets->count() > 0)
                            <ul class="list-group">
                                @foreach($match->bets as $bet)
                                    <li class="list-group-item">
                                        <strong>User ID:</strong> {{ $bet->user_id }} |
                                        <strong>Bet Type:</strong> {{ ucfirst($bet->bet_type) }} |
                                        <strong>Amount:</strong> ${{ number_format($bet->amount, 2) }} |
                                        <strong>Odds:</strong> {{ $bet->odds }} |
                                        <strong>Status:</strong> {{ ucfirst($bet->status) }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p>No bets placed for this match.</p>
                        @endif

                        @if($match->status !== 'completed')
                            <form action="{{ route('admin.matches.process', $match->id) }}" method="POST" class="mt-4">
                                @csrf
                                <button class="btn btn-success btn-block">Process Match</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
