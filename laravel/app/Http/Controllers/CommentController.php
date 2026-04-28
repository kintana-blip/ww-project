<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Stocker un commentaire sur un article
     */
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'content' => $validated['content'],
            'approved' => false,
        ]);

        return back()->with('success', 'Merci pour votre commentaire ! Il sera publié après modération.');
    }

    /**
     * Approuver un commentaire (admin)
     */
    public function approve(Comment $comment)
    {
        $comment->update(['approved' => true]);

        return back()->with('success', 'Commentaire approuvé');
    }

    /**
     * Rejeter/supprimer un commentaire (admin)
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Commentaire supprimé');
    }
}
