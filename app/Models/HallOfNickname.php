<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HallOfNickname extends Model
{
    use HasFactory;
    protected $table = 'hall_of_nicknames';

    // Define the fillable fields
    protected $fillable = [
        'user_id',
        'is_completed',
        'score',
        'winnings'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
