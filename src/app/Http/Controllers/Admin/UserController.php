<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\GameScore;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['scores', 'favorites'])
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function scores(User $user)
    {
        $scores = GameScore::with('game:id,title,slug')
            ->where('user_id', $user->id)
            ->latest('played_at')
            ->paginate(20);

        return view('admin.users.scores', compact('user', 'scores'));
    }
}
