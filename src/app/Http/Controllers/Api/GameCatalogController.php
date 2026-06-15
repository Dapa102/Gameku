<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;

class GameCatalogController extends Controller
{
    public function index()
    {
        $games = Game::active()
            ->with('category:id,name')
            ->withAvg('ratings as average_rating', 'rating')
            ->withCount('favorites')
            ->latest()
            ->paginate(12);

        return response()->json($games);
    }

    public function show(Game $game)
    {
        if (!$game->is_active) {
            return response()->json(['message' => 'Game not found.'], 404);
        }

        $game->load('category:id,name');
        $game->average_rating = round($game->ratings()->avg('rating'), 1);
        $game->top_scores = $game->topScores(10);

        return response()->json($game);
    }
}
