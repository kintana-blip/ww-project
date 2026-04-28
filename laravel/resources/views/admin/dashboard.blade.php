@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-800 mb-8">⚙️ Dashboard Admin</h1>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600">Articles</p>
                        <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Article::count() }}</p>
                    </div>
                    <span class="text-4xl">📄</span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600">Catégories</p>
                        <p class="text-3xl font-bold text-green-600">{{ \App\Models\Category::count() }}</p>
                    </div>
                    <span class="text-4xl">📁</span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600">Commentaires</p>
                        <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Comment::count() }}</p>
                    </div>
                    <span class="text-4xl">💬</span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600">Votes</p>
                        <p class="text-3xl font-bold text-orange-600">{{ \App\Models\Vote::count() }}</p>
                    </div>
                    <span class="text-4xl">👍</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('admin.articles.create') }}" class="bg-blue-600 text-white rounded-lg shadow-md p-6 hover:shadow-lg hover:bg-blue-700 transition">
                <h3 class="text-xl font-bold mb-2">➕ Créer un Article</h3>
                <p class="text-blue-100">Ajouter un nouveau document à la KB</p>
            </a>

            <a href="{{ route('admin.articles.index') }}" class="bg-green-600 text-white rounded-lg shadow-md p-6 hover:shadow-lg hover:bg-green-700 transition">
                <h3 class="text-xl font-bold mb-2">📝 Gérer les Articles</h3>
                <p class="text-green-100">Éditer et supprimer des articles</p>
            </a>

            <a href="{{ route('admin.categories.create') }}" class="bg-purple-600 text-white rounded-lg shadow-md p-6 hover:shadow-lg hover:bg-purple-700 transition">
                <h3 class="text-xl font-bold mb-2">➕ Créer une Catégorie</h3>
                <p class="text-purple-100">Ajouter une nouvelle catégorie</p>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="bg-orange-600 text-white rounded-lg shadow-md p-6 hover:shadow-lg hover:bg-orange-700 transition">
                <h3 class="text-xl font-bold mb-2">📂 Gérer les Catégories</h3>
                <p class="text-orange-100">Organiser vos catégories</p>
            </a>
        </div>
    </div>
@endsection
