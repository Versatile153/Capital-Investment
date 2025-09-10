<?php

// app/Models/SpellingGameAnswer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpellingGameAnswer extends Model
{
    use HasFactory;

    protected $fillable = ['game_id', 'word_id', 'user_answer', 'is_correct'];

    public function game()
    {
        return $this->belongsTo(SpellingGame::class);
    }

    public function word()
    {
        return $this->belongsTo(SpellingWord::class);
    }
}
