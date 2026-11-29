<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    public function articles()
    {
        return $this->hasMany(Article::class, 'categorie', 'name');
    }

    public static function allCached(): Collection
    {
        try {
            return Cache::remember('categories.with_counts', 3600, function () {
                return static::withCount('articles')->orderBy('id')->get();
            });
        } catch (\Throwable) {
            return static::withCount('articles')->orderBy('id')->get();
        }
    }

    public static function clearCache(): void
    {
        Cache::forget('categories.with_counts');
    }
}