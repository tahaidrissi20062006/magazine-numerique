<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle($articleId)
    {
        $article = Article::findOrFail($articleId);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->favorites()->toggle($article->id);

        return back();
    }

    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $articles = $user
            ->favorites()
            ->with('user')
            ->withCount('comments')
            ->latest('article_user.created_at')
            ->paginate(6);

        $favoriteIds = $user->favorites()->pluck('articles.id')->toArray();

        return view('magazine.favorites', compact('articles', 'favoriteIds'));
    }
}