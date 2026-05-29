<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ordermaster extends Model
{
    protected $primaryKey = 'order_id';
    protected $fillable =[
        'order_date',
        'order_status',
        'user_id',
        'total_amount',     
    ];

}
