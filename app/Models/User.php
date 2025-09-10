<?php

namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'referral_code', // Added for referral code generation
        'referred_by',
        'google_id',
           'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Automatically generate a referral code when creating a user.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $user->referral_code = self::generateUniqueReferralCode();
        });
    }

    /**
     * Generate a unique referral code.
     *
     * @return string
     */
    public static function generateUniqueReferralCode()
    {
        do {
            $code = strtoupper(bin2hex(random_bytes(4))); // Generate an 8-character code
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Get the user who referred this user.
     */
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * Get the users referred by this user.
     */
    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }
    /**
 * Generate the referral link for the user.
 *
 * @return string
 */
public function getReferralLink()
{
    return url('/register') . '?referral_code=' . $this->referral_code;
}

public function deposits()
{
    return $this->hasMany(Deposit::class);
}

public function withdrawals()
{
    return $this->hasMany(Withdrawal::class);
}


public function walletEntries()
{
    return $this->hasMany(Investment::class);
}


    // Add the profile relationship
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
    public function promoCodes()
{
    return $this->hasMany(PromoCode::class, 'promotion_id', 'id');
}





public function payments()
{
    return $this->hasMany(Payment::class);
}


  const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';
    const ROLE_SUPERADMIN = 'superadmin';

    /**
     * Check if user has a specific role.
     *
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }


// In the User model
public function userTreasureHuntProgres()
{
    return $this->hasMany(UserTreasureHuntProgres::class);
}


// In User.php model
public function approvedDeposits()
{
    return $this->hasMany(Deposit::class)->where('status', 'approved');
}


public function kycVerification()
    {
        return $this->hasOne(KycVerification::class);
    }
}
