<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
   public function index(Request $request)
{
    $query = Article::with('user')->withCount('comments')->latest();

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function ($q) use ($search) {
            $q->where('titre', 'like', "%{$search}%")
              ->orWhere('extrait', 'like', "%{$search}%")
              ->orWhere('contenu', 'like', "%{$search}%");
        });
    }

    if ($request->filled('categorie')) {
        $query->where('categorie', $request->input('categorie'));
    }

    $articles = $query->paginate(6)->withQueryString();

    /** @var \App\Models\User|null $user */
    $user = Auth::user();
    $favoriteIds = $user
        ? $user->favorites()->pluck('articles.id')->toArray()
        : [];

    return view('magazine.index', compact('articles', 'favoriteIds'));
}
 public function show($id)
    {
        $article = Article::with(['user', 'comments.user'])->findOrFail($id);

        // Incrémenter les vues une seule fois par session de navigation
        $sessionKey = 'viewed_article_' . $article->id;
        if (!session()->has($sessionKey)) {
            $article->increment('views');
            session()->put($sessionKey, true);
        }

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $isFavorited = $user
            ? $user->favorites()->where('article_id', $article->id)->exists()
            : false;

        // 3 articles similaires dans la même catégorie
        $relatedArticles = Article::with('user')
            ->where('categorie', $article->categorie)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(3)
            ->get();

        return view('magazine.show', compact('article', 'isFavorited', 'relatedArticles'));
    }
    public function create()
    {
        return view('magazine.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'extrait' => 'required|string|max:500',
            'contenu' => 'required|string|max:20000',
            'categorie' => 'required|in:Culture,Mode,Art,Style de vie',
            'image_url' => 'nullable|url|starts_with:https://|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = Str::uuid() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validated['image_url'] = asset('images/' . $imageName);
        }

        $validated['user_id'] = Auth::id();

        Article::create($validated);

        return redirect()->route('article.index')->with('success', 'Article publié avec succès !');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        if (Auth::id() !== $article->user_id) {
            abort(403, 'Accès refusé : seul le créateur de cet article peut le modifier.');
        }

        return view('magazine.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        if (Auth::id() !== $article->user_id) {
            abort(403, 'Accès refusé : seul le créateur de cet article peut le modifier.');
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'extrait' => 'required|string|max:500',
            'contenu' => 'required|string|max:20000',
            'categorie' => 'required|in:Culture,Mode,Art,Style de vie',
            'image_url' => 'nullable|url|starts_with:https://|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = Str::uuid() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validated['image_url'] = asset('images/' . $imageName);
        }

        $article->update($validated);

        return redirect()->route('article.show', $article->id)->with('success', 'Article modifié avec succès !');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        if (Auth::user()->role !== 'admin' && Auth::id() !== $article->user_id) {
            abort(403, 'Accès refusé : vous ne pouvez pas supprimer cet article.');
        }

        $article->delete();

        return redirect()->route('article.index')->with('success', 'Article supprimé !');
    }
}