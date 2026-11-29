<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À lire plus tard - {{ setting('site_name', "L'Époque") }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
    @include('partials.brand-head')
</head>
<body class="bg-[#faf9f6] text-gray-800 font-sans antialiased">

    <nav class="py-6 border-b border-gray-200 mb-12">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-serif font-bold">{{ setting('site_name', "L'Époque") }}</a>
            <a href="/" class="text-sm uppercase tracking-widest font-semibold hover:text-amber-800 transition-colors">← Retour à l'accueil</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-6xl mb-24">
        <div class="text-center mb-12">
            <p class="text-xs uppercase tracking-widest text-amber-700 font-bold mb-2">Ma liste de lecture</p>
            <h1 class="text-4xl font-serif font-bold text-black">Articles à lire plus tard</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @forelse($articles as $article)
                <article class="group bg-white p-4 border border-gray-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="relative overflow-hidden mb-4 bg-gray-100 aspect-[4/3] border border-gray-200">
                            <img src="{{ $article->image_url ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800' }}" alt="{{ $article->titre }}" class="w-full h-full object-cover">
                        </div>

                        <div class="flex justify-between items-center mb-2">
                            <p class="text-xs uppercase tracking-widest text-amber-700 font-bold">{{ $article->categorie }}</p>
                            @if($article->user)
                                <a href="{{ route('author.show', $article->user->id) }}" class="text-[11px] text-gray-600 underline hover:text-amber-700">
                                    Par {{ $article->user->name }}
                                </a>
                            @endif
                        </div>

                        <h3 class="text-xl font-serif font-bold text-black mb-2 line-clamp-2">{{ $article->titre }}</h3>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4">{{ $article->extrait }}</p>
                    </div>

                    <div class="mt-4 flex justify-between items-center border-t border-gray-100 pt-4">
                        <a href="{{ route('article.show', $article->slug) }}" class="text-sm font-bold border-b border-black pb-1 hover:text-amber-700">
                            Lire la suite
                        </a>

                        <form action="{{ route('favorite.toggle', $article->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs uppercase tracking-widest text-red-600 hover:text-red-800 font-bold">
                                Retirer ✕
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="italic text-gray-500 font-serif text-lg mb-4">Votre liste de lecture est vide pour le moment.</p>
                    <a href="/" class="inline-block border border-black px-5 py-2 text-xs uppercase tracking-widest font-bold hover:bg-black hover:text-white transition-colors">
                        Explorer les articles
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    </main>

</body>
</html>