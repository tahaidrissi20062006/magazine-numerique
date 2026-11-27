<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Article - L'Époque</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#faf9f6] text-gray-900 antialiased font-sans">

    <nav class="py-6 border-b border-gray-200 mb-10">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-serif font-bold">L'Époque</a>
            <a href="{{ route('article.show', $article->id) }}" class="text-sm uppercase tracking-widest font-semibold hover:text-amber-800 transition-colors">← Retour à l'article</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-2xl mb-24">
        <h1 class="text-4xl font-serif font-bold mb-8 text-center">Modifier l'article</h1>

        <form action="{{ route('article.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 shadow-sm border border-gray-100">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="titre" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Titre de l'article (العنوان)</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre', $article->titre) }}" required class="w-full px-4 py-3 border border-gray-300 focus:border-amber-700 focus:ring-1 focus:ring-amber-700 outline-none transition-colors">
                @error('titre')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="image_url" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Lien de l'image (رابط الصورة)</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $article->image_url) }}" class="w-full px-4 py-3 border border-gray-300 focus:border-amber-700 focus:ring-1 focus:ring-amber-700 outline-none transition-colors" placeholder="https://images.unsplash.com/...">
                @error('image_url')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="categorie" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Catégorie (القسم)</label>
                <select id="categorie" name="categorie" required class="w-full px-4 py-3 border border-gray-300 focus:border-amber-700 focus:ring-1 focus:ring-amber-700 outline-none transition-colors bg-white">
                    <option value="Culture" {{ old('categorie', $article->categorie) === 'Culture' ? 'selected' : '' }}>Culture</option>
                    <option value="Mode" {{ old('categorie', $article->categorie) === 'Mode' ? 'selected' : '' }}>Mode</option>
                    <option value="Art" {{ old('categorie', $article->categorie) === 'Art' ? 'selected' : '' }}>Art</option>
                    <option value="Style de vie" {{ old('categorie', $article->categorie) === 'Style de vie' ? 'selected' : '' }}>Style de vie</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="extrait" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Extrait (المقتطف)</label>
                <textarea id="extrait" name="extrait" rows="3" required class="w-full px-4 py-3 border border-gray-300 focus:border-amber-700 focus:ring-1 focus:ring-amber-700 outline-none transition-colors">{{ old('extrait', $article->extrait) }}</textarea>
                @error('extrait')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="contenu" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Contenu complet (المحتوى الكامل)</label>
                <textarea id="contenu" name="contenu" rows="10" required class="w-full px-4 py-3 border border-gray-300 focus:border-amber-700 focus:ring-1 focus:ring-amber-700 outline-none transition-colors">{{ old('contenu', $article->contenu) }}</textarea>
                @error('contenu')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-center mt-8">
                <button type="submit" class="bg-black text-white px-8 py-3 font-bold uppercase tracking-widest hover:bg-amber-800 transition-colors">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </main>

</body>
</html>