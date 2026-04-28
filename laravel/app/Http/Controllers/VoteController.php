<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Article;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    /**
     * Voter si un article est utile/non utile
     */
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'type' => 'required|in:helpful,not_helpful',
        ]);

        // Vérifier si l'utilisateur a déjà voté (par IP)
        $existingVote = Vote::where('article_id', $article->id)
            ->where('ip_address', $request->ip())
            ->first();

        if ($existingVote) {
            $existingVote->update(['type' => $validated['type']]);
            return back()->with('success', 'Vote mis à jour');
        }

        Vote::create([
            'article_id' => $article->id,
            'type' => $validated['type'],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Merci pour votre retour !');
    }
}
