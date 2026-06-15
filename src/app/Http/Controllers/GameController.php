<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use App\Models\PlayHistory;
use App\Models\Achievement;
use App\Notifications\AchievementUnlocked;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::active()
            ->with('category')
            ->withAvg('ratings as average_rating', 'rating')
            ->withCount('favorites as favorites_count', 'scores as play_count');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $games = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::withCount('games')->get();

        return view('games.index', compact('games', 'categories'));
    }

    public function show(Request $request, Game $game)
    {
        if (!$game->is_active) {
            abort(404);
        }

        $game->load([
            'category',
            'scores' => fn($q) => $q->select('user_id', 'game_id', 'score', 'played_at')
                ->with('user:id,name')
                ->orderByDesc('score')
                ->take(10),
        ]);

        $comments = $game->comments()
            ->with('user:id,name')
            ->latest()
            ->paginate(10);

        $averageRating = $game->ratings()->avg('rating');
        $userRating = null;
        $isFavorited = false;

        if (auth()->check()) {
            $userRating = $game->userRating(auth()->id());
            $isFavorited = $game->isFavoritedBy(auth()->id());
        }

        return view('games.show', compact('game', 'comments', 'averageRating', 'userRating', 'isFavorited'));
    }

    public function play(Game $game)
    {
        if (!$game->is_active) {
            abort(404);
        }

        $game->increment('play_count');

        if (auth()->check()) {
            PlayHistory::create([
                'user_id' => auth()->id(),
                'game_id' => $game->id,
                'played_at' => now(),
            ]);

            $this->checkAchievements(auth()->user());
        }

        return view('games.play', compact('game'));
    }

    public function leaderboard(Request $request)
    {
        $scores = \App\Models\GameScore::selectRaw('user_id, game_id, MAX(score) as score')
            ->with(['user:id,name,avatar', 'game:id,title,slug,folder'])
            ->groupBy('user_id', 'game_id')
            ->orderByDesc('score')
            ->paginate(20);

        return view('leaderboard', compact('scores'));
    }

    private function checkAchievements($user)
    {
        $playCount = $user->playHistories()->count();
        $gamesPlayed = $user->playHistories()->distinct('game_id')->count('game_id');

        $checks = [
            'first-score' => fn() => $user->scores()->exists(),
            'high-scorer' => fn() => $user->scores()->sum('score') >= 1000,
            'score-machine' => fn() => $user->scores()->sum('score') >= 10000,
            'game-explorer' => fn() => $gamesPlayed >= 3,
            'game-master' => fn() => $gamesPlayed >= 6,
            'rater' => fn() => $user->ratings()->distinct('game_id')->count('game_id') >= 3,
            'super-rater' => fn() => $user->ratings()->distinct('game_id')->count('game_id') >= 6,
            'favoriter' => fn() => $user->favorites()->count() >= 3,
            'commentator' => fn() => $user->comments()->count() >= 5,
            'dedicated-player' => fn() => $playCount >= 50,
        ];

        foreach ($checks as $slug => $check) {
                if ($check()) {
                $achievement = Achievement::where('slug', $slug)->first();
                if ($achievement && !$user->achievements()->where('achievement_id', $achievement->id)->exists()) {
                    $user->achievements()->attach($achievement->id, ['unlocked_at' => now()]);
                    $user->notify(new AchievementUnlocked($achievement));
                    session()->flash('toast_name', $achievement->name);
                }
            }
        }
    }
}
