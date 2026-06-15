<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function favorites(Request $request)
    {
        $favorites = $request->user()->favorites()
            ->with('game:id,title,slug,thumbnail,play_count')
            ->latest()
            ->paginate(20);

        return response()->json($favorites);
    }

    public function scores(Request $request)
    {
        $scores = $request->user()->scores()
            ->with('game:id,title,slug,thumbnail')
            ->orderByDesc('played_at')
            ->paginate(20);

        return response()->json($scores);
    }
}
