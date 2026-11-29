<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static ?array $memoryCache = null;

    public static function allCached(): array
    {
        if (static::$memoryCache !== null) {
            return static::$memoryCache;
        }

        try {
            static::$memoryCache = Cache::remember('settings.all', 86400, function () {
                return static::query()->pluck('value', 'key')->toArray();
            });
        } catch (\Throwable) {
            static::$memoryCache = [];
        }

        return static::$memoryCache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        return (isset($all[$key]) && $all[$key] !== null && $all[$key] !== '')
            ? $all[$key]
            : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        static::$memoryCache = null;
        Cache::forget('settings.all');
    }
}