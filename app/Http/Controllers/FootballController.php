<?php

namespace App\Http\Controllers;


use App\Models\FooballQuiz;
use App\Models\User;
use App\Models\FootballAnswer;
use Illuminate\Http\Request;

class FootballController extends Controller
{
    
         public function showForm()
    {
        $questions = FooballQuiz::inRandomOrder()->take(3)->get();

    // Ensure all options are arrays
    $questions->each(function ($question) {
        if (!is_array($question->options)) {
            $question->options = json_decode($question->options, true);
        }
    });

    return view('football.index', compact('questions'));
    }
    
    public function playGamemath(Request $request)
{
    // Get the authenticated user
    $user = auth()->user();

    // Check if the user has enough balance (N200 for the game) from approved deposits
    $approvedBalance = $user->deposits()->where('status', 'approved')->sum('amount');

    if ($approvedBalance < 200) {
        // Get wallet balance if deposits are insufficient
        $walletBalance = $user->walletEntries()->sum('winning_amount');

        if ($walletBalance < 200) {
            return back()->withErrors('Insufficient funds to play the game.');
        }

        // Deduct N200 from wallet
        $user->walletEntries()->create([
            'winning_amount' => -200, // Deduct N200
        ]);
    } else {
        // Create a new deposit with the game stake
        $deposit = $user->deposits()->create([
            'amount' => -200, // Deduct N200
            'payment_method' => 'bank_transfer', // Example payment method
            'status' => 'pending', // Set status as 'pending'
        ]);

        // Approve only pending negative deposits
        $user->deposits()
             ->where('status', 'pending')
             ->where('amount', '<', 0)
             ->update(['status' => 'approved']);
    }

    // Validate answers
    $validated = $request->validate([
        'answers' => 'required|array|min:1',
        'answers.*' => 'required|string',
    ], [
        'answers.required' => 'You need to answer at least one question to play the game.',
        'answers.min' => 'You need to answer at least one question to play the game.',
    ]);

    // Create a new game record
    $game = FootballAnswer::create([
        'user_id' => $user->id,
        'game_type' => 'Trivia',
        'stake_amount' => 200,
        'winning_amount' => 0,
    ]);

    // Retrieve all questions
    $questions = FooballQuiz::all();

    // Initialize correct answers count and winnings
    $correctAnswers = 0;
    $totalWinningAmount = 0;

    // Calculate correct answers and winnings
    foreach ($validated['answers'] as $questionId => $userAnswer) {
        $question = $questions->firstWhere('id', $questionId);

        if ($question && $question->answer === $userAnswer) {
            $correctAnswers++;
            $totalWinningAmount += 200; // Reward per correct answer
        }
    }

    // Bonus for all correct answers
    if ($correctAnswers === $questions->count()) {
        $totalWinningAmount = 1200;
    }

    // Update game with results
    $game->correct_answers_count = $correctAnswers;
    $game->winning_amount = $totalWinningAmount;
    $game->save();

    // Credit winnings to user's wallet if applicable
    if ($totalWinningAmount > 0) {
        $user->walletEntries()->create([
            'winning_amount' => $totalWinningAmount,
        ]);
    }

    // Redirect to the game result page
    return redirect()->route('football.result', ['game' => $game->id])
                     ->with('correctAnswers', $correctAnswers)
                     ->with('totalWinningAmount', $totalWinningAmount);
}

private function evaluateAnswers($answers, $game)
{
    $totalWinningAmount = 0;
    $correctAnswers = 0;

    // Loop through each answer and compare it with the correct answer from the Question model
    foreach ($answers as $questionId => $answer) {
        $question = FoolballQuiz::findOrFail($questionId);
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
    $game = FootballAnswer::findOrFail($gameId);

    // Fetch the total number of correct answers (from the `correct_answers_count` field)
    $correctAnswers = $game->correct_answers_count;

    

    // Calculate the prize based on the number of correct answers
    $totalPrize = $correctAnswers * 200; // Adjust prize per correct answer as needed

    // Update the game record with the winning amount
    $game->winning_amount = $totalPrize;
    $game->save();

    // Pass the game, correct answers, and total prize to the view
    return view('football.show', [
        'game' => $game,
        'correctAnswers' => $correctAnswers,
        'totalPrize' => $totalPrize,
    ]);
}
}
