<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\PromoCode;
use App\Models\User;

class PromotionCodeController extends Controller
{
  
    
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
        'promo_code' => 'required|exists:promo_codes,id',
    ]);

    $userId = $request->user_id;
    $promoCodeId = $request->promo_code;

    // Check if the promo code is already assigned to the user
    $alreadyAssigned = \DB::table('user_promotions')
        ->where('user_id', $userId)
        ->where('promotion_id', $promoCodeId)
        ->exists();

    if ($alreadyAssigned) {
        return redirect()->back()->with('error', 'Promo code already assigned to the user.');
    }

    // Assign the promo code to the user in the user_promotions table
    \DB::table('user_promotions')->insert([
        'user_id' => $userId,
        'promotion_id' => $promoCodeId,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Promo code successfully assigned.');
}







 public function activate(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $promoCode = PromoCode::where('code', $request->code)
            ->where('status', 'active')
            ->first();

        if (!$promoCode) {
            return redirect()->back()->with('error', 'Invalid or expired promo code.');
        }

        // Mark the promo code as used
        $promoCode->update(['status' => 'used']);

        return redirect()->back()->with('success', 'Promo code activated successfully!');
    }




}
