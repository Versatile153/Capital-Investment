<?php
// app/Http/Controllers/BettingController.php
namespace App\Http\Controllers;

use App\Models\Bet;
use App\Models\Matchbet;
use App\Models\Sport;
use App\Models\Odd;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BettingController extends Controller
{
   public function index()
{
    $sports = Sport::with('matchBets.odd')->get(); // Ensure matchBets and odds are loaded
    return view('bet.index', compact('sports'));
}

public function results($match_id)
{
    // Find the match by ID
    $match = Matchbet::find($match_id);

    // Check if the match exists
    if (!$match) {
        return redirect()->route('betting.index')->with('error', 'Match not found');
    }

    // Retrieve the bets for this match
    $bets = $match->bets;

    // Count the number of processed bets
    $betsProcessed = $bets->count();

    // Pass the data to the view
    return view('bet.results', [
        'message' => 'Match processed successfully',
        'match' => $match,
        'bets_processed' => $betsProcessed,
        'bets' => $bets
    ]);
}


    public function placeBet(Request $request)
    {
       
        $bet = new Bet();
        $bet->user_id = Auth::id();
        $bet->match_id = $request->match_id;
        $bet->bet_type = $request->bet_type;
        $bet->amount = $request->amount;
        $bet->odds = $request->odds;
        $bet->status = 'pending';
        $bet->save();

        // Deduct user balance (implement this logic as needed)
        // Record transaction
        $transaction = new Transaction();
        $transaction->user_id = Auth::id();
        $transaction->transaction_type = 'betting';
        $transaction->amount = $request->amount;
        $transaction->save();

        return redirect()->route('betting.index');
    }


public function viewBets()
{
    $matches = Matchbet::with('bets')->get(); // Fetch matches and related bets
    return view('bet.adminbet', compact('matches'));
}

   public function processBets($match_id)
{
    // Find the match using the ID
    $match = Matchbet::find($match_id);

    if (!$match) {
        return response()->json(['error' => 'Match not found'], 404);
    }

    // Simulate the match outcome (randomly choosing the result)
    $possibleOutcomes = ['home_win', 'away_win', 'draw'];
    $outcome = $possibleOutcomes[array_rand($possibleOutcomes)];

    // Update the match's status and outcome
    $match->status = 'completed';
    $match->outcome = $outcome; // Assuming the 'outcome' column exists in the matchbets table
    $match->save();

    // Process all bets placed on the match
    $bets = $match->bets; // Assuming a 'bets' relationship is defined on Matchbet

    foreach ($bets as $bet) {
        // Check if the user's bet matches the simulated outcome
        if ($bet->bet_type === $outcome) {
            // Winning bet: calculate and update the payout
            $bet->status = 'won';
            $bet->payout = $bet->amount * $bet->odds;
        } else {
            // Losing bet
            $bet->status = 'lost';
            $bet->payout = 0;
        }
        $bet->save();
    }
// Assuming match processing logic is done here

// Redirect the user to the 'betting.index' route
return redirect()->route('bet.results', ['match_id' => $match->id])->with([
    'message' => 'Match processed successfully',
    'match' => $match,
    'bets_processed' => $bets->count(),
]);


}

}
