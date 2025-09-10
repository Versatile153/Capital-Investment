<?php

// app/Models/SpellingWord.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpellingWord extends Model
{
    use HasFactory;

    protected $fillable = ['word', 'hint'];

    public function answers()
    {
        return $this->hasMany(SpellingGameAnswer::class);
    }
}
