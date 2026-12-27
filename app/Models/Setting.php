<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::store('array')->forget('settings'));
        static::deleted(fn () => Cache::store('array')->forget('settings'));
    }

    // One query per request: the array store lives only as long as the app instance.
    public static function group(string $key): array
    {
        return Cache::store('array')->rememberForever('settings', fn () => static::pluck('value', 'key')->all())[$key] ?? [];
    }
}
