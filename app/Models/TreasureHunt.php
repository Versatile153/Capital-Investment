<?php

// app/Models/TreasureHunt.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TreasureHunt extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function clues()
    {
        return $this->hasMany(Clue::class); // A treasure hunt has many clues
    }
}

