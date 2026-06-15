<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            ['name' => 'First Score', 'slug' => 'first-score', 'description' => 'Mencetak skor pertama kali', 'icon' => '🎯', 'category' => 'scores', 'threshold' => 1],
            ['name' => 'High Scorer', 'slug' => 'high-scorer', 'description' => 'Mencetak total 1000 skor', 'icon' => '🏆', 'category' => 'scores', 'threshold' => 1000],
            ['name' => 'Score Machine', 'slug' => 'score-machine', 'description' => 'Mencetak total 10000 skor', 'icon' => '💎', 'category' => 'scores', 'threshold' => 10000],

            ['name' => 'Game Explorer', 'slug' => 'game-explorer', 'description' => 'Memainkan 3 game berbeda', 'icon' => '🎮', 'category' => 'games', 'threshold' => 3],
            ['name' => 'Game Master', 'slug' => 'game-master', 'description' => 'Memainkan semua game', 'icon' => '👑', 'category' => 'games', 'threshold' => 6],

            ['name' => 'Rater', 'slug' => 'rater', 'description' => 'Memberi rating pada 3 game', 'icon' => '⭐', 'category' => 'ratings', 'threshold' => 3],
            ['name' => 'Super Rater', 'slug' => 'super-rater', 'description' => 'Memberi rating pada semua game', 'icon' => '🌟', 'category' => 'ratings', 'threshold' => 6],

            ['name' => 'Favoriter', 'slug' => 'favoriter', 'description' => 'Memfavoritkan 3 game', 'icon' => '❤️', 'category' => 'favorites', 'threshold' => 3],

            ['name' => 'Commentator', 'slug' => 'commentator', 'description' => 'Berkomentar 5 kali', 'icon' => '💬', 'category' => 'comments', 'threshold' => 5],

            ['name' => 'Dedicated Player', 'slug' => 'dedicated-player', 'description' => 'Bermain 50 kali', 'icon' => '🔥', 'category' => 'play_count', 'threshold' => 50],
        ];

        foreach ($achievements as $data) {
            Achievement::create($data);
        }
    }
}
