<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    protected $table = 'pricing';
    public $timestamps = false;

    protected $fillable = [
        'label', 'price', 'currency', 'period', 'players_min', 'players_max',
        'description', 'badge', 'highlight', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'highlight' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'float',
    ];
}
