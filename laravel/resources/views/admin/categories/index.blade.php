@extends('layouts.app')

@section('title', 'Gérer les Catégories')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-800">📂 Gérer les Catégories</h1>
            <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                ➕ Nouvelle Catégorie
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($categories as $category)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">
                                {{ $category->icon ?? '📁' }} {{ $category->name }}
                            </h3>
                            <p class="text-sm text-gray-500">{{ $category->articles_count }} article(s)</p>
                        </div>
                    </div>
                    
                    @if($category->description)
                        <p class="text-gray-600 mb-4 text-sm">{{ $category->description }}</p>
                    @endif

                    <div class="flex gap-3">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-orange-600 hover:underline text-sm font-semibold">Éditer</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm font-semibold">Supprimer</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-blue-50 rounded-lg p-8 text-center">
                    <p class="text-gray-600">Aucune catégorie. <a href="{{ route('admin.categories.create') }}" class="text-blue-600 hover:underline">Créer une catégorie</a></p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
