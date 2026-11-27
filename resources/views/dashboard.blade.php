<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mon Espace L\'Époque') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-amber-50 border-l-4 border-amber-700 text-amber-900 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ Auth::user()->name }}</h3>
                        <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('author.show', Auth::id()) }}" class="px-4 py-2 bg-gray-900 text-white text-xs uppercase tracking-widest font-bold rounded">
                            Voir mon profil public
                        </a>
                        <a href="{{ route('favorite.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-xs uppercase tracking-widest font-bold rounded">
                            🔖 À lire plus tard
                        </a>
                    </div>
                </div>

                <form action="{{ route('author.bio.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label for="bio" class="block text-sm font-bold text-gray-700 mb-2">Ma biographie d'auteur</label>
                    <textarea id="bio" name="bio" rows="4" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('bio', Auth::user()->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <div class="mt-4">
                        <button type="submit" class="px-5 py-2 bg-amber-800 text-white text-xs uppercase tracking-widest font-bold rounded hover:bg-amber-900">
                            Enregistrer la biographie
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>