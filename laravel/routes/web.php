<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\VoteController;

// Accueil principal
Route::get('/', function () {
    return view('welcome');
});

// =====================================================
// ROUTES PUBLIQUES - BASE DE CONNAISSANCE
// =====================================================

Route::prefix('kb')->name('kb.')->group(function () {
    // Affichage des articles
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/search', [ArticleController::class, 'search'])->name('search');
    Route::get('/category/{category:slug}', [ArticleController::class, 'byCategory'])->name('category');
    Route::get('/{article:slug}', [ArticleController::class, 'show'])->name('show');
    
    // Votes (public)
    Route::post('/{article}/vote', [VoteController::class, 'store'])->name('vote');
    
    // Commentaires (public)
    Route::post('/{article}/comment', [CommentController::class, 'store'])->name('comment.store');
});

// =====================================================
// ROUTES ADMIN
// =====================================================

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Articles admin
    Route::resource('articles', ArticleController::class, [
        'except' => ['show'],
        'names' => [
            'index' => 'articles.index',
            'create' => 'articles.create',
            'store' => 'articles.store',
            'edit' => 'articles.edit',
            'update' => 'articles.update',
            'destroy' => 'articles.destroy',
        ]
    ]);

    // Catégories admin
    Route::resource('categories', CategoryController::class, [
        'names' => [
            'index' => 'categories.index',
            'create' => 'categories.create',
            'store' => 'categories.store',
            'show' => 'categories.show',
            'edit' => 'categories.edit',
            'update' => 'categories.update',
            'destroy' => 'categories.destroy',
        ]
    ]);

    // Modération des commentaires
    Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// Auth routes (simples pour demo)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }

    return back()->withErrors(['email' => 'Identifiants incorrects']);
})->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
