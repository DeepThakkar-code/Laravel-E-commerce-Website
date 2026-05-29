<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class feedback extends Model
{
    protected $primaryKey = 'feedback_id';
    protected $fillable =[
        'feedback_details',
        'feedback_rating',
        'feedback_date',
        'user_id'
    ];
}
