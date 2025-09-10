<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

   protected $fillable = [
    'user_id',
    'full_name',
    'email',
    'phone',
    'address',
    'dob',
    'gender',
    'ethereum_wallet',
    'bitcoin_wallet',
    'usdt_wallet',
    'profile_picture',
];


    // Define the relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


