<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Betting Interface</title>
</head>
<body>
    <h1>Available Matches</h1>
    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <form action="{{ route('bets.place') }}" method="POST">
        @csrf
        <div>
            <select name="match_id" required>
                <option value="">Select a match</option>
                @foreach($matches as $match)
                    <option value="{{ $match['id'] }}">{{ $match['team1'] }} vs {{ $match['team2'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="team_bet">Bet on:</label>
            <input type="text" name="team_bet" required placeholder="Enter team name">
        </div>
        <div>
            <label for="bet_amount">Bet Amount:</label>
            <input type="number" name="bet_amount" required step="0.01" placeholder="Enter amount">
        </div>
        <button type="submit">Place Bet</button>
    </form>
</body>
</html>
