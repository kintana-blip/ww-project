@extends('layouts.app')

@section('title', "Admin - {$category->name}")

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('admin.categories.index') }}" class="text-blue-600 hover:underline">← Retour</a>
            <h1 class="text-3xl font-bold text-gray-800 mt-4">{{ $category->icon ?? '📁' }} {{ $category->name }}</h1>
            <p class="text-gray-600">{{ $category->description }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Articles ({{ $category->articles->count() }})</h3>
            
            <div class="space-y-2">
                @forelse($category->articles as $article)
                    <div class="flex items-center justify-between p-3 border-b">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $article->title }}</p>
                            <p class="text-xs text-gray-500">{{ $article->slug }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('kb.show', $article->slug) }}" class="text-blue-600 hover:underline text-sm">Voir</a>
                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="text-orange-600 hover:underline text-sm">Éditer</a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600 text-center py-4">Aucun article dans cette catégorie</p>
                @endforelse
            </div>

            <div class="mt-6 flex gap-3">
                <a href="{{ route('admin.categories.edit', $category->id) }}" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700">
                    Éditer
                </a>
                <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
