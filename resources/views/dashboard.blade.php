<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - {{ setting('site_name', "L'Époque") }}</title>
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

    <nav class="py-6 border-b border-gray-200 dark:border-zinc-800 mb-10 bg-white dark:bg-[#1a1a1a]">
        <div class="container mx-auto px-4 max-w-6xl flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <a href="/" class="text-2xl font-serif font-bold text-black dark:text-[#f5f3ee]">{{ setting('site_name', "L'Époque") }}</a>
                <span class="text-xs uppercase tracking-widest px-2.5 py-1 font-bold {{ Auth::user()->isAdmin() ? 'bg-amber-100 text-amber-900 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-gray-100 text-gray-700 dark:bg-zinc-800 dark:text-gray-300' }}">
                    {{ Auth::user()->isAdmin() ? 'Panneau Administrateur' : 'Espace Auteur' }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button type="button" onclick="toggleDarkMode()" id="themeToggleBtn" class="border border-gray-300 dark:border-zinc-700 px-3 py-1.5 text-[11px] uppercase tracking-widest font-bold text-gray-700 dark:text-gray-200">
                    🌙 Mode sombre
                </button>
                <a href="{{ route('author.show', Auth::id()) }}" class="text-xs uppercase tracking-widest font-bold text-gray-600 dark:text-gray-300 hover:text-black dark:hover:text-white">
                    Mon profil public
                </a>
                <a href="{{ route('favorite.index') }}" class="text-xs uppercase tracking-widest font-bold text-amber-800 dark:text-amber-400 hover:underline">
                    🔖 À lire plus tard
                </a>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.settings.edit') }}" class="border border-amber-700 text-amber-800 dark:text-amber-400 px-3 py-1.5 text-xs uppercase tracking-widest font-bold hover:bg-amber-700 hover:text-white transition-colors">
                        ⚙️ Paramètres du site
                    </a>
                @endif
                <a href="{{ route('article.create') }}" class="bg-black dark:bg-amber-700 text-white px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                    + Nouvel article
                </a>
                <a href="/" class="text-xs uppercase tracking-widest font-semibold text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white">
                    ← Accueil
                </a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 max-w-6xl mb-24 space-y-12">

        @if(session('success'))
            <div class="p-4 bg-amber-50 dark:bg-amber-950/50 border-l-4 border-amber-700 text-amber-900 dark:text-amber-200 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-red-50 dark:bg-red-950/50 border-l-4 border-red-600 text-red-900 dark:text-red-200 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        {{-- SECTION RÉSERVÉE EXCLUSIVEMENT À L'ADMINISTRATEUR (role === 'admin') --}}
        @if(Auth::user()->isAdmin() && $stats)
            <section class="space-y-8">
                <div>
                    <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold">Administration globale</p>
                    <h1 class="text-3xl font-serif font-bold text-black dark:text-[#f5f3ee]">Statistiques de {{ setting('site_name', "L'Époque") }}</h1>
                </div>

                <!-- 4 Cartes KPI -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm">
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold">Articles publiés</p>
                        <p class="text-4xl font-serif font-bold text-black dark:text-[#f5f3ee] mt-2">{{ $stats['total_articles'] }}</p>
                    </div>

                    <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm">
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold">Vues cumulées</p>
                        <p class="text-4xl font-serif font-bold text-amber-800 dark:text-amber-400 mt-2">{{ number_format($stats['total_views'], 0, ',', ' ') }}</p>
                    </div>

                    <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm">
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold">Utilisateurs inscrits</p>
                        <p class="text-4xl font-serif font-bold text-black dark:text-[#f5f3ee] mt-2">{{ $stats['total_users'] }}</p>
                    </div>

                    <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm">
                        <p class="text-xs uppercase tracking-widest text-gray-400 font-bold">Commentaires</p>
                        <p class="text-4xl font-serif font-bold text-black dark:text-[#f5f3ee] mt-2">{{ $stats['total_comments'] }}</p>
                    </div>
                </div>

                <!-- Répartition dynamique par catégorie -->
                <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm">
                    <h2 class="text-lg font-serif font-bold mb-4 dark:text-[#f5f3ee]">Répartition des articles par rubrique</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($allCategories as $cat)
                            @php
                                $count = $stats['by_category'][$cat->name] ?? 0;
                                $percent = $stats['total_articles'] > 0 ? round(($count / $stats['total_articles']) * 100) : 0;
                            @endphp
                            <div class="p-4 bg-[#faf9f6] dark:bg-[#121212] border border-gray-100 dark:border-zinc-800">
                                <div class="flex justify-between text-xs font-bold uppercase tracking-wider mb-2">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-amber-800 dark:text-amber-400">{{ $count }} ({{ $percent }}%)</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-zinc-800 h-2">
                                    <div class="bg-amber-700 h-2" @style(['width: ' . $percent . '%'])></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Gestion des rubriques (Catégories dynamiques) -->
                <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold">Architecture éditoriale</p>
                            <h2 class="text-2xl font-serif font-bold text-black dark:text-[#f5f3ee]">Gestion des rubriques ({{ $allCategories->count() }})</h2>
                        </div>

                        <form action="{{ route('admin.categories.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                            @csrf
                            <input type="text" name="name" required placeholder="Nom de la nouvelle rubrique..." class="px-3.5 py-2 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">
                            <button type="submit" class="bg-black dark:bg-amber-700 text-white px-4 py-2 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors whitespace-nowrap">
                                + Ajouter la rubrique
                            </button>
                        </form>
                    </div>

                    @error('name')
                        <p class="text-red-500 text-xs font-semibold mb-4">{{ $message }}</p>
                    @enderror

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-zinc-800 text-xs uppercase tracking-widest text-gray-500">
                                    <th class="py-3 px-3">Nom de la rubrique</th>
                                    <th class="py-3 px-3">Slug</th>
                                    <th class="py-3 px-3 text-center">Articles liés</th>
                                    <th class="py-3 px-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                                @foreach($allCategories as $cat)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-900/50">
                                        <td class="py-3 px-3">
                                            <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="name" value="{{ $cat->name }}" required class="px-2.5 py-1 border border-gray-200 dark:border-zinc-700 bg-transparent focus:border-amber-700 outline-none font-semibold text-sm">
                                                <button type="submit" class="border border-gray-300 dark:border-zinc-700 px-2.5 py-1 text-[10px] uppercase tracking-wider font-bold hover:border-amber-700 hover:text-amber-700 dark:hover:text-amber-400 transition-colors">
                                                    Renommer
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-3 px-3 text-xs text-gray-500 font-mono">{{ $cat->slug }}</td>
                                        <td class="py-3 px-3 text-center font-semibold">{{ $cat->articles_count }}</td>
                                        <td class="py-3 px-3 text-right">
                                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer la rubrique « {{ $cat->name }} » ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="border border-red-300 dark:border-red-800 text-red-600 dark:text-red-400 px-2.5 py-1 text-[11px] uppercase tracking-wider font-bold hover:bg-red-600 hover:text-white transition-colors">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Gestion des comptes utilisateurs -->
                <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm">
                    <div class="mb-6">
                        <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold">Contrôle des accès</p>
                        <h2 class="text-2xl font-serif font-bold text-black dark:text-[#f5f3ee]">Gestion des comptes utilisateurs ({{ $users->count() }})</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-zinc-800 text-xs uppercase tracking-widest text-gray-500">
                                    <th class="py-3 px-3">Utilisateur</th>
                                    <th class="py-3 px-3">Email</th>
                                    <th class="py-3 px-3">Rôle</th>
                                    <th class="py-3 px-3 text-center">Articles</th>
                                    <th class="py-3 px-3">Inscription</th>
                                    <th class="py-3 px-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                                @foreach($users as $account)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-900/50">
                                        <td class="py-3 px-3 font-semibold">
                                            <a href="{{ route('author.show', $account->id) }}" class="hover:text-amber-700 dark:hover:text-amber-400 underline">
                                                {{ $account->name }}
                                            </a>
                                        </td>
                                        <td class="py-3 px-3 text-gray-600 dark:text-gray-400">{{ $account->email }}</td>
                                        <td class="py-3 px-3">
                                            <span class="px-2 py-0.5 text-[11px] uppercase tracking-widest font-bold {{ $account->role === 'admin' ? 'bg-amber-100 text-amber-900 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' }}">
                                                {{ $account->role }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-center font-semibold">{{ $account->articles_count }}</td>
                                        <td class="py-3 px-3 text-xs text-gray-500">{{ $account->created_at->format('d/m/Y') }}</td>
                                        <td class="py-3 px-3 text-right">
                                            @if($account->id !== Auth::id())
                                                <div class="inline-flex items-center gap-2">
                                                    <form action="{{ route('admin.users.role', $account->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="border border-gray-300 dark:border-zinc-700 px-2.5 py-1 text-[11px] uppercase tracking-wider font-bold hover:border-black dark:hover:border-amber-500 transition-colors">
                                                            {{ $account->role === 'admin' ? 'Rétrograder User' : 'Passer Admin' }}
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.users.destroy', $account->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement le compte de {{ $account->name }} et tous ses articles ?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="border border-red-300 dark:border-red-800 text-red-600 dark:text-red-400 px-2.5 py-1 text-[11px] uppercase tracking-wider font-bold hover:bg-red-600 hover:text-white transition-colors">
                                                            Supprimer
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs italic text-gray-400">Compte actuel</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif

        {{-- SECTION PERSONNELLE (VISIBLE PAR TOUS LES UTILISATEURS CONNECTÉS) --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Biographie publique -->
            <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm lg:col-span-1">
                <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold mb-1">Profil public</p>
                <h2 class="text-xl font-serif font-bold mb-4 dark:text-[#f5f3ee]">Ma biographie d'auteur</h2>

                <form action="{{ route('author.bio.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <textarea name="bio" rows="5" placeholder="Présentez-vous aux lecteurs de {{ setting('site_name', "L'Époque") }}..." class="w-full p-3 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-[#121212] dark:text-gray-100 text-sm focus:border-amber-700 outline-none">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="mt-4 w-full bg-black dark:bg-amber-700 text-white py-2.5 text-xs uppercase tracking-widest font-bold hover:bg-amber-800 transition-colors">
                        Enregistrer la biographie
                    </button>
                </form>
            </div>

            <!-- Liste des articles de l'utilisateur connecté -->
            <div class="bg-white dark:bg-[#1a1a1a] p-6 border border-gray-200 dark:border-zinc-800 shadow-sm lg:col-span-2">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-amber-700 dark:text-amber-400 font-bold">Mes publications</p>
                        <h2 class="text-xl font-serif font-bold dark:text-[#f5f3ee]">Mes articles ({{ $myArticles->count() }})</h2>
                    </div>
                </div>

                @if($myArticles->isEmpty())
                    <p class="text-sm italic text-gray-500 dark:text-gray-400 font-serif py-6 text-center">Vous n'avez pas encore publié d'article.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 dark:border-zinc-800 text-xs uppercase tracking-widest text-gray-500">
                                    <th class="py-3 px-2">Titre</th>
                                    <th class="py-3 px-2">Rubrique</th>
                                    <th class="py-3 px-2">Statut</th>
                                    <th class="py-3 px-2 text-center">Vues</th>
                                    <th class="py-3 px-2 text-center">Comm.</th>
                                    <th class="py-3 px-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                                @foreach($myArticles as $art)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-900/50">
                                        <td class="py-3 px-2 font-serif font-bold">
                                            <a href="{{ route('article.show', $art->slug) }}" class="hover:text-amber-800 dark:hover:text-amber-400">
                                                {{ Str::limit($art->titre, 40) }}
                                            </a>
                                        </td>
                                        <td class="py-3 px-2 text-xs uppercase text-amber-700 dark:text-amber-400 font-bold">{{ $art->categorie }}</td>
                                        <td class="py-3 px-2">
                                            <span class="px-2 py-0.5 text-[10px] uppercase tracking-widest font-bold {{ $art->isPublished() ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-900 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                                {{ $art->isPublished() ? 'Publié' : 'Brouillon' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-2 text-center text-gray-600 dark:text-gray-400">{{ $art->views }}</td>
                                        <td class="py-3 px-2 text-center text-gray-600 dark:text-gray-400">{{ $art->comments_count }}</td>
                                        <td class="py-3 px-2 text-right whitespace-nowrap">
                                            <a href="{{ route('article.edit', $art->id) }}" class="text-xs uppercase font-bold text-amber-700 dark:text-amber-400 hover:underline mr-3">
                                                Modifier
                                            </a>
                                            <form action="{{ route('article.destroy', $art->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cet article ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs uppercase font-bold text-red-600 dark:text-red-400 hover:underline">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>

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