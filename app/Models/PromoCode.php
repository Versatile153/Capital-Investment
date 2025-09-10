<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'promotion_id', 'status'];

   public function promotion()
{
    return $this->belongsTo(Promotion::class, 'promotion_id', 'id');
}

    
    
    public function user()
{
    return $this->belongsTo(User::class);
}
}

