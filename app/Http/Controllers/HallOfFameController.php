<?php

namespace App\Http\Controllers;

use App\Models\HallOfFameGame;
use App\Models\GameQuestion;
use Illuminate\Http\Request;

class HallOfFameController extends Controller
{
    public function index()
    {
        return view('hall_of_fame.index');
    }

public function startGame(Request $request)
{
    // Fetch 3 random questions from the database
    $questions = GameQuestion::inRandomOrder()->limit(3)->get();

    // Return the quiz page with the questions
    return view('hall_of_fame.quiz', compact('questions'));
}

public function submitGame(Request $request)
{
    $user = auth()->user();
    $correctAnswers = 0;

    // Sum deposits and wallet winnings
    $approvedDeposits = $user->deposits()->where('status', 'approved')->sum('amount');
    $winningAmount = $user->wallet ? $user->wallet->winning_amount : 0;

    $totalFunds = $approvedDeposits + $winningAmount;
    $requiredAmount = 200;

    if ($totalFunds < $requiredAmount) {
        return redirect()->back()->with('error', 'Insufficient funds. Please fund your account and try again.');
    }

    if ($approvedDeposits >= $requiredAmount) {
        $user->deposits()->create([
            'amount' => -$requiredAmount,
            'status' => 'pending',
            'payment_method' => 'bank_transfer',
        ]);

        $user->deposits()
            ->where('status', 'pending')
            ->where('amount', '<', 0)
            ->update(['status' => 'approved']);
    } else {
        $remaining = $requiredAmount - $approvedDeposits;

        if ($approvedDeposits > 0) {
            $user->deposits()->create([
                'amount' => -$approvedDeposits,
                'status' => 'deducted',
                'payment_method' => 'bank_transfer',
            ]);
        }

        $user->wallet()->update([
            'winning_amount' => $winningAmount - $remaining,
        ]);
    }

    // Ensure answers are provided
    $answers = $request->input('answers', []); // Default to an empty array if null

    // Validate answers and calculate correct answers
    foreach ($answers as $questionId => $answer) {
        $question = GameQuestion::find($questionId);
        if ($question && $question->correct_answer == $answer) {
            $correctAnswers++;
        }
    }

    // Calculate winnings
    $winnings = $correctAnswers * 400;

    // Save game details to the Hall of Fame table
    $game = HallOfFameGame::create([
        'user_id' => $user->id,
        'is_completed' => true,
        'score' => $correctAnswers,
        'winnings' => $winnings,
    ]);

    // Reward the user: Create a record in the wallet table
    $user->walletEntries()->create([
        'user_id' => $user->id,
        'winning_amount' => $winnings,
    ]);

    // Redirect to the results page with a success message
    return redirect()->route('hall_of_fame.results', ['gameId' => $game->id])
                     ->with('success', "You answered {$correctAnswers} questions correctly and earned {$winnings} Naira!");
}


 public function showResults($gameId)
    {
        // Fetch the game details
        $game = HallOfFameGame::findOrFail($gameId);

        // Pass the game data to the results view
        return view('hall_of_fame.results', compact('game'));
    }

}
