@extends('layouts.app')

@section('title', 'Knowledge Base - Accueil')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Catégories -->
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h3 class="text-lg font-bold text-gray-800 mb-4">📁 Catégories</h3>
                <div class="space-y-2">
                    <a href="{{ route('kb.index') }}" class="block px-4 py-2 rounded hover:bg-blue-50 text-gray-700 font-medium">
                        📰 Tous les articles
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('kb.category', $category->slug) }}" 
                           class="block px-4 py-2 rounded hover:bg-blue-50 text-gray-700">
                            {{ $category->icon ?? '📁' }} {{ $category->name }}
                            <span class="text-sm text-gray-500">({{ $category->articles_count }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="lg:col-span-3">
            <!-- Barre de Recherche -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <form method="GET" action="{{ route('kb.search') }}" class="flex gap-3">
                    <input type="text" 
                           name="q" 
                           placeholder="🔍 Rechercher dans la knowledge base..." 
                           value="{{ request('q') }}"
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Rechercher</button>
                </form>
            </div>

            <!-- Articles Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($articles as $article)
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
                                <a href="{{ route('kb.category', $article->category->slug) }}" class="text-xs font-semibold text-blue-600 hover:underline">
                                    {{ $article->category->name }}
                                </a>
                                <span class="text-xs text-gray-500">👁️ {{ $article->views }}</span>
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
                @empty
                    <div class="col-span-2 bg-blue-50 rounded-lg p-8 text-center">
                        <p class="text-gray-600">Aucun article trouvé. Revenez bientôt ! 📚</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        </main>
    </div>
@endsection
