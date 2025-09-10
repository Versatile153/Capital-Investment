<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooballQuiz extends Model
{
    use HasFactory;
    
    protected $fillable = ['question', 'answer', 'options'];

    // Cast options to an array for easy access
    protected $casts = [
        'options' => 'array',
    ];
}
