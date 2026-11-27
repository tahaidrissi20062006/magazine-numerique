<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, $articleId)
    {
        $article = Article::findOrFail($articleId);

        $validated = $request->validate([
            'contenu' => 'required|string|min:2|max:1000',
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'article_id' => $article->id,
            'contenu' => $validated['contenu'],
        ]);

        return back()->with('success', 'Votre commentaire a été publié !');
    }

    public function destroy($id)
    {
        $comment = Comment::with('article')->findOrFail($id);

        // Autorisé pour : l'auteur du commentaire, le créateur de l'article OU l'admin
        $isCommentAuthor = Auth::id() === $comment->user_id;
        $isArticleAuthor = Auth::id() === $comment->article->user_id;
        $isAdmin = Auth::user()->role === 'admin';

        if (!$isCommentAuthor && !$isArticleAuthor && !$isAdmin) {
            abort(403, 'Accès refusé : vous ne pouvez pas supprimer ce commentaire.');
        }

        $comment->delete();

        return back()->with('success', 'Commentaire supprimé !');
    }
}