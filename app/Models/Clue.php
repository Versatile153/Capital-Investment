<?php
// app/Models/Clue.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clue extends Model
{
    use HasFactory;

    protected $fillable = ['treasure_hunt_id', 'title', 'clue_text', 'correct_answer', 'is_solved','order'];

    public function treasureHunt()
    {
        return $this->belongsTo(TreasureHunt::class); // A clue belongs to one treasure hunt
    }
}
