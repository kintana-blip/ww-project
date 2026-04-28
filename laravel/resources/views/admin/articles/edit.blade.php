@extends('layouts.app')

@section('title', 'Éditer un Article')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">✏️ Éditer l'Article</h1>

        <form method="POST" action="{{ route('admin.articles.update', $article->id) }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Titre</label>
                <input type="text" 
                       name="title" 
                       required 
                       value="{{ old('title', $article->title) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('title') border-red-500 @enderror">
                @error('title')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <!-- Category -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Catégorie</label>
                <select name="category_id" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category_id') border-red-500 @enderror">
                    <option value="">Sélectionner une catégorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <!-- Tags -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tags (optionnel)</label>
                <div class="space-y-2 max-h-40 overflow-y-auto border border-gray-300 rounded-lg p-3">
                    @foreach($tags as $tag)
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                   {{ $article->tags->contains($tag->id) ? 'checked' : '' }}
                                   class="rounded">
                            <span class="ml-2 text-gray-700">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('tags')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <!-- Content -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Contenu</label>
                <textarea name="content" 
                          required 
                          rows="10"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('content') border-red-500 @enderror font-mono">{{ old('content', $article->content) }}</textarea>
                @error('content')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <!-- Image -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Image (optionnel)</label>
                @if($article->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="max-h-48 rounded-lg">
                    </div>
                @endif
                <input type="file" 
                       name="image" 
                       accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Max 2MB. Formats: JPG, PNG, GIF</p>
                @error('image')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <!-- Published At -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Date de publication</label>
                <input type="datetime-local" 
                       name="published_at" 
                       value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('published_at')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                    ✓ Mettre à jour
                </button>
                <a href="{{ route('admin.articles.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Annuler
                </a>
                <form method="POST" action="{{ route('admin.articles.destroy', $article->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 font-semibold">
                        🗑️ Supprimer
                    </button>
                </form>
            </div>
        </form>
    </div>
@endsection
