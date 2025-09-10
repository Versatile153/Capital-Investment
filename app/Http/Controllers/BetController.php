<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bet;
use Auth;

class BetController extends Controller
{
    public function index()
    {
        // Fetch games (mock data for this example)
        $matches = [
            ['id' => 1, 'team1' => 'Team A', 'team2' => 'Team B', 'league' => 'League 1'],
            ['id' => 2, 'team1' => 'Team C', 'team2' => 'Team D', 'league' => 'League 1'],
            // Add more matches as needed
        ];

        return view('bet', compact('matches'));
    }

    public function placeBet(Request $request)
    {
        $request->validate([
            'match_id' => 'required',
            'team_bet' => 'required',
            'bet_amount' => 'required|numeric|min:0.01',
        ]);

        $bet = new Bet();
        $bet->user_id = Auth::id();
        $bet->match_id = $request->match_id;
        $bet->team_bet = $request->team_bet;
        $bet->bet_amount = $request->bet_amount;
        $bet->save();

        return redirect()->back()->with('success', 'Bet placed successfully!');
    }
}
