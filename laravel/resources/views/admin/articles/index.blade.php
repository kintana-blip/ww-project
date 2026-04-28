@extends('layouts.app')

@section('title', 'Gérer les Articles')

@section('content')
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-800">📝 Gérer les Articles</h1>
            <a href="{{ route('admin.articles.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                ➕ Nouvel Article
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Titre</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Catégorie</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Vues</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Statut</th>
                        <th class="px-6 py-3 text-right text-sm font-bold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Article::latest()->paginate(10) as $article)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ Str::limit($article->title, 30) }}</p>
                                    <p class="text-xs text-gray-500">{{ $article->slug }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-sm">{{ $article->category->name }}</td>
                            <td class="px-6 py-3 text-sm text-gray-600">👁️ {{ $article->views }}</td>
                            <td class="px-6 py-3">
                                @if($article->published_at && $article->published_at <= now())
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">Publié</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">Brouillon</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('kb.show', $article->slug) }}" class="text-blue-600 hover:underline text-sm mr-3">Voir</a>
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="text-orange-600 hover:underline text-sm mr-3">Éditer</a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $article->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Aucun article. <a href="{{ route('admin.articles.create') }}" class="text-blue-600 hover:underline">Créer un article</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ \App\Models\Article::latest()->paginate(10)->links() }}
        </div>
    </div>
@endsection
