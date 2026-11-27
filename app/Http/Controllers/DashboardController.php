<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Articles de l'utilisateur connecté
        $myArticles = $user->articles()
            ->withCount('comments')
            ->latest()
            ->get();

        // Données réservées EXCLUSIVEMENT à l'administrateur
        $stats = null;
        $users = collect();

        if ($user->isAdmin()) {
            $stats = [
                'total_articles' => Article::count(),
                'total_views'    => Article::sum('views'),
                'total_users'    => User::count(),
                'total_comments' => Comment::count(),
                'by_category'    => Article::selectRaw('categorie, COUNT(*) as total')
                    ->groupBy('categorie')
                    ->pluck('total', 'categorie')
                    ->toArray(),
            ];

            $users = User::withCount('articles')->latest()->get();
        }

        return view('dashboard', compact('user', 'myArticles', 'stats', 'users'));
    }

    public function toggleRole($id)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();

        if (!$currentUser->isAdmin()) {
            abort(403, 'Accès refusé : action réservée aux administrateurs.');
        }

        $targetUser = User::findOrFail($id);

        if ($targetUser->id === $currentUser->id) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $targetUser->role = $targetUser->role === 'admin' ? 'user' : 'admin';
        $targetUser->save();

        return back()->with('success', "Le rôle de {$targetUser->name} a été mis à jour ({$targetUser->role}).");
    }

    public function destroyUser($id)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();

        if (!$currentUser->isAdmin()) {
            abort(403, 'Accès refusé : action réservée aux administrateurs.');
        }

        $targetUser = User::findOrFail($id);

        if ($targetUser->id === $currentUser->id) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte administrateur.');
        }

        $targetUser->delete();

        return back()->with('success', "Le compte de {$targetUser->name} a été supprimé.");
    }
}