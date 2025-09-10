<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class GoogleOAuthController extends Controller
{
    // Redirect the user to Google for authentication
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->redirectUrl('https://sure555.com/auth/google/callback') // Make sure this matches exactly with the Google Console
            ->redirect();
    }

    // Handle the Google callback after the user is authenticated
    public function handleGoogleCallback()
    {
        try {
            // Get the authenticated user's data from Google
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Check if the user already exists based on the Google ID
            $user = User::where('google_id', $googleUser->id)->first();

            // If the user doesn't exist, create a new user
            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'password' => bcrypt(uniqid()), // Create a random password
                    'google_id' => $googleUser->id, // Store the Google ID
                    'referral_code' => Str::random(10), // Generate a referral code
                    'referred_by' => $this->getReferrerId(request()->input('referral_code')), // Optional: Link referrer
                ]);
            }

            // Log the user in (whether they are new or already existing)
            Auth::login($user);

            // Redirect to the intended page or dashboard
            return redirect()->intended('/home');

        } catch (\Exception $e) {
            // Handle any exceptions and redirect with an error message
            \Log::error('Google Login Error: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Unable to login with Google. Please try again.');
        }
    }

    // Get the referrer ID if a referral code is provided
    protected function getReferrerId($referralCode = null)
    {
        if ($referralCode) {
            $referrer = User::where('referral_code', $referralCode)->first();
            return $referrer ? $referrer->id : null;
        }
        return null;
    }
}
