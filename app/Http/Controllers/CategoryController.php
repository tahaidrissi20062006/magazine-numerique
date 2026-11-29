<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        /** @var \App\Models\User|null $user */
    $user = Auth::user();
    abort_unless($user && $user->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:60|unique:categories,name',
        ], [
            'name.required' => 'Le nom de la rubrique est obligatoire.',
            'name.unique' => 'Cette rubrique existe déjà.',
        ]);

        Category::create([
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['name']),
        ]);
        Category::clearCache();

        return redirect()->route('dashboard')->with('success', 'Nouvelle rubrique ajoutée avec succès.');
    }

    public function update(Request $request, Category $category)
    {
        /** @var \App\Models\User|null $user */
    $user = Auth::user();
    abort_unless($user && $user->isAdmin(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:60|unique:categories,name,' . $category->id,
        ], [
            'name.required' => 'Le nom de la rubrique est obligatoire.',
            'name.unique' => 'Une autre rubrique porte déjà ce nom.',
        ]);

        $oldName = $category->name;
        $newName = trim($validated['name']);

        $category->update([
            'name' => $newName,
            'slug' => Str::slug($newName),
        ]);

        if ($oldName !== $newName) {
            Article::where('categorie', $oldName)->update(['categorie' => $newName]);
        }
        Category::clearCache();

        return redirect()->route('dashboard')->with('success', 'Rubrique mise à jour avec succès.');
    }

    public function destroy(Category $category)
    {
       /** @var \App\Models\User|null $user */
        $user = Auth::user();
        abort_unless($user && $user->isAdmin(), 403);


        if ($category->articles()->exists()) {
            Category::clearCache();
            return redirect()->route('dashboard')->with('error', "Impossible de supprimer « {$category->name} » car des articles y sont encore rattachés.");
        }

        $category->delete();
        Category::clearCache();

        return redirect()->route('dashboard')->with('success', 'Rubrique supprimée avec succès.');
    }
}