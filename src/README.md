# GameKu 🎮

Portal game HTML5 berbasis web — mainkan 6 game seru langsung dari browser, kumpulkan skor, raih pencapaian, dan bersaing di leaderboard global!

## Fitur

- **6 HTML5 Games**: Tebak Warna, Ular, Flappy Bird, Catur, Pesawat Tempur, Tinju
- **Rating & Favorit**: Beri bintang 1-5, favoritkan game kesukaan
- **Komentar**: Diskusi dan beri pendapat di tiap game (dengan pagination)
- **Leaderboard Global**: Skor otomatis tersimpan, lihat peringkat di semua game
- **Profil Publik**: Lihat profil, skor, dan pencapaian pengguna lain
- **Pencapaian (Achievements)**: 10 badge yang bisa diraih (skor, rating, favorit, komentar, dll)
- **Notifikasi**: Notifikasi pencapaian baru di bell icon navbar
- **Multiplayer (Catur & Tinju)**: Mode 2 pemain via WebSocket (Pusher)
- **Social Login**: Masuk dengan Google atau GitHub
- **Panel Admin**: Kelola game, kategori, user; lihat statistik, rating, favorit & komentar
- **Dark Theme**: Tampilan gelap ala CrazyGames
- **BGM**: Audio latar tiap game (diupload via admin)
- **REST API**: Endpoint untuk submit skor, auth token, katalog game
- **Full Docker**: PHP 8.3 + Nginx + MariaDB, siap develop/production

## Tech Stack

| Lapisan | Teknologi |
|---------|-----------|
| Backend | Laravel 12, PHP 8.3 |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Auth | Laravel Breeze + Sanctum + Socialite (Google, GitHub) |
| Roles | Spatie Permission |
| Database | MariaDB 10.11 |
| Realtime | Pusher WebSocket (multiplayer) |
| Web Server | Nginx (Alpine) |
| Container | Docker Compose |

## Cara Install

```bash
# 1. Clone & masuk direktori
cd gameku

# 2. Build & jalankan container
docker compose up -d --build

# 3. Setup aplikasi (migrate, seed, cache)
docker exec gameku_php php artisan project:init

# 4. Selesai! Buka https://gameku.test
```

> Butuh menambahkan `127.0.0.1 gameku.test` ke `/etc/hosts`.

## Login

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@admin.com | password |
| User | user@admin.com | password |

## Daftar Game

| Game | Folder | Kategori | Multiplayer |
|------|--------|----------|-------------|
| Tebak Warna | `tebak-warna` | Teka-teki | - |
| Ular | `ular` | Aksi | - |
| Flappy Bird | `flappy-bird` | Aksi | - |
| Catur | `catur` | Strategi | ✅ 2 Pemain |
| Pesawat Tempur | `pesawat-tempur` | Aksi | - |
| Tinju | `tinju` | Aksi | ✅ 2 Pemain |

## Status Proyek — ~95%

### ✅ Selesai
- [x] Auth (login, register, logout, forgot/reset password, email verification)
- [x] Social login (Google & GitHub via Laravel Socialite)
- [x] Katalog game (grid, search, filter kategori)
- [x] Halaman detail game (deskripsi, instruksi, thumbnail)
- [x] Game play via iframe (dengan fullscreen & BGM)
- [x] Rating bintang 1-5 (AJAX)
- [x] Favorit toggle (AJAX)
- [x] Komentar per game (AJAX) + pagination
- [x] Leaderboard global (pagination)
- [x] Leaderboard per game (top 10)
- [x] Profil user (edit, riwayat skor, favorit)
- [x] Profil publik pengguna (`/users/{user}`)
- [x] Manajemen kategori di admin (CRUD)
- [x] Riwayat play
- [x] Pencapaian (10 achievements dengan unlock otomatis)
- [x] Notifikasi in-app (database notifications, bell icon)
- [x] Mode multiplayer real-time (Catur & Tinju via Pusher)
- [x] Panel admin CRUD game (dengan upload thumbnail & audio)
- [x] Panel admin detail game (statistik, distribusi rating, daftar pemberi rating/favorit/komentar)
- [x] Panel admin manajemen user
- [x] Rest API (auth token, submit skor, katalog)
- [x] 6 HTML5 games (Tebak Warna, Ular, Flappy Bird, Catur, Pesawat Tempur, Tinju)
- [x] Dark theme (CrazyGames-inspired)
- [x] Role-based access (super_admin, user)
- [x] Docker (PHP 8.3, Nginx, MariaDB, SSL)
- [x] Seeder (users, roles, categories, games, achievements)

### 🔜 Rencana ke Depan
- [ ] API documentation (Swagger/Scramble)
- [ ] CI/CD pipeline
- [ ] Unit & feature tests lebih lengkap
- [ ] Game upload via admin (drag & drop zip)
- [ ] Leaderboard per kategori game
- [ ] Streak-based & speed-based achievements
- [ ] Admin notification broadcasting
- [ ] User settings to toggle notification types
