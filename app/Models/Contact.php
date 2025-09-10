<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // Define the table if it's not the default "contacts"
    protected $table = 'contacts';  // Optional if your table is named 'contacts'

    // Allow mass assignment for these fields
    protected $fillable = ['name', 'email', 'phone', 'message'];

    // Optional: If you have timestamps in the database
    public $timestamps = true; // By default it's true, but it's good to include for clarity

}
