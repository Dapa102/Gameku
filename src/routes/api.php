<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GameScoreController;
use App\Http\Controllers\Api\GameInteractionController;
use App\Http\Controllers\Api\GameCatalogController;
use App\Http\Controllers\Api\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/game/score', [GameScoreController::class, 'store']);
    Route::get('/user/scores', [GameScoreController::class, 'userScores']);

    Route::get('/user/favorites', [UserProfileController::class, 'favorites']);

    Route::post('/games/{game}/rate', [GameInteractionController::class, 'rate']);
    Route::post('/games/{game}/favorite', [GameInteractionController::class, 'toggleFavorite']);
});

Route::get('/games', [GameCatalogController::class, 'index']);
Route::get('/games/{game}', [GameCatalogController::class, 'show']);
Route::get('/game/scores/{game}', [GameScoreController::class, 'leaderboard']);
