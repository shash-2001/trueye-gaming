<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'json'];

    /** All settings as an associative array, cached for one minute. */
    public static function allAsArray(): array
    {
        return Cache::remember('site_settings', 60, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function set(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('site_settings');
    }
}
