<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_name',
        'client_email',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'additional_notes',
        'shipping_cost',
        'total_payment',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
