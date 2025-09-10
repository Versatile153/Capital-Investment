<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;
use App\Models\Investment;
use App\Models\Deposit;

class TransferController extends Controller
{
    
    
    
    
public function transferwallet()
    {
          return view('payments.transfer');
    }
   public function transfer(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    $user = Auth::user();
    $amount = $request->input('amount');

    // Sum all wallet balances for the user
    $totalWalletBalance = Investment::where('user_id', $user->id)->sum('earnings');

    if ($totalWalletBalance <= 1000 || $totalWalletBalance - $amount < 1000) {
        return redirect()->back()->with('error', 'Insufficient balance. You must maintain a minimum balance of 1000 after transfer.');
    }

    if ($amount > $totalWalletBalance - 1000) {
        return redirect()->back()->with('error', 'You can only transfer up to ' . ($totalWalletBalance - 1000) . ' to maintain the required balance.');
    }

    // Deduct recursively from the wallets
    $remainingAmount = $amount;
    $wallets = Wallet::where('user_id', $user->id)->orderBy('id')->get();

    foreach ($wallets as $wallet) {
        if ($remainingAmount <= 0) {
            break;
        }

        if ($wallet->winning_amount >= $remainingAmount) {
            $wallet->winning_amount -= $remainingAmount;
            $wallet->save();
            $remainingAmount = 0;
        } else {
            $remainingAmount -= $wallet->winning_amount;
            $wallet->winning_amount = 0;
            $wallet->save();
        }
    }

    // Update the deposit
    $deposit = Deposit::firstOrCreate(['user_id' => $user->id]);
    $newAmount = $deposit->amount + $amount; // Calculate new amount
    $deposit->amount = $newAmount;
    $deposit->status = 'approved'; // Approve the new amount alone
    $deposit->save();
    return redirect()->back()->with('success', 'Transfer completed successfully.');
}


}

