<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Odd extends Model
{
    use HasFactory;

    protected $fillable = ['matchbet_id', 'home_win_odds', 'away_win_odds', 'draw_odds'];

    public function matchBet()
    {
        return $this->belongsTo(MatchBet::class, 'matchbet_id');
    }
}

