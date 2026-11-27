<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'user_id',
        'titre', 
        'extrait', 
        'contenu', 
        'categorie',
        'status',
        'image_url'
    ];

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

        // Compatibilité avec les anciens articles enregistrés en texte brut
        if (!preg_match('/<(p|h2|h3|ul|ol|blockquote|strong|em)\b/i', $raw)) {
            return nl2br(e($raw));
        }

        // Autoriser uniquement les balises éditoriales sûres de Quill.js et supprimer tout attribut
        $allowedTags = '<h2><h3><p><br><strong><em><u><s><blockquote><ul><ol><li>';
        $clean = strip_tags($raw, $allowedTags);

        return preg_replace('/<([a-z0-9]+)\b[^>]*>/i', '<$1>', $clean);
    }
}