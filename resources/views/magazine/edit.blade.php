<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Article - {{ setting('site_name', "L'Époque") }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
        .ql-editor { min-height: 280px; font-family: 'Inter', sans-serif; font-size: 1rem; line-height: 1.75; }
        .dark .ql-toolbar.ql-snow { background-color: #1f1f23; border-color: #3f3f46; }
        .dark .ql-container.ql-snow { background-color: #121212; border-color: #3f3f46; color: #eceae4; }
        .dark .ql-snow .ql-stroke { stroke: #d4d4d8; }
        .dark .ql-snow .ql-fill { fill: #d4d4d8; }
        .dark .ql-snow .ql-picker { color: #d4d4d8; }
        .dark .ql-snow .ql-picker-options { background-color: #1f1f23; border-color: #3f3f46; }
    </style>
    @include('partials.brand-head')
</head>
<body class="bg-[#faf9f6] dark:bg-[#121212] text-gray-900 dark:text-[#eceae4] antialiased font-sans transition-colors duration-300">

    <nav class="py-6 border-b border-gray-200 dark:border-zinc-800 mb-10 bg-white dark:bg-[#1a1a1a]">
        <div class="container mx-auto px-4 max-w-4xl flex justify-between items-center">
            <a href="/" class="text-2xl font-serif font-bold dark:text-[#f5f3ee]">{{ setting('site_name', "L'Époque") }}</a>
            <div class="flex items-center gap-4">
                <button type="button" onclick="toggleDarkMode()" id="themeToggleBtn" class="border border-gray-300 dark:border-zinc-700 px-3 py-1.5 text-[11px] uppercase tracking-widest font-bold text-gray-700 dark:text-gray-200">
                    🌙 Mode sombre
                </button>
                <a href="{{ route('article.show', $article->slug) }}" class="text-sm uppercase tracking-widest font-semibold hover:text-amber-800 dark:hover:text-amber-400 transition-colors">← Retour à l'article</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-3xl mb-24">
        <h1 class="text-4xl font-serif font-bold mb-8 text-center dark:text-[#f5f3ee]">Modifier l'article</h1>

        <form id="articleEditForm" action="{{ route('article.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-[#1a1a1a] p-8 shadow-sm border border-gray-100 dark:border-zinc-800">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="titre" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Titre de l'article</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre', $article->titre) }}" required class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 focus:border-amber-700 outline-none transition-colors">
                @error('titre')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="categorie" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Rubrique</label>
                    <select id="categorie" name="categorie" required class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 focus:border-amber-700 outline-none transition-colors">
                        @foreach($allCategories as $cat)
                            <option value="{{ $cat->name }}" {{ old('categorie', $article->categorie) === $cat->name ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie')
                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Statut de publication</label>
                    <select id="status" name="status" required class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 focus:border-amber-700 outline-none transition-colors">
                        <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>🟢 Publié sur le magazine</option>
                        <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>📝 Brouillon (privé)</option>
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label for="image_url" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Lien de l'image de couverture (HTTPS)</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url', str_starts_with((string) $article->image_url, 'data:image/') ? '' : $article->image_url) }}" class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 focus:border-amber-700 outline-none transition-colors" placeholder="https://images.unsplash.com/...">
                @if(str_starts_with((string) $article->image_url, 'data:image/'))
                    <p class="text-xs text-amber-700 dark:text-amber-400 mt-1">✓ Une image importée depuis votre appareil est actuellement enregistrée.</p>
                @endif
                @error('image_url')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="image" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Ou importer une nouvelle image (JPG, PNG, WEBP — max 1,5 Mo)</label>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="w-full px-4 py-2.5 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none transition-colors">
                @error('image')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="extrait" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Chapô / Extrait</label>
                <textarea id="extrait" name="extrait" rows="3" required class="w-full px-4 py-3 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 focus:border-amber-700 outline-none transition-colors">{{ old('extrait', $article->extrait) }}</textarea>
                @error('extrait')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Corps de l'article</label>
                <input type="hidden" name="contenu" id="contenu-input" value="{{ old('contenu', $article->contenu) }}">
                <div id="quill-editor">{!! old('contenu') ? old('contenu') : $article->formatted_content !!}</div>
                @error('contenu')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-center mt-8">
                <button type="submit" class="bg-black dark:bg-amber-700 text-white px-8 py-3 font-bold uppercase tracking-widest hover:bg-amber-800 dark:hover:bg-amber-600 transition-colors">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <script>
        const quill = new Quill('#quill-editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote'],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    ['clean']
                ]
            }
        });

        const form = document.getElementById('articleEditForm');
        const hiddenInput = document.getElementById('contenu-input');

        form.addEventListener('submit', function () {
            hiddenInput.value = quill.getText().trim().length === 0 ? '' : quill.root.innerHTML;
        });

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