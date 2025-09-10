<?php

// app/Models/Sport.php
namespace App\Models;
use App\Models\Matchbet;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function matchbets()
    {
        return $this->hasMany(Matchbet::class, 'sport_id');
    }
}

