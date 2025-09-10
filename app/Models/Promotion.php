<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'status', 'bonus_amount'];

    public function promoCodes()
    {
        return $this->hasMany(PromoCode::class);
    }
}

