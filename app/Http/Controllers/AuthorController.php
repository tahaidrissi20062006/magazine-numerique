<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    public function show($id)
    {
        $author = User::withCount(['articles' => function ($query) {
            $query->published();
        }])->findOrFail($id);

        $articles = $author->articles()
            ->published()
            ->with('user')
            ->withCount('comments')
            ->latest()
            ->paginate(6);

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $favoriteIds = $user
            ? $user->favorites()->pluck('articles.id')->toArray()
            : [];

        return view('magazine.author', compact('author', 'articles', 'favoriteIds'));
    }

    public function updateBio(Request $request)
    {
        $validated = $request->validate([
            'bio' => 'nullable|string|max:1000',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update([
            'bio' => $validated['bio'],
        ]);

        return back()->with('success', 'Votre biographie a été mise à jour !');
    }
}