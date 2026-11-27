<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'Époque - Magazine Numérique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#faf9f6] text-gray-800 font-sans antialiased">

   <header class="py-10 border-b border-gray-300 mb-10 relative">
   <!-- Barre supérieure : Profil & Actions -->
    <nav class="bg-white border-b border-gray-200">
        <div class="container mx-auto px-4 max-w-6xl py-3 flex flex-wrap items-center justify-between gap-4">
            @auth
                <div class="flex items-center gap-3 text-xs">
                    <span class="text-gray-500">
                        Bienvenue, 
                        <a href="{{ route('author.show', Auth::id()) }}" class="font-bold text-black hover:text-amber-700 underline">
                            {{ Auth::user()->name }}
                        </a>
                    </span>
                    <span class="px-2 py-0.5 text-[10px] uppercase tracking-widest font-bold {{ Auth::user()->role === 'admin' ? 'bg-amber-100 text-amber-900' : 'bg-blue-50 text-blue-700' }}">
                        {{ Auth::user()->role === 'admin' ? 'Architecte (Admin)' : 'Lecteur' }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="bg-gray-900 text-white px-3.5 py-2 text-[11px] uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                        {{ Auth::user()->role === 'admin' ? '⚙️ Admin & Dashboard' : '📊 Mon Dashboard' }}
                    </a>

                    <a href="{{ route('favorite.index') }}" class="border border-amber-700 text-amber-800 px-3.5 py-2 text-[11px] uppercase tracking-widest font-bold hover:bg-amber-700 hover:text-white transition-colors">
                        🔖 À lire plus tard
                    </a>

                    <a href="{{ route('article.create') }}" class="border border-black px-3.5 py-2 text-[11px] uppercase tracking-widest font-bold hover:bg-black hover:text-white transition-colors">
                        + Écrire un article
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline ml-1">
                        @csrf
                        <button type="submit" class="text-[11px] uppercase tracking-widest font-bold text-gray-400 hover:text-red-600 transition-colors">
                            Déconnexion
                        </button>
                    </form>
                </div>
            @endauth

            @guest
                <span class="text-[11px] uppercase tracking-widest text-gray-400 font-semibold">
                    Édition Numérique • 2026
                </span>

                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-xs uppercase tracking-widest font-bold text-gray-600 hover:text-black transition-colors">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}" class="border border-black px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-black hover:text-white transition-colors">
                        Créer un compte
                    </a>
                </div>
            @endguest
        </div>
    </nav>

    <!-- En-tête éditorial centré -->
    <header class="py-12 border-b border-gray-300 mb-10">
        <div class="container mx-auto px-4 text-center">
            <p class="text-xs tracking-[0.25em] uppercase text-gray-500 mb-3">Art, Culture & Style de vie</p>
            <h1 class="text-6xl md:text-7xl font-serif font-bold text-black tracking-tight">L'Époque</h1>
            <p class="mt-4 italic text-gray-600 font-serif">Votre dose quotidienne de culture française</p>
        </div>
    </header>

    <main class="container mx-auto px-4 max-w-6xl mb-24">

        @if(session('success'))
            <div class="mb-8 p-4 bg-amber-50 border-l-4 border-amber-700 text-amber-900 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Barre de recherche + Filtre par catégorie -->
        <form action="{{ route('article.index') }}" method="GET" class="bg-white p-4 mb-10 border border-gray-200 shadow-sm flex flex-col md:flex-row gap-4 items-center">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Rechercher un article par titre ou mot-clé..." 
                class="w-full md:flex-1 px-4 py-2.5 border border-gray-300 text-sm focus:border-amber-700 outline-none"
            >

            <select name="categorie" class="w-full md:w-56 px-4 py-2.5 border border-gray-300 text-sm bg-white focus:border-amber-700 outline-none">
                <option value="">Toutes les catégories</option>
                <option value="Culture" {{ request('categorie') === 'Culture' ? 'selected' : '' }}>Culture</option>
                <option value="Mode" {{ request('categorie') === 'Mode' ? 'selected' : '' }}>Mode</option>
                <option value="Art" {{ request('categorie') === 'Art' ? 'selected' : '' }}>Art</option>
                <option value="Style de vie" {{ request('categorie') === 'Style de vie' ? 'selected' : '' }}>Style de vie</option>
            </select>

            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="w-full md:w-auto bg-black text-white px-6 py-2.5 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                    Rechercher
                </button>
                @if(request()->filled('search') || request()->filled('categorie'))
                    <a href="{{ route('article.index') }}" class="px-4 py-2.5 border border-gray-300 text-xs uppercase tracking-widest font-bold text-gray-600 hover:text-black flex items-center">
                        Réinitialiser
                    </a>
                @endif
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

            @forelse($articles as $article)
                <article class="group bg-white p-4 border border-gray-100 shadow-sm flex flex-col justify-between relative">
                    <div>
                        <div class="relative overflow-hidden mb-4 bg-gray-100 aspect-[4/3] flex items-center justify-center border border-gray-200">
                            @if($article->image_url)
                                <img src="{{ $article->image_url }}" alt="{{ $article->titre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800';">
                            @else
                                <span class="text-gray-400 text-xs uppercase tracking-widest">L'Époque Illustration</span>
                            @endif

                            {{-- Bouton Signet (« À lire plus tard ») --}}
                            @auth
                                @php $isSaved = in_array($article->id, $favoriteIds); @endphp
                                <form action="{{ route('favorite.toggle', $article->id) }}" method="POST" class="absolute top-3 right-3">
                                    @csrf
                                    <button type="submit" title="{{ $isSaved ? 'Retirer de ma liste' : 'À lire plus tard' }}" class="p-2 bg-white/95 shadow border border-gray-200 hover:border-amber-700 transition-colors">
                                        @if($isSaved)
                                            <svg class="w-4 h-4 text-amber-700 fill-current" viewBox="0 0 24 24"><path d="M5 3a2 2 0 00-2 2v16l9-4 9 4V5a2 2 0 00-2-2H5z"/></svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                        @endif
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" title="Connectez-vous pour enregistrer" class="absolute top-3 right-3 p-2 bg-white/95 shadow border border-gray-200 text-gray-500 hover:text-black">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                </a>
                            @endauth
                        </div>
                        
                        <div class="flex justify-between items-center mb-2 gap-2">
                            <p class="text-xs uppercase tracking-widest text-amber-700 font-bold">{{ $article->categorie }}</p>
                            <p class="text-[11px] text-gray-500 italic">
                                Par 
                                @if($article->user)
                                    <a href="{{ route('author.show', $article->user->id) }}" class="font-semibold text-gray-800 hover:text-amber-700 underline">
                                        {{ $article->user->name }}
                                    </a>
                                @else
                                    <span>Rédaction</span>
                                @endif
                            </p>
                        </div>

                        <h3 class="text-xl font-serif font-bold text-black mb-2 line-clamp-2 group-hover:text-amber-900 transition-colors">
                            {{ $article->titre }}
                        </h3>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4 leading-relaxed">
                            {{ $article->extrait }}
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-[11px] text-gray-400 mb-3">
                            <span>⏱️ {{ $article->reading_time }} min • 👁️ {{ $article->views }} vue(s)</span>
                            <span>💬 {{ $article->comments_count }}</span>
                        </div>

                        <div class="flex justify-between items-center border-t border-gray-100 pt-4 gap-2">
                            <a href="{{ route('article.show', $article->id) }}" class="text-sm font-bold border-b border-black pb-1 hover:text-amber-700 hover:border-amber-700 transition-all">
                                Lire la suite
                            </a>
                            
                            <div class="flex items-center gap-3">
                                @if(Auth::check() && Auth::id() === $article->user_id)
                                    <a href="{{ route('article.edit', $article->id) }}" class="text-xs uppercase tracking-widest text-amber-700 hover:text-amber-900 font-bold transition-colors">
                                        Modifier ✏️
                                    </a>
                                @endif

                                @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::id() === $article->user_id))
                                    <form action="{{ route('article.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs uppercase tracking-widest text-red-600 hover:text-red-800 font-bold transition-colors">
                                            Supprimer 🗑️
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="italic text-gray-500 font-serif text-lg">Aucun article ne correspond à votre recherche.</p>
                </div>
            @endforelse

        </div>
        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    </main>

    <footer class="py-8 border-t border-gray-200 text-center text-xs text-gray-400 uppercase tracking-widest">
        &copy; 2026 L'Époque. Tous droits réservés.
    </footer>

</body>
</html>