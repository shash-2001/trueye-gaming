<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameConsole extends Model
{
    protected $table = 'consoles';

    protected $fillable = [
        'name', 'type', 'branch', 'status', 'tv_details',
        'controller_count', 'image_url', 'games_installed', 'sort_order',
    ];

    protected $casts = [
        'games_installed' => 'array',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'console_id');
    }

    public const TYPE_LABELS = [
        'ps5' => 'PlayStation 5',
        'pc' => 'Gaming PC',
        'vr' => 'VR Station',
        'xbox' => 'Xbox',
        'switch' => 'Nintendo Switch',
    ];

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }
}
