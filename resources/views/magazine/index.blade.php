<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ setting('site_name', "L'Époque") }} - Magazine Numérique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
    @include('partials.brand-head')
</head>
<body class="bg-[#faf9f6] dark:bg-[#121212] text-gray-800 dark:text-[#eceae4] font-sans antialiased transition-colors duration-300">

    <!-- Barre supérieure : Profil, Mode sombre & Actions -->
    <nav class="bg-white dark:bg-[#1a1a1a] border-b border-gray-200 dark:border-zinc-800 transition-colors duration-300">
        <div class="container mx-auto px-4 max-w-6xl py-3 flex flex-wrap items-center justify-between gap-4">
            @auth
                <div class="flex items-center gap-3 text-xs">
                    <span class="text-gray-500 dark:text-gray-400">
                        Bienvenue, 
                        <a href="{{ route('author.show', Auth::id()) }}" class="font-bold text-black dark:text-white hover:text-amber-700 dark:hover:text-amber-400 underline">
                            {{ Auth::user()->name }}
                        </a>
                    </span>
                    <span class="px-2 py-0.5 text-[10px] uppercase tracking-widest font-bold {{ Auth::user()->role === 'admin' ? 'bg-amber-100 text-amber-900 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' }}">
                        {{ Auth::user()->role === 'admin' ? 'Architecte (Admin)' : 'Lecteur' }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" onclick="toggleDarkMode()" id="themeToggleBtn" class="border border-gray-300 dark:border-zinc-700 px-3 py-2 text-[11px] uppercase tracking-widest font-bold text-gray-700 dark:text-gray-200 hover:border-black dark:hover:border-amber-500 transition-colors">
                        🌙 Mode sombre
                    </button>

                    <a href="{{ route('dashboard') }}" class="bg-gray-900 dark:bg-amber-700 text-white px-3.5 py-2 text-[11px] uppercase tracking-widest font-bold hover:bg-amber-800 dark:hover:bg-amber-600 transition-colors">
                        {{ Auth::user()->role === 'admin' ? '⚙️ Admin & Dashboard' : '📊 Mon Dashboard' }}
                    </a>

                    <a href="{{ route('favorite.index') }}" class="border border-amber-700 text-amber-800 dark:text-amber-400 dark:border-amber-500 px-3.5 py-2 text-[11px] uppercase tracking-widest font-bold hover:bg-amber-700 hover:text-white transition-colors">
                        🔖 À lire plus tard
                    </a>

                    <a href="{{ route('article.create') }}" class="border border-black dark:border-gray-300 px-3.5 py-2 text-[11px] uppercase tracking-widest font-bold hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-colors">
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
                    <button type="button" onclick="toggleDarkMode()" id="themeToggleBtn" class="border border-gray-300 dark:border-zinc-700 px-3 py-1.5 text-[11px] uppercase tracking-widest font-bold text-gray-700 dark:text-gray-200 hover:border-black dark:hover:border-amber-500 transition-colors">
                        🌙 Mode sombre
                    </button>
                    <a href="{{ route('login') }}" class="text-xs uppercase tracking-widest font-bold text-gray-600 dark:text-gray-300 hover:text-black dark:hover:text-white transition-colors">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}" class="border border-black dark:border-gray-300 px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition-colors">
                        Créer un compte
                    </a>
                </div>
            @endguest
        </div>
    </nav>

    <!-- En-tête éditorial centré + Barre de rubriques rapides -->
    <header class="pt-12 pb-6 border-b border-gray-300 dark:border-zinc-800 mb-10 transition-colors duration-300">
        <div class="container mx-auto px-4 text-center">
            <p class="text-xs tracking-[0.25em] uppercase text-gray-500 dark:text-gray-400 mb-3">
                {{ setting('site_tagline', 'Art, Culture & Style de vie') }}
            </p>
            @if(setting('logo_path'))
                <img src="{{ asset(setting('logo_path')) }}" alt="{{ setting('site_name', "L'Époque") }}" class="h-16 md:h-20 mx-auto object-contain">
            @else
                <h1 class="text-6xl md:text-7xl font-serif font-bold text-black dark:text-[#f5f3ee] tracking-tight">
                    {{ setting('site_name', "L'Époque") }}
                </h1>
            @endif
            <p class="mt-4 italic text-gray-600 dark:text-gray-400 font-serif">
                {{ setting('site_subtitle', 'Votre dose quotidienne de culture française') }}
            </p>

            <!-- Onglets rapides par catégorie + Mes auteurs suivis -->
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-zinc-800 flex flex-wrap justify-center items-center gap-6 md:gap-10">
                @php
                    $categories = ['Culture', 'Mode', 'Art', 'Style de vie'];
                    $currentCat = request('categorie');
                    $isFollowingFilter = request()->boolean('abonnements');
                @endphp

                <a href="{{ route('article.index') }}"
                   class="pb-2 text-xs uppercase tracking-[0.2em] transition-colors {{ (!$currentCat && !$isFollowingFilter) ? 'border-b-2 border-amber-700 text-amber-800 dark:text-amber-400 font-bold' : 'text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white font-semibold' }}">
                    Tout
                </a>

                @auth
                    <a href="{{ route('article.index', ['abonnements' => 1]) }}"
                       class="pb-2 text-xs uppercase tracking-[0.2em] transition-colors {{ $isFollowingFilter ? 'border-b-2 border-amber-700 text-amber-800 dark:text-amber-400 font-bold' : 'text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white font-semibold' }}">
                        ★ Mes auteurs suivis
                    </a>
                @endauth

                @foreach($categories as $cat)
                    <a href="{{ route('article.index', array_filter(['categorie' => $cat, 'abonnements' => $isFollowingFilter ? 1 : null])) }}"
                       class="pb-2 text-xs uppercase tracking-[0.2em] transition-colors {{ $currentCat === $cat ? 'border-b-2 border-amber-700 text-amber-800 dark:text-amber-400 font-bold' : 'text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white font-semibold' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 max-w-6xl mb-24">

        @if(session('success'))
            <div class="mb-8 p-4 bg-amber-50 dark:bg-amber-950/50 border-l-4 border-amber-700 text-amber-900 dark:text-amber-200 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Barre de recherche + Filtre par catégorie -->
        <form action="{{ route('article.index') }}" method="GET" class="bg-white dark:bg-[#1a1a1a] p-4 mb-10 border border-gray-200 dark:border-zinc-800 shadow-sm flex flex-col md:flex-row gap-4 items-center transition-colors duration-300">
            @if(request()->boolean('abonnements'))
                <input type="hidden" name="abonnements" value="1">
            @endif
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Rechercher un article par titre ou mot-clé..." 
                class="w-full md:flex-1 px-4 py-2.5 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] text-gray-900 dark:text-gray-100 text-sm focus:border-amber-700 outline-none"
            >

            <select name="categorie" class="w-full md:w-56 px-4 py-2.5 border border-gray-300 dark:border-zinc-700 text-sm bg-white dark:bg-[#121212] text-gray-900 dark:text-gray-100 focus:border-amber-700 outline-none">
                <option value="">Toutes les catégories</option>
                <option value="Culture" {{ request('categorie') === 'Culture' ? 'selected' : '' }}>Culture</option>
                <option value="Mode" {{ request('categorie') === 'Mode' ? 'selected' : '' }}>Mode</option>
                <option value="Art" {{ request('categorie') === 'Art' ? 'selected' : '' }}>Art</option>
                <option value="Style de vie" {{ request('categorie') === 'Style de vie' ? 'selected' : '' }}>Style de vie</option>
            </select>

            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="w-full md:w-auto bg-black dark:bg-amber-700 text-white px-6 py-2.5 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 dark:hover:bg-amber-600 transition-colors">
                    Rechercher
                </button>
                @if(request()->filled('search') || request()->filled('categorie') || request()->boolean('abonnements'))
                    <a href="{{ route('article.index') }}" class="px-4 py-2.5 border border-gray-300 dark:border-zinc-700 text-xs uppercase tracking-widest font-bold text-gray-600 dark:text-gray-300 hover:text-black dark:hover:text-white flex items-center">
                        Réinitialiser
                    </a>
                @endif
            </div>
        </form>

        <!-- Article « À LA UNE » (Grand format éditorial) -->
        @if($featuredArticle)
            <section class="group bg-white dark:bg-[#1a1a1a] border border-gray-200 dark:border-zinc-800 shadow-sm mb-14 grid grid-cols-1 lg:grid-cols-12 overflow-hidden transition-colors duration-300">
                <div class="lg:col-span-7 relative overflow-hidden bg-gray-100 dark:bg-zinc-900 min-h-[280px] lg:min-h-[380px]">
                    <img src="{{ $featuredArticle->image_url ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=1200' }}"
                         alt="{{ $featuredArticle->titre }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">

                    <span class="absolute top-4 left-4 bg-black/90 text-white px-3 py-1 text-[10px] uppercase tracking-[0.25em] font-bold">
                        ★ À la une
                    </span>
                </div>

                <div class="lg:col-span-5 p-8 md:p-10 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold">
                                {{ $featuredArticle->categorie }}
                            </span>
                            <span class="text-xs text-gray-400">
                                {{ $featuredArticle->created_at->format('d M Y') }}
                            </span>
                        </div>

                        <h2 class="text-3xl font-serif font-bold text-black dark:text-[#f5f3ee] leading-snug mb-4 group-hover:text-amber-900 dark:group-hover:text-amber-400 transition-colors">
                            <a href="{{ route('article.show', $featuredArticle->slug) }}">
                                {{ $featuredArticle->titre }}
                            </a>
                        </h2>

                        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed mb-6 line-clamp-4">
                            {{ $featuredArticle->extrait }}
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 pb-4 mb-4 border-b border-gray-100 dark:border-zinc-800">
                            <span>
                                Par
                                @if($featuredArticle->user)
                                    <a href="{{ route('author.show', $featuredArticle->user->id) }}" class="font-bold text-gray-800 dark:text-gray-200 underline hover:text-amber-700">
                                        {{ $featuredArticle->user->name }}
                                    </a>
                                @else
                                    <span class="font-bold">Rédaction</span>
                                @endif
                            </span>
                            <span>⏱️ {{ $featuredArticle->reading_time }} min • 👁️ {{ $featuredArticle->views }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('article.show', $featuredArticle->slug) }}" class="inline-block bg-black dark:bg-amber-700 text-white px-5 py-2.5 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                                Lire l'article →
                            </a>

                            @auth
                                @php $heroSaved = in_array($featuredArticle->id, $favoriteIds); @endphp
                                <form action="{{ route('favorite.toggle', $featuredArticle->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs uppercase tracking-widest font-bold text-amber-800 dark:text-amber-400 hover:underline">
                                        {{ $heroSaved ? '🔖 Enregistré' : '🔖 À lire plus tard' }}
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- Grille des autres articles -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

            @forelse($articles as $article)
                <article class="group bg-white dark:bg-[#1a1a1a] p-4 border border-gray-100 dark:border-zinc-800 shadow-sm flex flex-col justify-between relative transition-colors duration-300">
                    <div>
                        <div class="relative overflow-hidden mb-4 bg-gray-100 dark:bg-zinc-900 aspect-[4/3] flex items-center justify-center border border-gray-200 dark:border-zinc-800">
                            @if($article->image_url)
                                <img src="{{ $article->image_url }}" alt="{{ $article->titre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800';">
                            @else
                                <span class="text-gray-400 text-xs uppercase tracking-widest">{{ setting('site_name', "L'Époque") }} Illustration</span>
                            @endif

                            @auth
                                @php $isSaved = in_array($article->id, $favoriteIds); @endphp
                                <form action="{{ route('favorite.toggle', $article->id) }}" method="POST" class="absolute top-3 right-3">
                                    @csrf
                                    <button type="submit" title="{{ $isSaved ? 'Retirer de ma liste' : 'À lire plus tard' }}" class="p-2 bg-white/95 dark:bg-zinc-900/95 shadow border border-gray-200 dark:border-zinc-700 hover:border-amber-700 transition-colors">
                                        @if($isSaved)
                                            <svg class="w-4 h-4 text-amber-700 dark:text-amber-400 fill-current" viewBox="0 0 24 24"><path d="M5 3a2 2 0 00-2 2v16l9-4 9 4V5a2 2 0 00-2-2H5z"/></svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                        @endif
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" title="Connectez-vous pour enregistrer" class="absolute top-3 right-3 p-2 bg-white/95 dark:bg-zinc-900/95 shadow border border-gray-200 dark:border-zinc-700 text-gray-500 dark:text-gray-300 hover:text-black">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                </a>
                            @endauth
                        </div>
                        
                        <div class="flex justify-between items-center mb-2 gap-2">
                            <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold">{{ $article->categorie }}</p>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 italic">
                                Par 
                                @if($article->user)
                                    <a href="{{ route('author.show', $article->user->id) }}" class="font-semibold text-gray-800 dark:text-gray-200 hover:text-amber-700 dark:hover:text-amber-400 underline">
                                        {{ $article->user->name }}
                                    </a>
                                @else
                                    <span>Rédaction</span>
                                @endif
                            </p>
                        </div>

                        <h3 class="text-xl font-serif font-bold text-black dark:text-[#f5f3ee] mb-2 line-clamp-2 group-hover:text-amber-900 dark:group-hover:text-amber-400 transition-colors">
                            {{ $article->titre }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 mb-4 leading-relaxed">
                            {{ $article->extrait }}
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-[11px] text-gray-400 dark:text-gray-500 mb-3">
                            <span>⏱️ {{ $article->reading_time }} min • 👁️ {{ $article->views }} vue(s)</span>
                            <span>💬 {{ $article->comments_count }}</span>
                        </div>

                        <div class="flex justify-between items-center border-t border-gray-100 dark:border-zinc-800 pt-4 gap-2">
                            <a href="{{ route('article.show', $article->slug) }}" class="text-sm font-bold border-b border-black dark:border-gray-300 pb-1 hover:text-amber-700 dark:hover:text-amber-400 hover:border-amber-700 transition-all">
                                Lire la suite
                            </a>
                            
                            <div class="flex items-center gap-3">
                                @if(Auth::check() && Auth::id() === $article->user_id)
                                    <a href="{{ route('article.edit', $article->id) }}" class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 hover:text-amber-900 font-bold transition-colors">
                                        Modifier ✏️
                                    </a>
                                @endif

                                @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::id() === $article->user_id))
                                    <form action="{{ route('article.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs uppercase tracking-widest text-red-600 dark:text-red-400 hover:text-red-800 font-bold transition-colors">
                                            Supprimer 🗑️
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                @if(!$featuredArticle)
                    <div class="col-span-full text-center py-12">
                        <p class="italic text-gray-500 dark:text-gray-400 font-serif text-lg">Aucun article ne correspond à votre recherche.</p>
                    </div>
                @endif
            @endforelse

        </div>
        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    </main>

    <footer class="py-8 border-t border-gray-200 dark:border-zinc-800 text-center text-xs text-gray-400 uppercase tracking-widest">
        {{ setting('footer_text', "© 2026 L'Époque. Tous droits réservés.") }}
    </footer>

    <script>
        function updateThemeButton() {
            const btn = document.getElementById('themeToggleBtn');
            if (!btn) return;
            btn.textContent = document.documentElement.classList.contains('dark') ? '☀️ Mode clair' : '🌙 Mode sombre';
        }

        function toggleDarkMode() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            updateThemeButton();
        }

        updateThemeButton();
    </script>

</body>
</html>