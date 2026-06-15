<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $teka = Category::where('slug', 'teka-teki')->first();
        $aksi = Category::where('slug', 'aksi')->first();

        Game::create([
            'title' => 'Tebak Warna',
            'slug' => 'tebak-warna',
            'description' => 'Tebak warna yang sesuai dengan kode RGB yang ditampilkan. Uji kejelian matamu dalam mengenali warna!',
            'instructions' => 'Klik warna yang menurutmu sesuai dengan warna yang ditampilkan di kotak. Setiap jawaban benar mendapat 10 poin. Game berakhir jika jawaban salah.',
            'category_id' => $teka->id,
            'folder' => 'tebak-warna',
            'play_count' => 0,
            'is_active' => true,
            'created_by' => 1,
        ]);

        Game::create([
            'title' => 'Ular',
            'slug' => 'ular',
            'description' => 'Game klasik ular. Kendalikan ular untuk memakan makanan dan hindari menabrak dinding atau tubuh sendiri!',
            'instructions' => 'Gunakan tombol panah atau WASD untuk menggerakkan ular. Makan makanan untuk mendapatkan skor. Game berakhir jika ular menabrak dinding atau tubuh sendiri.',
            'category_id' => $aksi->id,
            'folder' => 'ular',
            'play_count' => 0,
            'is_active' => true,
            'created_by' => 1,
        ]);

        Game::create([
            'title' => 'Flappy Bird',
            'slug' => 'flappy-bird',
            'description' => 'Bantu burung terbang melewati pipa-pipa. Tekan layar atau spasi untuk mengontrol ketinggian burung!',
            'instructions' => 'Tekan SPASI atau tap layar untuk membuat burung terbang ke atas. Hindari menabrak pipa dan batas atas/bawah layar. Setiap pipa yang dilewati memberi 1 poin.',
            'category_id' => $aksi->id,
            'folder' => 'flappy-bird',
            'play_count' => 0,
            'is_active' => true,
            'created_by' => 1,
        ]);

        $strategi = Category::where('slug', 'strategi')->first();

        Game::create([
            'title' => 'Catur',
            'slug' => 'catur',
            'description' => 'Mainkan catur klasik 2 pemain. Gerakkan bidak catur dan taklukkan raja lawan!',
            'instructions' => 'Klik bidak untuk memilih, lalu klik kotak tujuan untuk bergerak. Giliran bergantian antara Putih dan Hitam. Skakmat untuk menang!',
            'category_id' => $strategi->id,
            'folder' => 'catur',
            'play_count' => 0,
            'is_active' => true,
            'created_by' => 1,
        ]);

        Game::create([
            'title' => 'Pesawat Tempur',
            'slug' => 'pesawat-tempur',
            'description' => 'Kendalikan pesawat tempur dan hancurkan musuh yang datang! Kumpulkan skor setinggi mungkin.',
            'instructions' => 'Gunakan tombol panah atau WASD untuk bergerak. SPASI untuk menembak. Hindari tembakan musuh dan tabrakan!',
            'category_id' => $aksi->id,
            'folder' => 'pesawat-tempur',
            'play_count' => 0,
            'is_active' => true,
            'created_by' => 1,
        ]);

        Game::create([
            'title' => 'Tinju',
            'slug' => 'tinju',
            'description' => 'Bertinju melawan AI! Gunakan kombinasi pukulan untuk mengalahkan lawan di atas ring.',
            'instructions' => 'W: pukul kepala, S: pukul tubuh, A/D: gerak maju/mundur, SPASI: blok. Kalahkan lawan dengan KO!',
            'category_id' => $aksi->id,
            'folder' => 'tinju',
            'play_count' => 0,
            'is_active' => true,
            'created_by' => 1,
        ]);
    }
}
