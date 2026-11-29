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
        $query = Article::published()->with('user')->withCount('comments')->latest();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        // Filtre « Mes auteurs suivis »
        if ($request->boolean('abonnements') && $user) {
            $followedIds = $user->following()->pluck('users.id');
            $query->whereIn('user_id', $followedIds);
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('extrait', 'like', "%{$search}%");
            });
        }

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->input('categorie'));
        }

        // Article « À la une » affiché uniquement sur l'accueil principal sans filtre actif
        $showHero = !$request->filled('search')
            && !$request->filled('categorie')
            && !$request->boolean('abonnements')
            && (int) $request->input('page', 1) === 1;

        $featuredArticle = $showHero ? (clone $query)->first() : null;

        if ($featuredArticle) {
            $query->where('id', '!=', $featuredArticle->id);
        }

        $articles = $query->paginate(6)->withQueryString();

        $favoriteIds = $user
            ? $user->favorites()->pluck('articles.id')->toArray()
            : [];

        return view('magazine.index', compact('articles', 'featuredArticle', 'favoriteIds'));
    }

    public function show($slug)
    {
        // Redirection automatique si un ancien lien numérique (/article/5) est visité
        if (ctype_digit((string) $slug)) {
            $legacyArticle = Article::find($slug);
            if ($legacyArticle) {
                return redirect()->route('article.show', $legacyArticle->slug, 301);
            }
        }

        $article = Article::with(['user', 'comments.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        if (!$article->isPublished()) {
            $canPreview = Auth::check() && (Auth::id() === $article->user_id || Auth::user()->role === 'admin');
            if (!$canPreview) {
                abort(404);
            }
        } else {
            $sessionKey = 'viewed_article_' . $article->id;
            if (!session()->has($sessionKey)) {
                Article::whereKey($article->id)->increment('views');
                $article->views++;
                session()->put($sessionKey, true);
            }
        }

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $isFavorited = $user
            ? $user->favorites()->where('article_id', $article->id)->exists()
            : false;

        $relatedArticles = Article::published()
            ->with('user')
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
            'titre'     => 'required|string|max:255',
            'extrait'   => 'required|string|max:500',
            'contenu'   => 'required|string|max:30000',
            'categorie' => 'required|string|exists:categories,name',
            'status'    => 'required|in:published,draft',
            'image_url' => 'nullable|url|starts_with:https://|max:500',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1536',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->handleImageUpload($request);
        }

        $validated['user_id'] = Auth::id();

        $article = Article::create($validated);

        if ($article->status === 'draft') {
            return redirect()->route('article.show', $article->slug)
                ->with('success', 'Brouillon enregistré ! Vous pouvez le relire ici avant de le publier.');
        }

        return redirect()->route('article.index')->with('success', 'Article publié avec succès !');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);

        if (Auth::user()->role !== 'admin' && Auth::id() !== $article->user_id) {
            abort(403, 'Accès refusé : seul le créateur de cet article ou un administrateur peut le modifier.');
        }

        return view('magazine.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        if (Auth::user()->role !== 'admin' && Auth::id() !== $article->user_id) {
            abort(403, 'Accès refusé : seul le créateur de cet article ou un administrateur peut le modifier.');
        }

        $validated = $request->validate([
            'titre'     => 'required|string|max:255',
            'extrait'   => 'required|string|max:500',
            'contenu'   => 'required|string|max:30000',
            'categorie' => 'required|string|exists:categories,name',
            'status'    => 'required|in:published,draft',
            'image_url' => 'nullable|url|starts_with:https://|max:500',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1536',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_url'] = $this->handleImageUpload($request);
        } elseif (!$request->filled('image_url') && str_starts_with((string) $article->image_url, 'data:image/')) {
            unset($validated['image_url']);
        }

        $article->update($validated);

        $message = $article->status === 'draft'
            ? 'Modifications enregistrées en tant que brouillon.'
            : 'Article publié et mis à jour avec succès !';

        return redirect()->route('article.show', $article->slug)->with('success', $message);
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

    private function handleImageUpload(Request $request): string
    {
        $file = $request->file('image');
        $targetDir = public_path('images');

        if ((is_dir($targetDir) && is_writable($targetDir)) || (!is_dir($targetDir) && is_writable(public_path()))) {
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $imageName = Str::uuid() . '.' . $file->extension();
            $file->move($targetDir, $imageName);
            return asset('images/' . $imageName);
        }

        $mime = $file->getMimeType() ?: 'image/jpeg';
        $base64 = base64_encode(file_get_contents($file->getRealPath()));

        return "data:{$mime};base64,{$base64}";
    }
}