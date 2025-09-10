<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrenchQuestion extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
        'question', 
        'options', 
        'correct_answer'
    ];

    protected $casts = [
        'options' => 'array', // Cast options as an array (since it's stored as JSON)
    ];
}
