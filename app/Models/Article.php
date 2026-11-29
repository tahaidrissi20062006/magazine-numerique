<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'user_id',
        'titre',
        'slug',
        'extrait', 
        'contenu', 
        'categorie',
        'status',
        'image_url'
    ];

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = static::generateUniqueSlug($article->titre);
            }
        });

        static::updating(function (Article $article) {
            if ($article->isDirty('titre')) {
                $article->slug = static::generateUniqueSlug($article->titre, $article->id);
            }
        });

        static::saved(function () {
            Category::clearCache();
        });

        static::deleted(function () {
            Category::clearCache();
        });
    }

    public static function generateUniqueSlug(string $titre, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($titre) ?: 'article';
        $slug = $baseSlug;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'article_user')->withTimestamps();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->contenu ?? ''));
        return max(1, (int) ceil($wordCount / 200));
    }

    public function getFormattedContentAttribute(): string
    {
        $raw = $this->contenu ?? '';

        if (!preg_match('/<(p|h2|h3|ul|ol|blockquote|strong|em)\b/i', $raw)) {
            return nl2br(e($raw));
        }

        $allowedTags = '<h2><h3><p><br><strong><em><u><s><blockquote><ul><ol><li>';
        $clean = strip_tags($raw, $allowedTags);

        return preg_replace('/<([a-z0-9]+)\b[^>]*>/i', '<$1>', $clean);
    }
}