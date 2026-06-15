<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Support\Str;

class MultiplayerService
{
    public function createMatch(Game $game, $player1Id)
    {
        $matchId = Str::uuid();
        // store match in cache or db
        cache()->put("match.{$matchId}", [
            'game_id' => $game->id,
            'player1' => $player1Id,
            'player2' => null,
            'status' => 'waiting',
            'created_at' => now(),
        ], now()->addHours(2));

        return $matchId;
    }

    public function joinMatch($matchId, $player2Id)
    {
        $match = cache()->get("match.{$matchId}");

        if (!$match || $match['status'] !== 'waiting') {
            return null;
        }

        $match['player2'] = $player2Id;
        $match['status'] = 'playing';
        cache()->put("match.{$matchId}", $match, now()->addHours(2));

        return $match;
    }

    public function endMatch($matchId)
    {
        cache()->forget("match.{$matchId}");
    }
}
