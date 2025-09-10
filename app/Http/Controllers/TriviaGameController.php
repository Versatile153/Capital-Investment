<?php

namespace App\Http\Controllers;

use App\Models\TriviaGame;
use App\Models\User;
use App\Models\Question;
use Illuminate\Http\Request;

class TriviaGameController extends Controller
{
    // Show trivia game form with questions
    public function showForm()
    {
        $questions = Question::inRandomOrder()->take(3)->get();

    // Ensure all options are arrays
    $questions->each(function ($question) {
        if (!is_array($question->options)) {
            $question->options = json_decode($question->options, true);
        }
    });

    return view('pages.trivia', compact('questions'));
    }
    
    
    
    
     public function showspins()
    {
       

    return view('games.spins');
    }
    
    
    
    
    
    
    
    
    public function playGame(Request $request)
{
    // Get the authenticated user
    $user = auth()->user();

    // Check if the user has enough balance (N500 for the game) from approved deposits
    $approvedBalance = $user->deposits()->where('status', 'approved')->sum('amount');

    // If there is insufficient balance in the deposits, check the wallet
    if ($approvedBalance < 200) {
        // Get the total wallet balance by summing winning amounts (assuming 'wallet' is the related model for the user's wallet)
        $walletBalance = $user->walletEntries()->sum('winning_amount');  // Adjust according to your wallet model

        if ($walletBalance < 200) {
            return back()->withErrors('Insufficient funds to play the game.');
        }

        // Deduct N500 from the wallet if deposit balance is insufficient
        $user->walletEntries()->create([
            'winning_amount' => -200, // Deduct N500 from wallet
        ]);
    } else {
        // Create a new deposit to deduct N200 (assuming the game entry fee)
        $deposit = $user->deposits()->create([
            'amount' => -200, // Deduct N500
            'payment_method' => 'bank_transfer', // Example payment method
            'status' => 'pending', // Set status as 'pending'
        ]);

        // Set the status to 'approved' after creating the deposit
        $deposit->status = 'approved';
        $deposit->save();
    }

    // Update the status of all pending deposits to 'approved'
  $user->deposits()->where('status', 'pending')->where('amount', '<', 0)->update(['status' => 'approved']);


    // Validate that answers are provided
    $validated = $request->validate([
        'answers' => 'required|array|min:1', // Ensure at least one answer is submitted
        'answers.*' => 'required|string',    // Ensure each answer is a string
    ], [
        'answers.required' => 'You need to answer at least one question to play the game.',
        'answers.min' => 'You need to answer at least one question to play the game.',
    ]);

    // Store the game data in the TriviaGame model
    $game = TriviaGame::create([
        'user_id' => $user->id,
        'game_type' => 'Trivia', // Game type
        'stake_amount' => 200,   // Entry fee
        'winning_amount' => 0,   // Initialize winning amount to 0
    ]);

    // Retrieve the questions for the game
    $questions = Question::all();  // Assuming you're fetching all questions for the trivia game

    // Initialize correct answers count
    $correctAnswers = 0;
    $totalWinningAmount = 0;

    // Loop through the user's answers and calculate the number of correct answers
    foreach ($validated['answers'] as $questionId => $userAnswer) {
        $question = $questions->firstWhere('id', $questionId);  // Get the question by ID

        // Check if the user's answer is correct
        if ($question && $question->answer === $userAnswer) {
            $correctAnswers++;  // Increment correct answers count
            $totalWinningAmount += 200;  // Add reward (e.g., N100 per correct answer)
        }
    }

    // If all answers are correct, set the total winning amount to 1000
    if ($correctAnswers === $questions->count()) {
        $totalWinningAmount = 1200;  // Win N1000 if all answers are correct
    }

    // Update the game record with the correct answers count and winning amount
    $game->correct_answers_count = $correctAnswers;
    $game->winning_amount = $totalWinningAmount;  // Set the total winning amount
    $game->save();

    // If the user wins, add the winning amount to their wallet
    if ($totalWinningAmount > 0) {
        // Credit the user's wallet with the winning amount
        $user->walletEntries()->create([  // Assuming wallet is a related model for storing the user's winnings
            'winning_amount' => $totalWinningAmount,
        ]);
    }

    // Redirect to the game result page with the game ID and the correct answers count
    return redirect()->route('triviaGame.result', ['game' => $game->id])
                     ->with('correctAnswers', $correctAnswers)
                     ->with('totalWinningAmount', $totalWinningAmount);  // Optionally pass the winning amount
}

private function evaluateAnswers($answers, $game)
{
    $totalWinningAmount = 0;
    $correctAnswers = 0;

    // Loop through each answer and compare it with the correct answer from the Question model
    foreach ($answers as $questionId => $answer) {
        $question = Question::findOrFail($questionId);
        if ($answer == $question->answer) {
            $correctAnswers++;
            $totalWinningAmount += 200; // Example: 100 per correct answer
        }
    }

    return [
        'winningAmount' => $totalWinningAmount,
        'correctAnswers' => $correctAnswers,
    ];
}
public function showResult($gameId)
{
    // Retrieve the game record
    $game = TriviaGame::findOrFail($gameId);

    // Fetch the total number of correct answers (from the `correct_answers_count` field)
    $correctAnswers = $game->correct_answers_count;

    // If no answers are correct (correct_answers_count is 0 or null)
    if ($correctAnswers === null || $correctAnswers === 0) {
        return redirect()->route('triviaGame.form')
                         ->with('error', 'No correct answers were submitted for this game.');
    }

    // Calculate the prize based on the number of correct answers
    $totalPrize = $correctAnswers * 200; // Adjust prize per correct answer as needed

    // Update the game record with the winning amount
    $game->winning_amount = $totalPrize;
    $game->save();

    // Pass the game, correct answers, and total prize to the view
    return view('pages.triviaresult', [
        'game' => $game,
        'correctAnswers' => $correctAnswers,
        'totalPrize' => $totalPrize,
    ]);
}



}
