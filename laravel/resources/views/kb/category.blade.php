@extends('layouts.app')

@section('title', "Catégorie: {$category->name}")

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg p-8 mb-8">
            <h1 class="text-4xl font-bold mb-2">{{ $category->icon ?? '📁' }} {{ $category->name }}</h1>
            <p class="text-blue-100">{{ $category->description }}</p>
            <p class="text-sm text-blue-200 mt-2">{{ $articles->total() }} article{{ $articles->total() > 1 ? 's' : '' }}</p>
        </div>

        @if($articles->count())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @foreach($articles as $article)
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center">
                                <span class="text-4xl">📄</span>
                            </div>
                        @endif
                        
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-gray-500">👁️ {{ $article->views }}</span>
                                <span class="text-xs text-gray-500">{{ $article->published_at?->format('d/m/Y') }}</span>
                            </div>
                            
                            <h2 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">
                                <a href="{{ route('kb.show', $article->slug) }}" class="hover:text-blue-600">
                                    {{ $article->title }}
                                </a>
                            </h2>
                            
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($article->content, 100) }}</p>
                            
                            <!-- Tags -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach($article->tags->take(3) as $tag)
                                    <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">
                                        #{{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                            
                            <a href="{{ route('kb.show', $article->slug) }}" class="text-blue-600 font-semibold hover:underline">
                                Lire la suite →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mb-8">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bg-blue-50 rounded-lg p-8 text-center">
                <p class="text-gray-600">Aucun article dans cette catégorie pour le moment.</p>
            </div>
        @endif

        <a href="{{ route('kb.index') }}" class="text-blue-600 hover:underline font-semibold">
            ← Retour à l'accueil
        </a>
    </div>
@endsection
