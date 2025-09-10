<?php

// app/Models/Match.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matchbet extends Model
{
    use HasFactory;

    protected $fillable = ['sport_id', 'team_1', 'team_2', 'match_time', 'status'];

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function odd()
    {
        return $this->hasOne(Odd::class, 'matchbet_id');
    }

    // Define the relationship with Bet
    public function bets()
    {
        return $this->hasMany(Bet::class, 'match_id');
    }
}
