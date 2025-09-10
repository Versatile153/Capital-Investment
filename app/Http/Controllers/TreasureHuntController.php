<?php

namespace App\Http\Controllers;

use App\Models\TreasureHunt;
use App\Models\Clue;
use App\Models\UserTreasureHuntProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TreasureHuntController extends Controller
{
    // Display all treasure hunts
    public function index()
    {
        $treasureHunts = TreasureHunt::all(); // Fetch all treasure hunts
        

        return view('treasure-hunt.index', compact('treasureHunts'));
    }

    // Show a specific treasure hunt and the user's progress
   public function show($id)
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please log in to access the treasure hunt.');
    }

    $treasureHunt = TreasureHunt::findOrFail($id);

    // Retrieve user's progress on this treasure hunt
    $userProgress = UserTreasureHuntProgress::where('user_id', Auth::id())
                    ->where('treasure_hunt_id', $id)
                    ->first();

    // If the user hasn't started the treasure hunt yet, create a progress entry
    if (!$userProgress) {
        $userProgress = new UserTreasureHuntProgress();
        $userProgress->user_id = Auth::id();
        $userProgress->treasure_hunt_id = $id;
        $userProgress->current_clue_id = 1; // Start from the first clue
        $userProgress->save();
    }

    $clue = Clue::find($userProgress->current_clue_id);

    return view('treasure-hunt.show', compact('treasureHunt', 'userProgress', 'clue'));
}

    // Solve a clue (check answer and update progress)
    public function solveClue(Request $request, $id)
    {
        // Get the user's progress for the specific treasure hunt
        $userProgress = UserTreasureHuntProgress::firstOrCreate(
            ['user_id' => Auth::id(), 'treasure_hunt_id' => $id],
            ['current_clue_id' => 1] // Start with the first clue if no progress exists
        );

        // Find the current clue based on the user's progress
        $clue = Clue::find($userProgress->current_clue_id);

        // Check if the provided answer is correct
        if (strtolower($request->answer) === strtolower($clue->correct_answer)) {
            // Move to the next clue
            $userProgress->current_clue_id++;
            $userProgress->save();

            // If there are more clues, show the next one; otherwise, show a success message
            $nextClue = Clue::find($userProgress->current_clue_id);
            if ($nextClue) {
                return redirect()->route('treasure-hunt.show', ['id' => $id])->with('success', 'Correct! Here is the next clue.');
            } else {
                return redirect()->route('treasure-hunt.show', ['id' => $id])->with('success', 'Congratulations! You have completed the treasure hunt.');
            }
        }

        return back()->with('error', 'Incorrect answer. Try again!');
    }

public function submitClue(Request $request, $id)
{
    // Validate the input
    $request->validate([
        'answer' => 'required|string',
    ]);

    // Fetch the treasure hunt and user's progress
    $treasureHunt = TreasureHunt::findOrFail($id);
    $userProgress = UserTreasureHuntProgress::where('user_id', auth()->id())
        ->where('treasure_hunt_id', $id)
        ->first();

    // Ensure the user has started the treasure hunt
    if (!$userProgress) {
        return redirect()
            ->route('treasure-hunt.show', ['id' => $id])
            ->with('message', 'You need to start the treasure hunt before submitting clues!');
    }

    // Fetch the current clue
    $currentClue = $userProgress->clue;

    if (!$currentClue) {
        return redirect()
            ->route('treasure-hunt.show', ['id' => $id])
            ->with('message', 'Error retrieving the current clue.');
    }

    // Check if the answer matches
    if (strtolower($request->answer) === strtolower($currentClue->correct_answer)) {
        // Increment clues solved
        $userProgress->clues_solved++;

        // Fetch the next clue based on the `order` column
        $nextClue = Clue::where('treasure_hunt_id', $id)
            ->where('order', '>', (int) $currentClue->order) // Cast order to integer
            ->orderBy('order', 'asc')
            ->first();

        if ($nextClue) {
            // Update progress to the next clue
            $userProgress->clue_id = $nextClue->id;
            $userProgress->save();

            return redirect()
                ->route('treasure-hunt.show', ['id' => $id])
                ->with('message', 'Correct! Get ready for the next clue.');
        } else {
            // No more clues; mark as completed
            $userProgress->completed = true;
            $userProgress->save();

            return redirect()
                ->route('treasure-hunt.show', ['id' => $id])
                ->with('message', 'Congratulations! You have completed the treasure hunt!');
        }
    }

    // Incorrect answer
    return redirect()
        ->route('treasure-hunt.show', ['id' => $id])
        ->with('message', 'Oops! That answer is incorrect. Try again.');
}

    // Fetch the user's progress as JSON (for AJAX or API purposes)
    public function getProgress($id)
    {
        $userProgress = UserTreasureHuntProgress::where('user_id', Auth::id())
                        ->where('treasure_hunt_id', $id)
                        ->first();

        return response()->json($userProgress);
    }
}
