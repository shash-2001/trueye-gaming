<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'console_id', 'date', 'start_time', 'end_time',
        'status', 'note', 'player_count',
    ];

    public function console(): BelongsTo
    {
        return $this->belongsTo(GameConsole::class, 'console_id');
    }

    /**
     * True if a blocking booking (booked/reserved) overlaps the given window
     * on the given console + date. Optionally exclude one booking id (edits).
     */
    public static function overlapExists(int $consoleId, string $date, string $start, string $end, ?int $excludeId = null): bool
    {
        return static::query()
            ->where('console_id', $consoleId)
            ->whereDate('date', $date)
            ->whereNotIn('status', ['available', 'maintenance'])
            ->when($excludeId, fn (Builder $q) => $q->where('id', '!=', $excludeId))
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();
    }
}
