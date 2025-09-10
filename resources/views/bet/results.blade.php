@extends('layouts.app1')

@section('content')
    <div class="container">
        @if(session('message'))
            <div class="alert alert-success">
                <strong>{{ session('message') }}</strong>
            </div>
        @endif

        <h1 class="text-center mb-5">Match Results</h1>

        @if($match)
            <div class="card">
                <div class="card-header">
                    <h5>Match: {{ $match->team_1 }} vs {{ $match->team_2 }}</h5>
                </div>
                <div class="card-body">
                    <p><strong>Status:</strong> {{ $match->status }}</p>
                    <p><strong>Outcome:</strong> {{ $match->outcome ?? 'Pending' }}</p>
                    <p><strong>Match Time:</strong> {{ $match->match_time }}</p>

                    <h4>Bets Processed: {{ $bets_processed }}</h4>

                    <h5>Bets:</h5>
                    @if($bets->count() > 0)
                        <ul class="list-group">
                            @foreach($bets as $bet)
                                <li class="list-group-item">
                                    <strong>User ID:</strong> {{ $bet->user_id }} |
                                    <strong>Bet Type:</strong> {{ ucfirst($bet->bet_type) }} |
                                    <strong>Amount:</strong> ${{ number_format($bet->amount, 2) }} |
                                    <strong>Odds:</strong> {{ $bet->odds }} |
                                    <strong>Status:</strong> {{ ucfirst($bet->status) }} |
                                    <strong>Payout:</strong> ${{ number_format($bet->payout ?? 0, 2) }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>No bets placed for this match.</p>
                    @endif
                </div>
            </div>
        @else
            <p>No match found.</p>
        @endif
    </div>
@endsection
