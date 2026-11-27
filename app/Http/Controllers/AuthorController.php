<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    public function show($id)
    {
        $author = User::withCount([
            'articles' => fn ($query) => $query->published(),
            'followers',
        ])->findOrFail($id);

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

        $isFollowing = $user
            ? $user->following()->where('author_id', $author->id)->exists()
            : false;

        return view('magazine.author', compact('author', 'articles', 'favoriteIds', 'isFollowing'));
    }

    public function toggleFollow($id)
    {
        $author = User::findOrFail($id);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->id === $author->id) {
            return back()->with('error', 'Vous ne pouvez pas vous abonner à votre propre profil.');
        }

        $attached = $user->following()->toggle($author->id);
        $isNowFollowing = !empty($attached['attached']);

        $message = $isNowFollowing
            ? "Vous suivez désormais {$author->name}."
            : "Vous ne suivez plus {$author->name}.";

        return back()->with('success', $message);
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