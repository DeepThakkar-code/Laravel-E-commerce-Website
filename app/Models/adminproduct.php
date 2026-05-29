<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class adminproduct extends Model
{
    protected $primaryKey = ('product_id');
    protected $fillable = [
        'product_name',
        'product_price',
        'product_description',
        'category_id',
        'product_image',
    ];

}
