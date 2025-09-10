<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Deposit;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'referral_code' => ['nullable', 'exists:users,referral_code'], // Validate referral code
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
   protected function create(array $data)
{
    // Create the user
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'referral_code' => $this->generateReferralCode(), // Generate referral code for the new user
        'referred_by' => $this->getReferrerId($data['referral_code'] ?? null), // Link referrer if applicable
    ]);

    // Create a deposit record for the user
    Deposit::create([
        'user_id' => $user->id,
        'amount' => 500,
        'payment_method' => 'bank_transfer',
        'receipt' => null,
        'status' => 'approved',
    ]);

    return $user;
}

    /**
     * Generate a unique referral code for a user.
     *
     * @return string
     */
    private function generateReferralCode()
    {
        do {
            $code = strtoupper(bin2hex(random_bytes(4))); // Generate an 8-character unique code
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Get the referrer's ID based on the referral code.
     *
     * @param string|null $referralCode
     * @return int|null
     */
    private function getReferrerId($referralCode)
    {
        if (!$referralCode) {
            return null; // No referrer if referral code is not provided
        }

        // Ensure the referral code exists in the system
        $referrer = User::where('referral_code', $referralCode)->first();
        return $referrer ? $referrer->id : null; // Return referrer's ID or null if invalid
    }
}
