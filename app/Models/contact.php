<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class contact extends Model
{
    protected $primaryKey = 'contact_id';
    protected $fillable = [
        'contact_name',
        'contact_email',
        'contact_message'
    ];
}
