<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show(User $user)
    {
        $scores = $user->scores()
            ->with('game:id,title,slug,folder')
            ->orderByDesc('score')
            ->take(20)
            ->get();

        $achievements = $user->achievements()
            ->withPivot('unlocked_at')
            ->get();

        $totalScore = $user->scores()->sum('score');
        $gamesPlayed = $user->playHistories()->count();
        $favoritesCount = $user->favorites()->count();

        return view('users.show', compact(
            'user', 'scores', 'achievements',
            'totalScore', 'gamesPlayed', 'favoritesCount'
        ));
    }
}
