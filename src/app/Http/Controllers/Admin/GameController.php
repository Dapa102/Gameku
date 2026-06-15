<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with('category', 'creator')
            ->withAvg('ratings as average_rating', 'rating')
            ->withCount('scores')
            ->latest()
            ->paginate(20);

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::pluck('name', 'id');
        return view('admin.games.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'folder' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,png,webp|max:2048',
            'audio' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['created_by'] = auth()->id();

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('games/thumbnails', 'public');
        }

        if ($request->hasFile('audio')) {
            $validated['audio_url'] = $request->file('audio')
                ->store('games/audio', 'public');
        }

        Game::create($validated);

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game)
    {
        $categories = Category::pluck('name', 'id');
        return view('admin.games.edit', compact('game', 'categories'));
    }

    public function show(Game $game)
    {
        $game->load([
            'category',
            'comments' => fn($q) => $q->with('user:id,name')->latest()->take(50),
        ]);

        $averageRating = round($game->ratings()->avg('rating'), 1);
        $favoritesCount = $game->favorites()->count();
        $ratingsCount = $game->ratings()->count();

        $ratings = $game->ratings()
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->get();

        $favorites = $game->favorites()
            ->with('user:id,name')
            ->latest()
            ->get();

        $ratingCounts = [];
        $totalRatings = $ratingsCount ?: 1;
        for ($i = 5; $i >= 1; $i--) {
            $ratingCounts[$i] = $game->ratings()->where('rating', $i)->count();
        }

        return view('admin.games.show', compact(
            'game', 'averageRating', 'favoritesCount', 'ratingsCount',
            'ratings', 'favorites', 'ratingCounts', 'totalRatings'
        ));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'folder' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,png,webp|max:2048',
            'audio' => 'nullable|file|mimes:mp3,wav,ogg|max:5120',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('games/thumbnails', 'public');
        }

        if ($request->hasFile('audio')) {
            $validated['audio_url'] = $request->file('audio')
                ->store('games/audio', 'public');
        }

        $game->update($validated);

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil dihapus.');
    }
}
