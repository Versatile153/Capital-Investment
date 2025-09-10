<?php

// app/Models/ActivityLog.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    // Add device and ip_address to the $fillable array
    protected $fillable = [
        'user_id',
        'activity_type',
        'description',
        'device',
        'ip_address',
    ];
}
