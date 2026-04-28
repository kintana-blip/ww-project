@extends('layouts.app')

@section('title', "Résultats de recherche: $query")

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">🔍 Résultats de recherche</h1>
            <p class="text-gray-600">Recherche: "<span class="font-semibold">{{ $query }}</span>"</p>
            <p class="text-sm text-gray-500">{{ $articles->total() }} résultat{{ $articles->total() > 1 ? 's' : '' }} trouvé{{ $articles->total() > 1 ? 's' : '' }}</p>
        </div>

        @if($articles->count())
            <div class="space-y-4">
                @foreach($articles as $article)
                    <article class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-start justify-between mb-3">
                            <a href="{{ route('kb.category', $article->category->slug) }}" class="text-sm font-semibold text-blue-600 hover:underline">
                                {{ $article->category->name }}
                            </a>
                            <span class="text-xs text-gray-500">👁️ {{ $article->views }}</span>
                        </div>
                        
                        <h2 class="text-xl font-bold text-gray-800 mb-2">
                            <a href="{{ route('kb.show', $article->slug) }}" class="hover:text-blue-600">
                                {{ $article->title }}
                            </a>
                        </h2>
                        
                        <p class="text-gray-600 mb-3">{{ Str::limit($article->content, 200) }}</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex flex-wrap gap-2">
                                @foreach($article->tags->take(3) as $tag)
                                    <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">
                                        #{{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                            <a href="{{ route('kb.show', $article->slug) }}" class="text-blue-600 font-semibold hover:underline">
                                Lire →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bg-blue-50 rounded-lg p-8 text-center">
                <p class="text-gray-600 mb-4">Aucun article ne correspond à votre recherche.</p>
                <p class="text-gray-500 text-sm">Essayez avec d'autres mots-clés ou consultez les catégories disponibles.</p>
            </div>
        @endif
    </div>
@endsection
