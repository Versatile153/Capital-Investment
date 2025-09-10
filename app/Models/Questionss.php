<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questionss extends Model
{
    use HasFactory;

    protected $fillable = ['question', 'options', 'correct_answer'];

    protected $casts = [
        'options' => 'array',
    ];
}
