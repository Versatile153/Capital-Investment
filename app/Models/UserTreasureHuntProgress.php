<?php
// app/Models/UserTreasureHuntProgress.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTreasureHuntProgress extends Model
{
    use HasFactory;

   protected $fillable = ['user_id', 'treasure_hunt_id', 'clues_solved', 'completed', 'clue_id'];


    public function clue()
    {
        return $this->belongsTo(Clue::class, 'current_clue_id'); // Track which clue user is currently on
    }
}
