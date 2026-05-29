<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orderdetails extends Model
{
    protected $primaryKey = 'order_details_id';

    protected $fillable = [
        'order_id',
        'product_id',
        'product_qty',
        'product_price',
        'user_id'
    ];
}