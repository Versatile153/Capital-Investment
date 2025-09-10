<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            // Find or create user
            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt('google-' . $googleUser->getId()) // Dummy password
                ]
            );

            Auth::login($user);

            return redirect()->route('dashboard'); // Redirect to your desired page
        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['msg' => 'Unable to login using Google. Please try again.']);
        }
    }
}
