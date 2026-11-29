<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres du site - {{ setting('site_name', "L'Époque") }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    @include('partials.brand-head')
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#faf9f6] dark:bg-[#121212] text-gray-800 dark:text-[#eceae4] font-sans antialiased transition-colors duration-300">

    <nav class="py-6 border-b border-gray-200 dark:border-zinc-800 mb-10 bg-white dark:bg-[#1a1a1a]">
        <div class="container mx-auto px-4 max-w-4xl flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <a href="/" class="text-2xl font-serif font-bold text-black dark:text-[#f5f3ee]">
                    {{ setting('site_name', "L'Époque") }}
                </a>
                <span class="text-xs uppercase tracking-widest px-2.5 py-1 font-bold bg-amber-100 text-amber-900 dark:bg-amber-900/40 dark:text-amber-300">
                    Configuration CMS
                </span>
            </div>

            <div class="flex items-center gap-4">
                <button type="button" onclick="toggleDarkMode()" id="themeToggleBtn" class="border border-gray-300 dark:border-zinc-700 px-3 py-1.5 text-[11px] uppercase tracking-widest font-bold text-gray-700 dark:text-gray-200">
                    🌙 Mode sombre
                </button>
                <a href="{{ route('dashboard') }}" class="text-xs uppercase tracking-widest font-bold text-gray-600 dark:text-gray-300 hover:text-black dark:hover:text-white">
                    ← Retour au Dashboard
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-4xl mb-24">
        <div class="mb-8">
            <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold">Personnalisation White-Label</p>
            <h1 class="text-3xl font-serif font-bold text-black dark:text-[#f5f3ee]">Identité & Apparence du Magazine</h1>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-amber-50 dark:bg-amber-950/50 border-l-4 border-amber-700 text-amber-900 dark:text-amber-200 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-[#1a1a1a] p-8 border border-gray-200 dark:border-zinc-800 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="site_name" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Nom du magazine *
                    </label>
                    <input type="text" id="site_name" name="site_name" value="{{ old('site_name', setting('site_name', "L'Époque")) }}" required class="w-full px-4 py-2.5 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">
                    @error('site_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="contact_email" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Email de contact officiel
                    </label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', setting('contact_email', 'contact@lepoque.ma')) }}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">
                    @error('contact_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="site_tagline" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Sur-titre éditorial (Tagline)
                    </label>
                    <input type="text" id="site_tagline" name="site_tagline" value="{{ old('site_tagline', setting('site_tagline', 'Art, Culture & Style de vie')) }}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">
                </div>

                <div>
                    <label for="site_subtitle" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Sous-titre de l'en-tête
                    </label>
                    <input type="text" id="site_subtitle" name="site_subtitle" value="{{ old('site_subtitle', setting('site_subtitle', 'Votre dose quotidienne de culture française')) }}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100 dark:border-zinc-800">
                <div>
                    <label for="logo" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Logo du site (PNG, SVG, WebP — optionnel)
                    </label>
                    <input type="file" id="logo" name="logo" accept="image/*" class="w-full text-sm text-gray-600 dark:text-gray-300">
                    @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                    @if(setting('logo_path'))
                        <div class="mt-3 p-3 bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 flex items-center justify-between">
                            <img src="{{ asset(setting('logo_path')) }}" alt="Logo actuel" class="h-10 object-contain">
                            <label class="inline-flex items-center gap-2 text-xs text-red-600 font-semibold cursor-pointer">
                                <input type="checkbox" name="remove_logo" value="1">
                                Supprimer le logo
                            </label>
                        </div>
                    @endif
                </div>

                <div>
                    <label for="favicon" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Favicon (Icône d'onglet)
                    </label>
                    <input type="file" id="favicon" name="favicon" accept=".ico,.png,.svg,.webp,.jpg" class="w-full text-sm text-gray-600 dark:text-gray-300">
                    @error('favicon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                    @if(setting('favicon_path'))
                        <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                            <img src="{{ asset(setting('favicon_path')) }}" alt="Favicon" class="w-5 h-5">
                            <span>Icône active</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100 dark:border-zinc-800">
                <div>
                    <label for="primary_color" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Couleur principale d'accentuation
                    </label>
                    <div class="flex items-center gap-3">
                        <input type="color" id="primary_color" name="primary_color" value="{{ old('primary_color', setting('primary_color', '#b45309')) }}" class="h-10 w-16 border border-gray-300 dark:border-zinc-700 cursor-pointer bg-transparent">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Par défaut : Ambre éditorial (#b45309)</span>
                    </div>
                </div>

                <div>
                    <label for="footer_text" class="block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Texte du pied de page (Footer)
                    </label>
                    <input type="text" id="footer_text" name="footer_text" value="{{ old('footer_text', setting('footer_text', "© 2026 L'Époque. Tous droits réservés.")) }}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="bg-black dark:bg-amber-700 text-white px-8 py-3 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                    Enregistrer la configuration
                </button>
            </div>
        </form>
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