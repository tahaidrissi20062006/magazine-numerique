<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $author->name }} - Profil Auteur | {{ setting('site_name', "L'Époque") }}</title>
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

    <nav class="py-6 border-b border-gray-200 dark:border-zinc-800 mb-12 bg-white dark:bg-[#1a1a1a]">
        <div class="container mx-auto px-4 max-w-6xl flex flex-wrap justify-between items-center gap-4">
            <a href="/" class="text-2xl font-serif font-bold dark:text-[#f5f3ee]">{{ setting('site_name', "L'Époque") }}</a>
            <div class="flex items-center gap-4">
                <button type="button" onclick="toggleDarkMode()" id="themeToggleBtn" class="border border-gray-300 dark:border-zinc-700 px-3 py-1.5 text-[11px] uppercase tracking-widest font-bold text-gray-700 dark:text-gray-200">
                    🌙 Mode sombre
                </button>
                <a href="/" class="text-sm uppercase tracking-widest font-semibold hover:text-amber-800 dark:hover:text-amber-400 transition-colors">← Retour à l'accueil</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-6xl mb-24">

        @if(session('success'))
            <div class="mb-8 p-4 bg-amber-50 dark:bg-amber-950/50 border-l-4 border-amber-700 text-amber-900 dark:text-amber-200 text-sm font-semibold max-w-3xl mx-auto">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 p-4 bg-red-50 dark:bg-red-950/50 border-l-4 border-red-600 text-red-900 dark:text-red-200 text-sm font-semibold max-w-3xl mx-auto">
                {{ session('error') }}
            </div>
        @endif

        <!-- En-tête Profil Auteur -->
        <section class="bg-white dark:bg-[#1a1a1a] p-8 border border-gray-200 dark:border-zinc-800 shadow-sm mb-14 max-w-3xl mx-auto text-center">
            <span class="text-xs uppercase tracking-widest font-bold {{ $author->role === 'admin' ? 'text-amber-700 dark:text-amber-400' : 'text-gray-500 dark:text-gray-400' }}">
                {{ $author->role === 'admin' ? 'Architecte & Rédacteur en chef' : 'Contributeur ' . setting('site_name', "L'Époque") }}
            </span>
            <h1 class="text-4xl font-serif font-bold text-black dark:text-[#f5f3ee] mt-2 mb-3">{{ $author->name }}</h1>

            <p class="text-xs uppercase tracking-widest font-semibold text-amber-800 dark:text-amber-400 mb-5">
                {{ $author->articles_count }} {{ $author->articles_count > 1 ? 'articles publiés' : 'article publié' }}
                •
                {{ $author->followers_count }} {{ $author->followers_count > 1 ? 'abonnés' : 'abonné' }}
            </p>

            {{-- Bouton Suivre / Se désabonner --}}
            @auth
                @if(Auth::id() !== $author->id)
                    <form action="{{ route('author.follow', $author->id) }}" method="POST" class="mb-6">
                        @csrf
                        <button type="submit" class="px-6 py-2.5 text-xs uppercase tracking-widest font-bold transition-colors {{ $isFollowing ? 'border border-amber-700 bg-amber-50 dark:bg-amber-950/50 text-amber-900 dark:text-amber-300 hover:bg-red-600 hover:text-white hover:border-red-600' : 'bg-black dark:bg-amber-700 text-white hover:bg-amber-800' }}">
                            {{ $isFollowing ? '✓ Abonné à cet auteur' : '+ Suivre cet auteur' }}
                        </button>
                    </form>
                @endif
            @else
                <div class="mb-6">
                    <a href="{{ route('login') }}" class="inline-block border border-black dark:border-gray-300 px-5 py-2 text-xs uppercase tracking-widest font-bold hover:bg-black hover:text-white transition-colors">
                        + Suivre cet auteur
                    </a>
                </div>
            @endauth

            <p class="text-gray-600 dark:text-gray-300 italic font-serif leading-relaxed max-w-xl mx-auto">
                {{ $author->bio ?: "Cet auteur n'a pas encore rédigé sa biographie." }}
            </p>

            {{-- Formulaire d'édition de la bio visible uniquement par le propriétaire du profil --}}
            @if(Auth::check() && Auth::id() === $author->id)
                <form action="{{ route('author.bio.update') }}" method="POST" class="mt-8 pt-6 border-t border-gray-100 dark:border-zinc-800 text-left">
                    @csrf
                    @method('PUT')
                    <label for="bio" class="block text-xs uppercase tracking-widest font-bold text-gray-600 dark:text-gray-400 mb-2">
                        Modifier ma biographie publique
                    </label>
                    <textarea id="bio" name="bio" rows="3" placeholder="Présentez-vous en quelques lignes aux lecteurs de {{ setting('site_name', "L'Époque") }}..." class="w-full p-3 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">{{ old('bio', $author->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 text-right">
                        <button type="submit" class="bg-black dark:bg-amber-700 text-white px-5 py-2 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                            Enregistrer ma biographie
                        </button>
                    </div>
                </form>
            @endif
        </section>

        <h2 class="text-2xl font-serif font-bold mb-8 dark:text-[#f5f3ee]">Publications de {{ $author->name }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @forelse($articles as $article)
                <article class="group bg-white dark:bg-[#1a1a1a] p-4 border border-gray-100 dark:border-zinc-800 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="relative overflow-hidden mb-4 bg-gray-100 dark:bg-zinc-900 aspect-[4/3] border border-gray-200 dark:border-zinc-800">
                            <img src="{{ $article->image_url ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800' }}" alt="{{ $article->titre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold mb-2">{{ $article->categorie }}</p>
                        <h3 class="text-xl font-serif font-bold text-black dark:text-[#f5f3ee] mb-2 line-clamp-2">{{ $article->titre }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 mb-4">{{ $article->extrait }}</p>
                    </div>

                    <div class="mt-4 flex justify-between items-center border-t border-gray-100 dark:border-zinc-800 pt-4">
                        <a href="{{ route('article.show', $article->slug) }}" class="text-sm font-bold border-b border-black dark:border-gray-300 pb-1 hover:text-amber-700 dark:hover:text-amber-400">
                            Lire la suite
                        </a>
                        <span class="text-xs text-gray-400">⏱️ {{ $article->reading_time }} min • {{ $article->created_at->format('d/m/Y') }}</span>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center italic text-gray-500 dark:text-gray-400 font-serif">Aucun article publié pour le moment.</p>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    </main>

    <script>
        function updateThemeButton() {
            const btn = document.getElementById('themeToggleBtn');
            if (!btn) return;
            btn.textContent = document.documentElement.classList.contains('dark') ? '☀️ Mode clair' : '🌙 Mode sombre';
        }
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
            updateThemeButton();
        }
        updateThemeButton();
    </script>

</body>
</html>