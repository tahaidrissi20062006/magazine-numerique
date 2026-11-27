<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $author->name }} - Profil Auteur | L'Époque</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#faf9f6] text-gray-800 font-sans antialiased">

    <nav class="py-6 border-b border-gray-200 mb-12">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-serif font-bold">L'Époque</a>
            <a href="/" class="text-sm uppercase tracking-widest font-semibold hover:text-amber-800 transition-colors">← Retour à l'accueil</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-6xl mb-24">

        @if(session('success'))
            <div class="mb-8 p-4 bg-amber-50 border-l-4 border-amber-700 text-amber-900 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- En-tête Profil Auteur -->
        <section class="bg-white p-8 border border-gray-200 shadow-sm mb-14 max-w-3xl mx-auto text-center">
            <span class="text-xs uppercase tracking-widest font-bold {{ $author->role === 'admin' ? 'text-amber-700' : 'text-gray-500' }}">
                {{ $author->role === 'admin' ? 'Architecte & Rédacteur en chef' : 'Contributeur L\'Époque' }}
            </span>
            <h1 class="text-4xl font-serif font-bold text-black mt-2 mb-3">{{ $author->name }}</h1>
            <p class="text-xs uppercase tracking-widest font-semibold text-amber-800 mb-6">
                {{ $author->articles_count }} {{ $author->articles_count > 1 ? 'articles publiés' : 'article publié' }}
            </p>

            <p class="text-gray-600 italic font-serif leading-relaxed max-w-xl mx-auto">
                {{ $author->bio ?: "Cet auteur n'a pas encore rédigé sa biographie." }}
            </p>

            {{-- Formulaire d'édition de la bio visible uniquement par le propriétaire du profil --}}
            @if(Auth::check() && Auth::id() === $author->id)
                <form action="{{ route('author.bio.update') }}" method="POST" class="mt-8 pt-6 border-t border-gray-100 text-left">
                    @csrf
                    @method('PUT')
                    <label for="bio" class="block text-xs uppercase tracking-widest font-bold text-gray-600 mb-2">
                        Modifier ma biographie publique
                    </label>
                    <textarea id="bio" name="bio" rows="3" placeholder="Présentez-vous en quelques lignes aux lecteurs de L'Époque..." class="w-full p-3 border border-gray-300 text-sm focus:border-amber-700 outline-none">{{ old('bio', $author->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 text-right">
                        <button type="submit" class="bg-black text-white px-5 py-2 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                            Enregistrer ma biographie
                        </button>
                    </div>
                </form>
            @endif
        </section>

        <h2 class="text-2xl font-serif font-bold mb-8">Publications de {{ $author->name }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @forelse($articles as $article)
                <article class="group bg-white p-4 border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="relative overflow-hidden mb-4 bg-gray-100 aspect-[4/3] border border-gray-200">
                            <img src="{{ $article->image_url ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800' }}" alt="{{ $article->titre }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <p class="text-xs uppercase tracking-widest text-amber-700 font-bold mb-2">{{ $article->categorie }}</p>
                        <h3 class="text-xl font-serif font-bold text-black mb-2 line-clamp-2">{{ $article->titre }}</h3>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4">{{ $article->extrait }}</p>
                    </div>

                    <div class="mt-4 flex justify-between items-center border-t border-gray-100 pt-4">
                        <a href="{{ route('article.show', $article->slug) }}" class="text-sm font-bold border-b border-black pb-1 hover:text-amber-700">
                            Lire la suite
                        </a>
                        <span class="text-xs text-gray-400">{{ $article->created_at->format('d/m/Y') }}</span>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center italic text-gray-500 font-serif">Aucun article publié pour le moment.</p>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    </main>

</body>
</html>