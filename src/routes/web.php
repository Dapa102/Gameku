<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\GameInteractionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); })->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->middleware('verified')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/scores', [ProfileController::class, 'scores'])->name('profile.scores');
    Route::get('/profile/favorites', [ProfileController::class, 'favorites'])->name('profile.favorites');

    Route::post('/games/{game}/rate', [GameInteractionController::class, 'rate'])->name('games.rate');
    Route::post('/games/{game}/favorite', [GameInteractionController::class, 'toggleFavorite'])->name('games.favorite');
    Route::post('/games/{game}/comment', [GameInteractionController::class, 'comment'])->name('games.comment');
});

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game:slug}', [GameController::class, 'show'])->name('games.show');
Route::get('/games/{game:slug}/play', [GameController::class, 'play'])->name('games.play');

Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/games', [AdminGameController::class, 'index'])->name('games.index');
    Route::get('/games/create', [AdminGameController::class, 'create'])->name('games.create');
    Route::post('/games', [AdminGameController::class, 'store'])->name('games.store');
    Route::get('/games/{game}', [AdminGameController::class, 'show'])->name('games.show');
    Route::get('/games/{game}/edit', [AdminGameController::class, 'edit'])->name('games.edit');
    Route::put('/games/{game}', [AdminGameController::class, 'update'])->name('games.update');
    Route::delete('/games/{game}', [AdminGameController::class, 'destroy'])->name('games.destroy');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/scores', [AdminUserController::class, 'scores'])->name('users.scores');
});

require __DIR__ . '/auth.php';
