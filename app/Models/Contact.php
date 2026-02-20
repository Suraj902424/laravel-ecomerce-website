<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    // In fields ko hum mass-assign (submit) kar sakte hain
    protected $fillable = ['name', 'email', 'message'];
} //

