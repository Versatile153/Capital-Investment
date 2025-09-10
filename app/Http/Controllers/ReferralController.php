<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Referral;

class ReferralController extends Controller
{
  

// Approve a deposit for a referred user and reward the referrer
public function approveDeposit($userId)
{
    $referral = Referral::where('user_id', $userId)->first();

    if ($referral) {
        // Approve the deposit and reward the referrer
        $depositAmount = 10000; // Example deposit amount
        $earnings = $referral->approveDeposit($depositAmount);

        return response()->json([
            'message' => 'Deposit approved and referrer rewarded successfully.',
            'earnings' => $earnings,
        ]);
    }

    return response()->json(['message' => 'Referral not found.'], 404);
}


}
