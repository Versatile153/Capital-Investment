<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Investment;

class InvestmentController extends Controller
{
    // Display the investment form
    public function create()
    {
        return view('investments.create'); // Ensure you have a corresponding Blade file
    }

    // Store a new investment
   public function store(Request $request)
{
    $request->validate([
        'investmentPlan' => 'required|string',
        'amount' => 'required|numeric|min:1',
    ]);

    // Fetch the sum of the user's approved deposits
    $user = auth()->user();
    $approvedDeposits = $user->approvedDeposits()->sum('amount'); // Adjust this to match your database schema

    if ($approvedDeposits < $request->amount) {
        // Return an error if funds are insufficient
        return redirect()->back()->with('error', 'Insufficient funds in your approved deposits to make this investment.');
    }

    // Deduct the investment amount from the user's approved deposits
    $remainingBalance = $approvedDeposits - $request->amount;
    $user->approvedDeposits()->update(['amount' => $remainingBalance]); // Update the balance

    // Create the investment record
    Investment::create([
        'user_id' => $user->id,
        'investment_plan' => $request->investmentPlan,
        'amount' => $request->amount,
        'earnings' => 0,
    ]);

    return redirect()->back()->with('success', 'Investment successfully created!');
}


    // List all investments for the authenticated user
    public function index()
    {
        $investments = Investment::where('user_id', auth()->id())->get();

        return view('investments', compact('investments'));
    }
    
    
   public function my()
{
    // Get the investments of the logged-in user
    $investments = Investment::where('user_id', auth()->id())->get();

    // Count the number of investments
    $investmentCount = $investments->count();

    // Sum the earnings from the investments
    $totalEarnings = $investments->sum('earnings');

    // Pass the data to the view
    return view('mywallets', compact('investments', 'investmentCount', 'totalEarnings'));
}






public function fetchLatestEarnings()
{
    // Eager load the user relationship and fetch all earnings
    $allEarnings =  DB::table('alerts')
        ->where('earnings', '>', 0) // Exclude records where earnings are zero or less
        ->inRandomOrder() // Randomize the order
        ->get(['name', 'country', 'earnings', 'plans', 'created_at']); // Fetch specific columns



    return response()->json($allEarnings);
}


}
