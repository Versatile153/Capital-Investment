<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;
    
     // Define the fillable fields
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
