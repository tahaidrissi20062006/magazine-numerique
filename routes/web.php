<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

// Pages accessibles par tout le monde
Route::get('/', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/{id}', [ArticleController::class, 'show'])->name('article.show');

// Pages accessibles UNIQUEMENT aux utilisateurs connectés
Route::middleware('auth')->group(function () {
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
});

    Route::post('/sauvegarder-article', [ArticleController::class, 'store'])
    ->middleware('throttle:5,60')
    ->name('article.store');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


require __DIR__.'/auth.php';