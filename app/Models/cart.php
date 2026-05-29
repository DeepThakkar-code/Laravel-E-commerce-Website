<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cart extends Model
{
    protected $primaryKey = 'cart_id';
    protected $fillable =[
        'user_id',
        'product_id',
        'qty',
        'price'
    ];
}
