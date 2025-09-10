<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    use HasFactory;

    // Specify the table associated with the model (if different from plural form of the model name)
    protected $table = 'referrals';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'user_id', 
        'referrer_id', 
        'deposit_made', 
        'deposit_approved', // Added to track deposit approval
        'earnings', // Added to track the referrer's earnings
    ];

    // Define the relationship with the User model for the referred user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Define the relationship with the User model for the referrer
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    // Optionally, you could add other methods for business logic if needed
}
