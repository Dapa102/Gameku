<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameScore;
use Illuminate\Http\Request;

class GameScoreController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'score' => 'required|integer|min:0',
            'metadata' => 'nullable|array',
        ]);

        $userId = $request->user()->id;

        $score = GameScore::create([
            'user_id' => $userId,
            'game_id' => $validated['game_id'],
            'score' => $validated['score'],
            'played_at' => now(),
            'metadata' => $validated['metadata'] ?? null,
        ]);

        return response()->json([
            'message' => 'Score saved successfully.',
            'data' => $score->load('user:id,name'),
        ], 201);
    }

    public function leaderboard(Request $request, Game $game)
    {
        $limit = $request->input('limit', 10);

        $scores = $game->scores()
            ->select('user_id', 'score', 'played_at', 'metadata')
            ->with('user:id,name')
            ->orderByDesc('score')
            ->take($limit)
            ->get();

        return response()->json([
            'game' => ['id' => $game->id, 'title' => $game->title],
            'leaderboard' => $scores,
        ]);
    }

    public function userScores(Request $request)
    {
        $scores = $request->user()->scores()
            ->with('game:id,title,slug,thumbnail')
            ->orderByDesc('played_at')
            ->paginate(20);

        return response()->json($scores);
    }
}
