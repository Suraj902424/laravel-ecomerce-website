<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Mass-assignable fields 
     * (Strictly matched with your phpMyAdmin table structure)
     */
    protected $fillable = [
        'user_id',
        'subtotal',
        'shipping',
        'coupen_code', // Table mein 'coupen' spelling hai
        'discount',
        'grand_total',
        'payment_status',
        'status',
        'payment_method',
        'first_name',
        'last_name',
        'email',
        'phone',       // Model mein 'mobile' tha, table mein 'phone' hai
        'country_id',
        'address',
        'apartment',
        'city',
        'state',
        'zip',
        'note'
    ];

    /**
     * Relationship: Ek order ke andar kai items hote hain
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relationship: Order kis user ne kiya hai
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}