<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MathChallengeAnswer extends Model
{
    use HasFactory;
    
     protected $fillable = [
        'user_id', 'game_type', 'stake_amount', 'winning_amount','correct_answers_count'
    ];
    
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
