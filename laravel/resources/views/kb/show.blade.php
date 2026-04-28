@extends('layouts.app')

@section('title', $article->title)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-4 sticky top-24">
                <a href="{{ route('kb.category', $article->category->slug) }}" class="text-blue-600 hover:underline text-sm">
                    ← {{ $article->category->name }}
                </a>
                
                <!-- Statistiques -->
                <div class="mt-6 space-y-3 border-t pt-4">
                    <div class="text-sm">
                        <span class="text-gray-600">👁️ Vues:</span>
                        <span class="font-bold text-gray-800">{{ $article->views }}</span>
                    </div>
                    <div class="text-sm">
                        <span class="text-gray-600">📅 Publié:</span>
                        <span class="font-bold text-gray-800">{{ $article->published_at?->format('d/m/Y') }}</span>
                    </div>
                    <div class="text-sm">
                        <span class="text-gray-600">💬 Commentaires:</span>
                        <span class="font-bold text-gray-800">{{ $approvedComments->count() }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Article Content -->
        <main class="lg:col-span-3">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-8 mb-6">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $article->title }}</h1>
                
                <!-- Tags -->
                @if($article->tags->count())
                    <div class="flex flex-wrap gap-2 mb-6">
                        @foreach($article->tags as $tag)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                #{{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <!-- Contenu -->
                <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                    {!! nl2br(e($article->content)) !!}
                </div>
            </div>

            <!-- Vote Section -->
            <div class="bg-blue-50 rounded-lg p-6 mb-6 text-center">
                <p class="text-gray-700 font-semibold mb-3">Cet article vous a-t-il été utile ?</p>
                <div class="flex gap-3 justify-center">
                    <form method="POST" action="{{ route('kb.vote', $article->id) }}" class="inline">
                        @csrf
                        <input type="hidden" name="type" value="helpful">
                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                            👍 Oui, très utile
                        </button>
                    </form>
                    <form method="POST" action="{{ route('kb.vote', $article->id) }}" class="inline">
                        @csrf
                        <input type="hidden" name="type" value="not_helpful">
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                            👎 Non, pas utile
                        </button>
                    </form>
                </div>
            </div>

            <!-- Related Articles -->
            @if($relatedArticles->count())
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">📖 Articles similaires</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($relatedArticles as $related)
                            <a href="{{ route('kb.show', $related->slug) }}" class="bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition">
                                <h4 class="font-bold text-gray-800 line-clamp-2 hover:text-blue-600">{{ $related->title }}</h4>
                                <p class="text-sm text-gray-600 mt-2">{{ Str::limit($related->content, 80) }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Comments Section -->
            <div class="bg-white rounded-lg shadow-md p-8 mb-6">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">💬 Commentaires</h3>

                <!-- Approved Comments -->
                @if($approvedComments->count())
                    <div class="space-y-4 mb-8 pb-8 border-b">
                        @foreach($approvedComments as $comment)
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <strong class="text-gray-800">{{ $comment->name }}</strong>
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700">{{ $comment->content }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Add Comment Form -->
                <h4 class="font-bold text-gray-800 mb-4">Ajouter un commentaire</h4>
                <form method="POST" action="{{ route('kb.comment.store', $article->id) }}" class="space-y-4">
                    @csrf
                    
                    <div>
                        <input type="text" 
                               name="name" 
                               placeholder="Votre nom" 
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('name') }}">
                        @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <input type="email" 
                               name="email" 
                               placeholder="Votre email" 
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('email') }}">
                        @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <textarea name="content" 
                                  placeholder="Votre commentaire..." 
                                  rows="4" 
                                  required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('content') }}</textarea>
                        @error('content')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                        Publier mon commentaire
                    </button>
                </form>
            </div>
        </main>
    </div>
@endsection
