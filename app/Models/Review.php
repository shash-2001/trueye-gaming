<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'reviewer_name', 'avatar_url', 'rating', 'review_text', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
