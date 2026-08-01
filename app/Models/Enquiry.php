<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name', 'phone', 'preferred_date', 'preferred_time', 'message', 'status',
    ];

    protected $casts = [
        'preferred_date' => 'date',
    ];
}
