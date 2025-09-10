<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class French extends Model
{
    use HasFactory;
    
    
      protected $fillable = [
        'user_id',
        'is_completed',
        'score',
        'winnings'
    ];

 public function user()
    {
        return $this->belongsTo(User::class);
    }
}
