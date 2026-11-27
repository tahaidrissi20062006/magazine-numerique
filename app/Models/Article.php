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
}