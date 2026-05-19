<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource (publique - accueil KB)
     */
    public function index(Request $request)
    {
        // Si c'est une requête depuis l'admin, afficher tous les articles
        if ($request->routeIs('admin.articles.index')) {
            $articles = Article::with('category', 'tags')
                ->latest('created_at')
                ->paginate(15);
            
            $categories = Category::all();
            
            return view('admin.articles.index', compact('articles', 'categories'));
        }

        // Sinon, afficher les articles publiés pour le public
        $articles = Article::with('category', 'tags')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(12);
        
        $categories = Category::withCount('articles')->get();

        return view('kb.index', compact('articles', 'categories'));
    }

    /**
     * Afficher les articles d'une catégorie
     */
    public function byCategory(Category $category)
    {
        $articles = $category->articles()
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(12);
        
        $categories = Category::withCount('articles')->get();

        return view('kb.category', compact('articles', 'category', 'categories'));
    }

    /**
     * Rechercher dans les articles
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        if (strlen($query) < 2) {
            return redirect()->route('kb.index');
        }

        $articles = Article::with('category', 'tags')
            ->where('published_at', '<=', now())
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('content', 'LIKE', "%{$query}%")
                  ->orWhereHas('tags', function ($tagQ) use ($query) {
                      $tagQ->where('name', 'LIKE', "%{$query}%");
                  });
            })
            ->latest('published_at')
            ->paginate(12);

        return view('kb.search', compact('articles', 'query'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.articles.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array',
            'image' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $article = Article::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'content' => $validated['content'],
            'published_at' => $validated['published_at'] ?? now(),
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $article->update(['image' => $path]);
        }

        if ($request->has('tags')) {
            $article->tags()->sync($request->input('tags'));
        }

        return redirect()->route('admin.articles.show', $article)->with('success', 'Article créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        // Si c'est une requête depuis l'admin, afficher l'article en mode édition
        if (request()->routeIs('admin.articles.show')) {
            $article = Article::with('category', 'tags', 'comments')
                ->where('id', $slug)
                ->orWhere('slug', $slug)
                ->firstOrFail();

            return view('admin.articles.show', compact('article'));
        }

        // Sinon, afficher l'article pour le public
        $article = Article::with('category', 'tags', 'comments')
            ->where('slug', $slug)
            ->firstOrFail();

        // Incrémenter les vues
        $article->increment('views');

        $approvedComments = $article->comments()->where('approved', true)->latest()->get();
        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->limit(3)
            ->get();

        return view('kb.show', compact('article', 'approvedComments', 'relatedArticles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.articles.edit', compact('article', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'array',
            'image' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $article->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'content' => $validated['content'],
            'published_at' => $validated['published_at'] ?? $article->published_at,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $article->update(['image' => $path]);
        }

        if ($request->has('tags')) {
            $article->tags()->sync($request->input('tags'));
        }

        return redirect()->route('admin.articles.show', $article)->with('success', 'Article mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Article supprimé avec succès');
    }
}
