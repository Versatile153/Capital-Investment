<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'winning_amount'];

    /**
     * Get the user that owns the wallet entry.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
