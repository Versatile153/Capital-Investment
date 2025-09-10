<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Race extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
    'status', // Status of the race (e.g., pending, ongoing, completed)
];

    public function participants() {
    return $this->hasMany(Participant::class);
}
public function bets() {
    return $this->hasMany(Bet::class);
}

}
