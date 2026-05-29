<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wishlist extends Model
{
    protected $primaryKey = 'wishlist_id';
    protected $fillable=[
        'product_id',
        'user_id'
    ];
}
