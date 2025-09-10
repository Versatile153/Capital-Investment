<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameQuestion extends Model
{
    use HasFactory;

    protected $table = 'game_questions'; // Define the table name if it differs from the plural form of the model name

    protected $fillable = [
        'question', 
        'options', 
        'correct_answer'
    ];

    protected $casts = [
        'options' => 'array', // Cast options as an array (since it's stored as JSON)
    ];
}
