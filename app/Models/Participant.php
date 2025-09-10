<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;
    
    protected $fillable = [
    'race_id',    // Foreign key referencing the race
    'name',       // Name of the participant (e.g., Car 1)
    'odds',       // Betting odds for the participant (e.g., 2.5)
];

    public function race() {
    return $this->belongsTo(Race::class);
}

}
