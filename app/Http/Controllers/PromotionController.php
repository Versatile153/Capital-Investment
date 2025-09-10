<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\PromoCode;
use App\Models\User;
use App\Models\UserSpin;
use App\Models\Wallet;
use App\Models\Deposit;
use Illuminate\Http\Request;


class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::with('promoCodes')->get();
        return view('pages.promo', compact('promotions'));
    }
    
     public function handlelevel3()
    {
        $user = auth()->user();
         $totalWinnings = Wallet::where('user_id', $user->id)->sum('winning_amount');
         $approvedDeposits = $user->deposits()->where('status', 'approved')->sum('amount');
       return view('pages.level3', compact(
        
        'approvedDeposits',
            'totalWinnings'
    ));
       
    }

    public function activatePromoCode(Request $request)
    {
        $promoCode = PromoCode::where('code', $request->input('promo_code'))->first();

        if (!$promoCode || $promoCode->status != 'active') {
            return back()->withErrors(['promo_code' => 'Invalid or expired promo code.']);
        }

        // Activate promo logic here

        return back()->with('success', 'Promo code activated!');
    }
    
    public function showAssignPromoForm()
    {
        $users = User::all(); // Fetch all users
        $promoCodes = PromoCode::all(); // Fetch all promo codes

        return view('pages.code', compact('users', 'promoCodes'));
    }

    public function assignPromoCode(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'promo_code_id' => 'required|exists:promo_codes,id',
        ]);

        $userId = $request->user_id;
        $promoCodeId = $request->promo_code_id;

        // Check if the promo code is already assigned to the user
        $alreadyAssigned = \DB::table('user_promo_codes')
            ->where('user_id', $userId)
            ->where('promo_code_id', $promoCodeId)
            ->exists();

        if ($alreadyAssigned) {
            return redirect()->back()->with('error', 'Promo code already assigned to the user.');
        }

        // Assign the promo code
        \DB::table('user_promo_codes')->insert([
            'user_id' => $userId,
            'promo_code_id' => $promoCodeId,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Promo code successfully assigned.');
    }
    
    
   public function play(Request $request)
{
    $user = auth()->user();
    $stakeAmount = 2000; // Fixed stake amount

    // Check the sum of deposit balances
    $totalApprovedDeposits = Deposit::where('user_id', $user->id)
        ->where('status', 'approved')
        ->sum('amount'); // Sum of all approved deposits

    // Check the sum of wallet balances
    $totalWalletBalance = Wallet::where('user_id', $user->id)
        ->sum('winning_amount'); // Sum of all wallet winnings

    // Check if deposits or wallet balance is sufficient
    if ($totalApprovedDeposits >= 2000) {
        // Deduct from deposits only
        $this->deductStakeFromDeposits($user->id, $stakeAmount);
    } elseif ($totalWalletBalance >= 2000) {
        // Deduct from wallets only
        $this->deductStakeFromWallets($user->id, $stakeAmount);
    } else {
        // Insufficient balance in both deposits and wallets
        if ($totalApprovedDeposits < 2000) {
            session()->flash('error', 'Your deposit balance is insufficient. You need a minimum of ₦1000 in deposits.');
        }
        if ($totalWalletBalance < 1000) {
            session()->flash('error', 'Your wallet balance is insufficient. You need a minimum of ₦2000 in your wallet.');
        }

        return back()->with('error', 'Insufficient balance. Deposit or wallet balance must individually be greater than ₦2000.');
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
