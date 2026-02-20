<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderName extends Model
{
    protected $fillable = [
    'user_id', 'first_name', 'last_name', 'email', 'phone', 
    'country_id', 'address', 'city', 'state', 'zip', 
    'note', 'subtotal', 'shipping', 'grand_total', 'payment_method'
];
}
