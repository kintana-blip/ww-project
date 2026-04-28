<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Knowledge Base')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="text-2xl font-bold text-blue-600">📚 Knowledge Base</a>
            
            <div class="flex items-center gap-6">
                <a href="{{ route('kb.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Explorer</a>
                
                @if(auth()->check())
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-blue-600 font-medium">Admin</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-red-600 font-medium">Logout</button>
                    </form>
                @endif
            </div>
        </div>
    </nav>

    <!-- Messages Flash -->
    @if($message = session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded max-w-6xl mx-auto mt-4">
            {{ $message }}
        </div>
    @endif

    @if($message = session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded max-w-6xl mx-auto mt-4">
            {{ $message }}
        </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-6 mt-16">
        <p>&copy; {{ date('Y') }} Knowledge Base. Tous droits réservés.</p>
    </footer>
</body>
</html>
