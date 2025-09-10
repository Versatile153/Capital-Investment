<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\Referral;
use Illuminate\Support\Facades\Auth;  // Keep this line only
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserSpin;
use App\Models\Wallet;


class ProfileController extends Controller
{
   public function store(Request $request)
{
  $validated = $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email|unique:profiles,email',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'dob' => 'nullable|date',
        'gender' => 'nullable|string',
        'profile_picture' => 'nullable|image|max:2048', // Validate image upload
        'ethereum_wallet' => 'nullable|string|max:255',
        'bitcoin_wallet' => 'nullable|string|max:255',
        'usdt_wallet' => 'nullable|string|max:255',
    ]);

    // Check if user already has a profile
    if (auth()->user()->profile) {
        return back()->with('error', 'You already have a profile.');
    }

    // Handle profile picture upload
    if ($request->hasFile('profile_picture')) {
        $filePath = $request->file('profile_picture')->store('profile_pictures', 'public');
        $validated['profile_picture'] = $filePath;
    }

    // Save profile
    $validated['user_id'] = auth()->id();
    Profile::create($validated);

    return back()->with('success', 'Profile created successfully!');
}

    
    
    
public function showuser()
{
    
    
    $profile = auth()->user()->profile;

    // Check if the profile exists (optional, depending on your application logic)
    if (!$profile) {
        // You can handle this case, for example by redirecting or returning an error message
      return back()->with('status', 'Profile not found');

    }

    // Pass the profile data to the view
    return view('pages.user', compact('profile'));
}



public function profile()
{


    return view('pages.profile');
}

public function notify()
{
    $user = Auth::user();

    // Fetch deposits with status 'approved' or 'pending', ordered by latest first
   $deposits = Deposit::where('user_id', $user->id)
    ->whereIn('status', ['approved', 'pending'])
    ->where('amount', '>', 0)  // Ensure the deposit amount is positive
    ->orderBy('created_at', 'desc') // Order by created_at in descending order
    ->get();


    // Fetch withdrawals with status 'approved' or 'pending', ordered by latest first
    $withdrawals = Withdrawal::where('user_id', $user->id)
        ->whereIn('status', ['approved', 'pending'])
        ->orderBy('created_at', 'desc') // Order by created_at in descending order
        ->get();

    // Fetch referrals for the logged-in user, ordered by latest first
    $referrals = Referral::where('referrer_id', $user->id)
        ->orderBy('created_at', 'desc') // Order by created_at in descending order
        ->get();

    return view('pages.notify', compact('deposits', 'withdrawals', 'referrals'));
}










public function activity(Request $request)
{
  $user = Auth::user();



     $chat_totalDeposits_loggedin = Deposit::where('user_id', $user->id)->sum('amount');
    $chat_approvedDeposits_loggedin = Deposit::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
    $chat_pendingDeposits_loggedin = Deposit::where('user_id', $user->id)->where('status', 'pending')->sum('amount');
    
    $chat_totalWithdrawals_loggedin = Withdrawal::where('user_id', $user->id)->sum('amount');
    $chat_approvedWithdrawals_loggedin = Withdrawal::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
    $chat_pendingWithdrawals_loggedin = Withdrawal::where('user_id', $user->id)->where('status', 'pending')->sum('amount');

    $chat_totalWinnings_loggedin = Wallet::where('user_id', $user->id)->sum('winning_amount');
    
    // Prepare the data for chart with '_loggedin' suffix
    $chat_chartData_loggedin = [
        'total_deposits_loggedin' => $chat_totalDeposits_loggedin,
        'approved_deposits_loggedin' => $chat_approvedDeposits_loggedin,
        'pending_deposits_loggedin' => $chat_pendingDeposits_loggedin,
        'total_withdrawals_loggedin' => $chat_totalWithdrawals_loggedin,
        'approved_withdrawals_loggedin' => $chat_approvedWithdrawals_loggedin,
        'pending_withdrawals_loggedin' => $chat_pendingWithdrawals_loggedin,
        'total_winnings_loggedin' => $chat_totalWinnings_loggedin,
    ];
     
     
    // Get the filter values (if any)
    $transactionType = $request->input('transaction_type', 'all'); // Default to 'all'
    $dateRange = $request->input('date_range', null);

    // Start the query for all transactions
    $transactions = collect();

    if ($transactionType == 'deposit' || $transactionType == 'all') {
        $deposits = Deposit::where('user_id', $user->id)->where('amount', '>', 0);  // Only positive amounts
    if ($dateRange) {
        $deposits->whereDate('created_at', '>=', $dateRange);
    
        }
        $deposits = $deposits->get();
        $transactions = $transactions->merge($deposits);
    }

    if ($transactionType == 'withdrawal' || $transactionType == 'all') {
        $withdrawals = Withdrawal::where('user_id', $user->id);
        if ($dateRange) {
            $withdrawals->whereDate('created_at', '>=', $dateRange);
        }
        $withdrawals = $withdrawals->get();
        $transactions = $transactions->merge($withdrawals);
    }

    if ($transactionType == 'referral' || $transactionType == 'all') {
        $referrals = Referral::where('referrer_id', $user->id);
        if ($dateRange) {
            $referrals->whereDate('created_at', '>=', $dateRange);
        }
        $referrals = $referrals->get();
        $transactions = $transactions->merge($referrals);
    }

    // Order all transactions by created_at (latest first)
    $transactions = $transactions->sortByDesc('created_at');

    // Pass the transactions to the view
    return view('pages.activity', compact('transactions','chat_chartData_loggedin'));  
   
}




public function leader()
{
   $leadingDeposits = Deposit::where('status', 'approved') // Filter for approved deposits
    ->where('amount', '>', 0) // Ensure only positive deposits are fetched
    ->with('user') // Eager load the related user
    ->orderBy('amount', 'desc') // Sort by deposit amount in descending order
    ->take(10) // Get the top 10 deposits
    ->get();


    return view('pages.leader', compact('leadingDeposits'));
}

public function password()
{
    

    return view('pages.password');
}

public function updatepwd(Request $request)
    {
        // Validate the request
        
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Check if the current password matches
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        // Update the password
        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Redirect back with a success message
        return back()->with('success', 'Your password has been updated successfully.');
    }





public function update(Request $request)
{
    // Retrieve the currently authenticated user
    $user = auth()->user();

    if (!$user) {
        // Handle the case where no user is authenticated
        return redirect()->route('login')->with('error', 'Please log in to update your profile.');
    }

    // Retrieve the user's profile (assuming a one-to-one relationship exists)
    $profile = $user->profile; // Adjust this line based on your relationship setup

    if (!$profile) {
        // Handle the case where the profile does not exist
        return redirect()->route('home')->with('error', 'Profile not found.');
    }

    // Validate the request data
    $validated = $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'dob' => 'nullable|date',
        'gender' => 'nullable|string',
        'profile_picture' => 'nullable|image|max:2048', // Validate image upload
        'ethereum_wallet' => 'nullable|string|max:255',
        'bitcoin_wallet' => 'nullable|string|max:255',
        'usdt_wallet' => 'nullable|string|max:255',
    ]);


    // Update profile fields
    $profile->update([
        'full_name' => $request->input('full_name'),
        'phone' => $request->input('phone'),
        'address' => $request->input('address'),
        'dob' => $request->input('dob'),
        'gender' => $request->input('gender'),
        'ethereum_wallet' => $request->input('ethereum_wallet'),
        'bitcoin_wallet' => $request->input('bitcoin_wallet'),
        'usdt_wallet' => $request->input('usdt_wallet'),
    ]);

    // Handle profile picture upload if present
    if ($request->hasFile('profile_picture')) {
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $profile->profile_picture = $path;
        $profile->save();
    }

    // Redirect with success message
    return redirect()->route('home')->with('success', 'Profile updated successfully!');
}



  public function playspin(Request $request)
{
    $user = auth()->user();
    $stakeAmount = 1000; // Fixed stake amount

    // Deduct the stake amount from the user's deposits and wallets
    $remainingStake = $this->deductFromDepositsAndWallets($user->id, $stakeAmount);

    // If the remaining stake is still greater than 0, return with an error message
    if ($remainingStake > 0) {
        return back()->with('error', 'Insufficient approved balance in both deposits and wallet.');
    }

    // Logic for spinning and determining outcome
    $spinOutcome = $this->performSpin();

    // Save spin details and handle outcome
    $spinDetails = [
        'stake_amount' => $stakeAmount,
        'winning_amount' => $spinOutcome['amount'],
        'spin_outcome' => $spinOutcome['spin_details'],
    ];

    // Save the spin details and outcome in the wallets table
    $this->creditUserWinnings($user->id, $spinOutcome['amount'], $spinOutcome['spin_details']);

    // Store the details in the session
    session()->put('spin_details', $spinDetails);

    // Check if the user won and return an appropriate message
    if ($spinOutcome['win']) {
        return back()->with('success', 'Congratulations! You won ₦' . number_format($spinOutcome['amount'], 2) . '!');
    }

    return back()->with('info', 'Better luck next time!');
}

private function deductFromDepositsAndWallets($userId, $amount)
{
    // Try to deduct from deposits first
    $remaining = $this->deductFromDeposits($userId, $amount);

    if ($remaining == 0) {
        return 0; // Fully deducted from deposits
    }

    // If there is still remaining amount, deduct recursively from the wallet
    return $this->deductFromWallets($userId, $remaining);
}

private function deductFromDeposits($userId, $amount)
{
    $approvedDeposits = Deposit::where('user_id', $userId)
        ->where('status', 'approved')
        ->get();

    $remaining = $amount;

    foreach ($approvedDeposits as $deposit) {
        if ($deposit->amount >= $remaining) {
            $deposit->amount -= $remaining;
            $deposit->save();
            return 0; // Fully deducted from deposit
        } else {
            $remaining -= $deposit->amount;
            $deposit->amount = 0;
            $deposit->save();
        }
    }

    return $remaining; // Return remaining amount if not enough in deposits
}

private function deductFromWallets($userId, $amount)
{
    $wallets = Wallet::where('user_id', $userId)
        ->orderBy('created_at', 'asc') // Order by creation date (oldest first)
        ->get();

    $remaining = $amount;

    foreach ($wallets as $wallet) {
        if ($wallet->winning_amount >= $remaining) {
            $wallet->winning_amount -= $remaining;
            $wallet->save();
            return 0; // Fully deducted from wallet
        } else {
            $remaining -= $wallet->winning_amount;
            $wallet->winning_amount = 0;
            $wallet->save();
        }
    }

    return $remaining; // Return remaining amount if not enough in wallets
}

private function performSpin()
{
    // Generate a random number between 1 and 100 to determine the winning bracket
    $randomChance = rand(1, 100);

    // Determine the winning amount based on the probabilities
    if ($randomChance <= 80) {
        // 80% chance to win less than 500
        $amount = rand(100, 499); // Random win amount between 100 and 499
    } elseif ($randomChance <= 95) {
        // 15% chance to win between 700 and 999
        $amount = rand(700, 999); // Random win amount between 700 and 999
    } else {
        // 5% chance to win exactly 1000
        $amount = 1000;
    }

    // Random spin number for spin details
    $spinNumber = rand(1, 100); 

    // Determine if it is a win or lose
    $win = $amount > 0;

    return [
        'win' => $win,
        'amount' => $amount,
        'spin_details' => json_encode([
            'spin_number' => $spinNumber, 
            'outcome' => $win ? 'Win' : 'Lose',
        ]),
    ];
}

private function creditUserWinnings($userId, $amount, $spinDetails)
{
    Wallet::create([
        'user_id' => $userId,
        'winning_amount' => $amount,
        'spin_details' => $spinDetails, // Save spin details in JSON format
    ]);
}

    public function clearSession()
{
    // Clear the spin details session data
    session()->forget('spin_details');
    
    // Return a JSON response to indicate success
    return response()->json(['status' => 'success']);
}
}

