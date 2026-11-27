<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->titre }} - L'Époque</title>

    <!-- Balises Open Graph pour les aperçus réseaux sociaux -->
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="L'Époque">
    <meta property="og:title" content="{{ $article->titre }}">
    <meta property="og:description" content="{{ $article->extrait }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $article->image_url ?? 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&q=80&w=1200' }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
        .content-body { line-height: 1.8; font-size: 1.15rem; }
    </style>
</head>
<body class="bg-[#faf9f6] text-gray-900 antialiased font-sans">

    <nav class="py-6 border-b border-gray-200">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-serif font-bold">L'Époque</a>
            <div class="flex items-center gap-6">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-xs uppercase tracking-widest font-bold text-gray-700 hover:text-black">Dashboard</a>
                    <a href="{{ route('favorite.index') }}" class="text-xs uppercase tracking-widest font-bold text-amber-800 hover:underline">🔖 À lire plus tard</a>
                @endauth
                <a href="/" class="text-sm uppercase tracking-widest font-semibold hover:text-amber-800 transition-colors">← Retour à l'accueil</a>
            </div>
        </div>
    </nav>

    <article class="container mx-auto px-4 max-w-3xl mt-12 mb-24">

        @if(session('success'))
            <div class="mb-8 p-4 bg-amber-50 border-l-4 border-amber-700 text-amber-900 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-700 block mb-4">{{ $article->categorie }}</span>
            <h1 class="text-4xl md:text-5xl font-serif font-bold leading-tight mb-6">
                {{ $article->titre }}
            </h1>
            <p class="text-gray-500 italic font-serif">
                Publié le {{ $article->created_at->format('d M Y') }} • Par 
                @if($article->user)
                    <a href="{{ route('author.show', $article->user->id) }}" class="font-semibold text-gray-800 not-italic underline hover:text-amber-700">
                        {{ $article->user->name }}
                    </a>
                @else
                    <span class="font-semibold text-gray-800 not-italic">Rédaction L'Époque</span>
                @endif
            </p>
            <p class="mt-2 text-xs uppercase tracking-widest text-gray-400 font-semibold">
                ⏱️ {{ $article->reading_time }} min de lecture • 👁️ {{ $article->views }} vue(s)
            </p>

            <div class="mt-6 flex flex-wrap justify-center items-center gap-4">
                {{-- Bouton À lire plus tard --}}
                @auth
                    <form action="{{ route('favorite.toggle', $article->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="border border-gray-300 bg-white px-4 py-2 text-xs uppercase tracking-widest font-bold hover:border-amber-700 transition-colors">
                            {{ $isFavorited ? '🔖 Enregistré dans ma liste' : '🔖 À lire plus tard' }}
                        </button>
                    </form>
                @endauth

                {{-- Boutons d'action selon les permissions --}}
                @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::id() === $article->user_id))
                    @if(Auth::id() === $article->user_id)
                        <a href="{{ route('article.edit', $article->id) }}" class="border border-amber-700 text-amber-800 px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-amber-700 hover:text-white transition-colors">
                            Modifier l'article ✏️
                        </a>
                    @endif

                    <form action="{{ route('article.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="border border-red-600 text-red-600 px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-red-600 hover:text-white transition-colors">
                            Supprimer l'article 🗑️
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mb-12 shadow-sm">
            <img src="{{ $article->image_url ?? 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&q=80&w=1200' }}" 
                 alt="{{ $article->titre }}" 
                 class="w-full h-auto object-cover">
        </div>

        <div class="content-body text-gray-800 leading-relaxed space-y-6">
            <p class="text-xl font-medium italic border-l-4 border-amber-700 pl-6 my-8 text-gray-700">
                {{ $article->extrait }}
            </p>
            
            <div class="first-letter:text-7xl first-letter:font-serif first-letter:font-bold first-letter:mr-3 first-letter:float-left">
                {!! nl2br(e($article->contenu)) !!}
            </div>
        </div>

        <!-- Partage rapide sur les réseaux sociaux -->
        @php
            $shareUrl = urlencode(url()->current());
            $shareText = urlencode($article->titre . ' - L\'Époque');
        @endphp
        <div class="mt-14 pt-8 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="text-xs uppercase tracking-widest font-bold text-gray-500">Partager cet article :</span>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" onclick="copyArticleLink()" id="copyLinkBtn" class="border border-black px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-black hover:text-white transition-colors">
                    🔗 Copier le lien
                </button>
                <a href="https://api.whatsapp.com/send?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" class="border border-green-700 text-green-800 px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-green-700 hover:text-white transition-colors">
                    WhatsApp
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" class="border border-blue-700 text-blue-800 px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-blue-700 hover:text-white transition-colors">
                    LinkedIn
                </a>
            </div>
        </div>

        <!-- Articles similaires (même catégorie) -->
        @if($relatedArticles->isNotEmpty())
            <section class="mt-16 pt-10 border-t border-gray-200">
                <p class="text-xs uppercase tracking-widest text-amber-700 font-bold mb-1">Poursuivre la lecture</p>
                <h2 class="text-2xl font-serif font-bold mb-6">Dans la même rubrique : {{ $article->categorie }}</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($relatedArticles as $related)
                        <a href="{{ route('article.show', $related->id) }}" class="group bg-white p-3 border border-gray-100 shadow-sm flex flex-col justify-between hover:border-amber-700 transition-colors">
                            <div>
                                <div class="overflow-hidden mb-3 bg-gray-100 aspect-[4/3]">
                                    <img src="{{ $related->image_url ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=600' }}" alt="{{ $related->titre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                <h3 class="font-serif font-bold text-sm text-black line-clamp-2 group-hover:text-amber-800 mb-2">
                                    {{ $related->titre }}
                                </h3>
                            </div>
                            <p class="text-[11px] text-gray-400">⏱️ {{ $related->reading_time }} min • 👁️ {{ $related->views }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Espace Commentaires -->
        <section class="mt-16 pt-10 border-t border-gray-300">
            <h2 class="text-2xl font-serif font-bold mb-6">
                Commentaires ({{ $article->comments->count() }})
            </h2>

            @auth
                <form action="{{ route('comment.store', $article->id) }}" method="POST" class="bg-white p-6 border border-gray-200 shadow-sm mb-10">
                    @csrf
                    <label for="contenu" class="block text-xs font-bold uppercase tracking-widest text-gray-600 mb-2">
                        Participer à la discussion en tant que {{ Auth::user()->name }}
                    </label>
                    <textarea id="contenu" name="contenu" rows="3" required placeholder="Écrivez votre réflexion sur cet article..." class="w-full p-3 border border-gray-300 text-sm focus:border-amber-700 outline-none"></textarea>
                    @error('contenu')
                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                    <div class="mt-4 text-right">
                        <button type="submit" class="bg-black text-white px-6 py-2.5 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                            Publier le commentaire
                        </button>
                    </div>
                </form>
            @else
                <div class="bg-white p-6 border border-gray-200 text-center mb-10">
                    <p class="text-sm text-gray-600 mb-3">Vous souhaitez réagir à cet article ?</p>
                    <a href="{{ route('login') }}" class="inline-block border border-black px-5 py-2 text-xs uppercase tracking-widest font-bold hover:bg-black hover:text-white transition-colors">
                        Se connecter pour commenter
                    </a>
                </div>
            @endauth

            <div class="space-y-6">
                @forelse($article->comments as $comment)
                    <div class="bg-white p-5 border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-start gap-4 mb-2">
                            <div>
                                <a href="{{ route('author.show', $comment->user->id) }}" class="font-bold text-sm text-black hover:text-amber-700 underline">
                                    {{ $comment->user->name }}
                                </a>
                                <span class="text-xs text-gray-400 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>

                            {{-- Suppression autorisée : auteur du commentaire, créateur de l'article ou admin --}}
                            @if(Auth::check() && (Auth::id() === $comment->user_id || Auth::id() === $article->user_id || Auth::user()->role === 'admin'))
                                <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Supprimer ce commentaire ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] uppercase tracking-widest text-red-600 hover:text-red-800 font-bold">
                                        Supprimer 🗑️
                                    </button>
                                </form>
                            @endif
                        </div>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $comment->contenu }}</p>
                    </div>
                @empty
                    <p class="text-sm italic text-gray-500 font-serif">Aucun commentaire pour le moment. Soyez le premier à réagir !</p>
                @endforelse
            </div>
        </section>
    </article>

    <script>
        function copyArticleLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                const btn = document.getElementById('copyLinkBtn');
                btn.textContent = '✓ Lien copié !';
                setTimeout(() => {
                    btn.textContent = '🔗 Copier le lien';
                }, 2500);
            });
        }
    </script>

</body>
</html>