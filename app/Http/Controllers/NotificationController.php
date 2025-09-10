<?php

namespace App\Http\Controllers;


use App\Models\Promotion;
use App\Models\PromoCode;
use App\Models\User;
use App\Models\UserSpin;
use App\Models\Wallet;
use App\Models\Deposit;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function sendNotificationToAll()
    {
        $users = User::all(); // Fetch all users
        $message = "This is a real-time notification for all users."; // Customize your message

        foreach ($users as $user) {
            $user->notify(new RealTimeNotification($message));
        }

        return response()->json(['status' => 'Notifications sent successfully.']);
    }
    
    
    
    
   public function play(Request $request)
{
    $user = auth()->user();
    $stakeAmount = 1000; // Fixed stake amount

    // Check the sum of deposit balances
    $totalApprovedDeposits = Deposit::where('user_id', $user->id)
        ->where('status', 'approved')
        ->sum('amount'); // Sum of all approved deposits

    // Check the sum of wallet balances
    $totalWalletBalance = Wallet::where('user_id', $user->id)
        ->sum('winning_amount'); // Sum of all wallet winnings

    // Check if deposits or wallet balance is sufficient
    if ($totalApprovedDeposits >= 1000) {
        // Deduct from deposits only
        $this->deductStakeFromDeposits($user->id, $stakeAmount);
    } elseif ($totalWalletBalance >= 1000) {
        // Deduct from wallets only
        $this->deductStakeFromWallets($user->id, $stakeAmount);
    } else {
        // Insufficient balance in both deposits and wallets
        if ($totalApprovedDeposits < 1000) {
            session()->flash('error', 'Your deposit balance is insufficient. You need a minimum of ₦1000 in deposits.');
        }
        if ($totalWalletBalance < 1000) {
            session()->flash('error', 'Your wallet balance is insufficient. You need a minimum of ₦1000 in your wallet.');
        }

        return back()->with('error', 'Insufficient balance. Deposit or wallet balance must individually be greater than ₦1000.');
    }

    // Logic for spinning and determining outcome
    $spinOutcome = $this->performSpin();

    // Save spin details and handle outcome
    $spinDetails = [
        'stake_amount' => $stakeAmount,
        'winning_amount' => $spinOutcome['amount'],
        'spin_outcome' => $spinOutcome['spin_details'],
    ];

    $this->creditUserWinnings($user->id, $spinOutcome['amount'], $spinOutcome['spin_details']);
    session()->put('spin_details', $spinDetails);

    if ($spinOutcome['win']) {
        return back()->with('success', 'Congratulations! You won ₦' . number_format($spinOutcome['amount'], 2) . '!');
    }

    return back()->with('info', 'Better luck next time!');
}

private function deductStakeFromDeposits($userId, $amount)
{
    $remaining = $amount;

    // Deduct from approved deposits
    $approvedDeposits = Deposit::where('user_id', $userId)
        ->where('status', 'approved')
        ->orderBy('created_at', 'asc')
        ->get();

    foreach ($approvedDeposits as $deposit) {
        if ($deposit->amount >= $remaining) {
            $deposit->amount -= $remaining;
            $deposit->save();
            return; // Fully deducted, exit the function
        } else {
            $remaining -= $deposit->amount;
            $deposit->amount = 0;
            $deposit->save();
        }
    }
}

private function deductStakeFromWallets($userId, $amount)
{
    $remaining = $amount;

    // Deduct from wallets
    $wallets = Wallet::where('user_id', $userId)
        ->orderBy('created_at', 'asc')
        ->get();

    foreach ($wallets as $wallet) {
        if ($wallet->winning_amount >= $remaining) {
            $wallet->winning_amount -= $remaining;
            $wallet->save();
            return; // Fully deducted, exit the function
        } else {
            $remaining -= $wallet->winning_amount;
            $wallet->winning_amount = 0;
            $wallet->save();
        }
    }
}

   private function performSpin()
{
    $randomChance = rand(1, 100); // Random number between 1 and 100

    if ($randomChance <= 90) {
        // 90% probability for winnings between 100 and 499
        $amount = rand(100, 499);
    } else {
        // 10% probability for winnings between 500 and 700
        $amount = rand(500, 700);
    }

    $spinNumber = rand(1, 100); // Random spin number for identification
    $win = $amount > 0; // Determine if the spin is a win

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
            'spin_details' => $spinDetails,
        ]);
    }
}
