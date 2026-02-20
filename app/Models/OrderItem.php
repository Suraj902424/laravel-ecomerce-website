<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // In sabhi columns ko mass-assignment ke liye allow karna zaroori hai
    protected $fillable = [
        'order_id',    // Iski wajah se error aa raha tha
        'product_id',
        'name',
        'qty',
        'price',
        'total'
    ];
}