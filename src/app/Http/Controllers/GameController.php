<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use App\Models\PlayHistory;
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

    public function show(Game $game)
    {
        if (!$game->is_active) {
            abort(404);
        }

        $game->load([
            'category',
            'comments' => fn($q) => $q->with('user:id,name')->latest()->take(20),
            'scores' => fn($q) => $q->select('user_id', 'game_id', 'score', 'played_at')
                ->with('user:id,name')
                ->orderByDesc('score')
                ->take(10),
        ]);

        $averageRating = $game->ratings()->avg('rating');
        $userRating = null;
        $isFavorited = false;

        if (auth()->check()) {
            $userRating = $game->userRating(auth()->id());
            $isFavorited = $game->isFavoritedBy(auth()->id());
        }

        return view('games.show', compact('game', 'averageRating', 'userRating', 'isFavorited'));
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
        }

        return view('games.play', compact('game'));
    }
}
