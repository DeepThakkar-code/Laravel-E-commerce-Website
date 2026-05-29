<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class shippingdetails extends Model
{
    protected $primaryKey = 'shipping_id';
    protected $fillable = [
        'order_id',
        'shipping_name',
        'shipping_phone',
        'shipping_email',
        'shipping_address',
        'shipping_city',
        'shipping_pincode'
    ];
}
