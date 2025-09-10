<?php

namespace App\Http\Controllers;

use App\Models\Jersey;
use App\Models\JerseyQuestion;
use Illuminate\Http\Request;

class JerseyController extends Controller
{
  public function index()
    {
        return view('jersey.index');
    }

public function startGame(Request $request)
{
    // Fetch 3 random questions from the database
    $questions = JerseyQuestion::inRandomOrder()->limit(3)->get();

    // Return the quiz page with the questions
    return view('jersey.quiz', compact('questions'));
}

public function submitGame(Request $request)
{
    $user = auth()->user();
    $correctAnswers = 0;

    // Sum approved deposits and wallet winnings
    $approvedDeposits = $user->deposits()->where('status', 'approved')->sum('amount');
    $winningAmount = $user->wallet ? $user->wallet->winning_amount : 0;

    $totalFunds = $approvedDeposits + $winningAmount;
    $requiredAmount = 200;

    if ($totalFunds < $requiredAmount) {
        return redirect()->back()->with('error', 'Insufficient funds. Please fund your account and try again.');
    }

    if ($approvedDeposits >= $requiredAmount) {
        // Deduct from deposits only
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
        // Deduct partially from deposits and the rest from wallet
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
        $question = JerseyQuestion::find($questionId);
        if ($question && $question->correct_answer == $answer) {
            $correctAnswers++;
        }
    }

    // Calculate winnings
    $winnings = $correctAnswers * 200;

    // Save game details to the Hall of Fame table
    $game = Jersey::create([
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
    return redirect()->route('jersey_of_fame.results', ['gameId' => $game->id])
                     ->with('success', "You answered {$correctAnswers} questions correctly and earned {$winnings} Naira!");
}


 public function showResults($gameId)
    {
        // Fetch the game details
        $game = Jersey::findOrFail($gameId);

        // Pass the game data to the results view
        return view('jersey.results', compact('game'));
    }
}
