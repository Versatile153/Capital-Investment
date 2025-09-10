<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FAQRCode\Google2FA;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TwoFactorAuthController extends Controller
{
   public function enableTwoFactor(Request $request)
{
    $user = Auth::user();
    $google2fa = new Google2FA();

    // Generate a secret key for the user
    $user->two_factor_secret = $google2fa->generateSecretKey();
    $user->save();

    // Generate the QR code
    $qrCodeUrl = $google2fa->getQRCodeInline(
        config('app.name'),   // Your app name
        $user->email,         // User’s email
        $user->two_factor_secret
    );

    return view('pages.index', compact('qrCodeUrl','user'));
}


    public function confirmTwoFactor(Request $request)
    {
        $request->validate([
            '2fa_code' => 'required|string|size:6',  // 6 digits for Google 2FA
        ]);

        $user = Auth::user();
        $google2fa = new Google2FA();

        // Verify the user input with the stored secret
        $valid = $google2fa->verifyKey($user->two_factor_secret, $request->input('2fa_code'));

        if ($valid) {
            $user->two_factor_enabled = true;
            $user->save();

            return redirect()->back()->with('success', 'Two-factor authentication enabled.');
        } else {
            return redirect()->back()->with('error', 'Invalid 2FA code.');
        }
    }

    public function disableTwoFactor(Request $request)
    {
        $user = Auth::user();
        $user->two_factor_secret = null;
        $user->two_factor_enabled = false;
        $user->save();

        return redirect()->back()->with('success', 'Two-factor authentication disabled.');
    }

    public function fa()
    {
        return view('pages.fa');
    }
}
