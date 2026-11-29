<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CategoryController;
// Pages accessibles par tout le monde
Route::get('/', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/auteur/{id}', [AuthorController::class, 'show'])->name('author.show');

Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

// Pages accessibles UNIQUEMENT aux utilisateurs connectés
Route::middleware('auth')->group(function () {
    // Articles
    Route::get('/ajouter-article', [ArticleController::class, 'create'])->name('article.create');
    Route::post('/sauvegarder-article', [ArticleController::class, 'store'])
        ->middleware('throttle:5,60')
        ->name('article.store');

    Route::get('/article/{id}/modifier', [ArticleController::class, 'edit'])->name('article.edit');
    Route::put('/article/{id}', [ArticleController::class, 'update'])
        ->middleware('throttle:15,60')
        ->name('article.update');
    Route::delete('/article/{id}', [ArticleController::class, 'destroy'])
        ->middleware('throttle:20,60')
        ->name('article.destroy');
    // Abonnement aux auteurs et biographie
    Route::post('/auteur/{id}/suivre', [AuthorController::class, 'toggleFollow'])
        ->middleware('throttle:30,60')
        ->name('author.follow');
    Route::put('/profil/bio', [AuthorController::class, 'updateBio'])
        ->middleware('throttle:10,60')
        ->name('author.bio.update');    
        // Paramètres globaux du site (White-Label Admin)
    Route::get('/dashboard/parametres', [SettingController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/dashboard/parametres', [SettingController::class, 'update'])->name('admin.settings.update');

    // Commentaires
    Route::post('/article/{id}/commentaires', [CommentController::class, 'store'])
        ->middleware('throttle:15,60')
        ->name('comment.store');
    Route::delete('/commentaires/{id}', [CommentController::class, 'destroy'])
        ->middleware('throttle:30,60')
        ->name('comment.destroy');

    // Favoris (« À lire plus tard »)
    Route::post('/article/{id}/favori', [FavoriteController::class, 'toggle'])
        ->middleware('throttle:30,60')
        ->name('favorite.toggle');
    Route::get('/a-lire-plus-tard', [FavoriteController::class, 'index'])->name('favorite.index');

    // Biographie du profil auteur
    Route::put('/profil/bio', [AuthorController::class, 'updateBio'])
        ->middleware('throttle:10,60')
        ->name('author.bio.update');

    // Dashboard (Auteur + Administration réservée à l'admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/dashboard/utilisateurs/{id}/role', [DashboardController::class, 'toggleRole'])->name('admin.users.role');
    Route::delete('/dashboard/utilisateurs/{id}', [DashboardController::class, 'destroyUser'])->name('admin.users.destroy');
});

require __DIR__.'/auth.php';