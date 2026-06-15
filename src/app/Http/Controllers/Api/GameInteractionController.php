<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Rating;
use App\Models\Favorite;
use App\Models\Comment;
use Illuminate\Http\Request;

class GameInteractionController extends Controller
{
    public function rate(Request $request, Game $game)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $rating = Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'game_id' => $game->id],
            ['rating' => $validated['rating']]
        );

        return response()->json([
            'message' => 'Rating saved.',
            'average_rating' => round($game->ratings()->avg('rating'), 1),
            'user_rating' => $rating->rating,
        ]);
    }

    public function toggleFavorite(Request $request, Game $game)
    {
        $userId = $request->user()->id;
        $existing = Favorite::where('user_id', $userId)
            ->where('game_id', $game->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $isFavorited = false;
        } else {
            Favorite::create(['user_id' => $userId, 'game_id' => $game->id]);
            $isFavorited = true;
        }

        return response()->json([
            'is_favorited' => $isFavorited,
        ]);
    }

    public function comment(Request $request, Game $game)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'user_id' => $request->user()->id,
            'game_id' => $game->id,
            'comment' => $validated['comment'],
        ]);

        $comment->load('user:id,name');

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan.',
            'comment' => [
                'id' => $comment->id,
                'comment' => $comment->comment,
                'user' => ['name' => $comment->user->name],
                'created_at' => $comment->created_at->diffForHumans(),
            ],
        ]);
    }
}
