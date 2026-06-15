<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Rating;
use App\Models\Favorite;
use App\Models\Comment;
use App\Models\Achievement;
use App\Notifications\AchievementUnlocked;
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

        $achievement = $this->checkRatingAchievements($request->user());

        $response = [
            'message' => 'Rating saved.',
            'average_rating' => round($game->ratings()->avg('rating'), 1),
            'user_rating' => $rating->rating,
        ];

        if ($achievement) {
            $response['achievement'] = $achievement;
        }

        return response()->json($response);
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

        $achievement = $this->checkFavoriteAchievements($request->user());

        $response = [
            'is_favorited' => $isFavorited,
        ];

        if ($achievement) {
            $response['achievement'] = $achievement;
        }

        return response()->json($response);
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

        $achievement = $this->checkCommentAchievements($request->user());

        $comment->load('user:id,name,avatar,avatar_url');

        $response = [
            'message' => 'Komentar berhasil ditambahkan.',
            'comment' => [
                'id' => $comment->id,
                'comment' => $comment->comment,
                'user' => [
                    'name' => $comment->user->name,
                    'avatar' => $comment->user->avatar,
                    'avatar_url' => $comment->user->avatar_url,
                ],
                'created_at' => $comment->created_at->diffForHumans(),
            ],
        ];

        if ($achievement) {
            $response['achievement'] = $achievement;
        }

        return response()->json($response);
    }

    private function unlockAchievement($user, $slug)
    {
        $achievement = Achievement::where('slug', $slug)->first();
        if ($achievement && !$user->achievements()->where('achievement_id', $achievement->id)->exists()) {
            $user->achievements()->attach($achievement->id, ['unlocked_at' => now()]);
            $user->notify(new AchievementUnlocked($achievement));
            session()->flash('toast_name', $achievement->name);
            return $achievement->name;
        }
        return null;
    }

    private function checkRatingAchievements($user)
    {
        $latest = null;
        if ($ratedGames = $user->ratings()->distinct('game_id')->count('game_id')) {
            if ($ratedGames >= 3 && $name = $this->unlockAchievement($user, 'rater')) {
                $latest = $name;
            }
            if ($ratedGames >= 6 && $name = $this->unlockAchievement($user, 'super-rater')) {
                $latest = $name;
            }
        }
        return $latest;
    }

    private function checkFavoriteAchievements($user)
    {
        if ($user->favorites()->count() >= 3) {
            return $this->unlockAchievement($user, 'favoriter');
        }
        return null;
    }

    private function checkCommentAchievements($user)
    {
        if ($user->comments()->count() >= 5) {
            return $this->unlockAchievement($user, 'commentator');
        }
        return null;
    }
}
