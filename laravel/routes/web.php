<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

// Redirection vers KB
Route::get('/', function () {
    return redirect('/kb');
});

// ============ ROUTES PUBLIQUES - KNOWLEDGE BASE ============
Route::prefix('kb')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('kb.index');
    Route::get('/search', [ArticleController::class, 'search'])->name('kb.search');
    Route::get('/category/{category:slug}', [ArticleController::class, 'byCategory'])->name('kb.category');
    Route::post('/{article}/vote', [VoteController::class, 'store'])->name('kb.vote');
    Route::post('/{article}/comment', [CommentController::class, 'store'])->name('kb.comment');
    Route::get('/{slug}', [ArticleController::class, 'show'])->name('kb.show')->where('slug', '[a-z0-9\-]+');
});

// ============ ROUTES AUTHENTIFIÉES - DASHBOARD ET PROFIL ============
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============ ROUTES ADMIN - GESTION KB ============
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Dashboard admin
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Articles
    Route::resource('articles', ArticleController::class)->names('admin.articles');
    
    // Catégories
    Route::resource('categories', CategoryController::class)->names('admin.categories');
    
    // Commentaires
    Route::get('/comments', function () {
        return view('admin.comments.index');
    })->name('admin.comments.index');
    Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('admin.comments.approve');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('admin.comments.destroy');
});

require __DIR__.'/auth.php';
