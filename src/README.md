# GameKu 🎮

Portal game HTML5 berbasis web — mainkan 6 game seru langsung dari browser, kumpulkan skor, dan bersaing di leaderboard!

## Fitur

- **6 HTML5 Games**: Tebak Warna, Ular, Flappy Bird, Catur, Pesawat Tempur, Tinju
- **Rating & Favorit**: Beri bintang 1-5, favoritkan game kesukaan
- **Komentar**: Diskusi dan beri pendapat di tiap game
- **Leaderboard**: Skor otomatis tersimpan, lihat peringkat pemain lain
- **Profil**: Riwayat skor, game favorit, edit profil
- **Panel Admin**: Kelola game, user, lihat statistik & komentar
- **Dark Theme**: Tampilan gelap ala CrazyGames
- **BGM**: Audio latar tiap game (diupload via admin)
- **REST API**: Endpoint untuk submit skor, auth token, katalog game
- **Full Docker**: PHP 8.3 + Nginx + MariaDB, siap develop/production

## Tech Stack

| Lapisan | Teknologi |
|---------|-----------|
| Backend | Laravel 12, PHP 8.3 |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Auth | Laravel Breeze + Sanctum |
| Roles | Spatie Permission |
| Database | MariaDB 10.11 |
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

| Game | Folder | Kategori |
|------|--------|----------|
| Tebak Warna | `tebak-warna` | Teka-teki |
| Ular | `ular` | Aksi |
| Flappy Bird | `flappy-bird` | Aksi |
| Catur | `catur` | Strategi |
| Pesawat Tempur | `pesawat-tempur` | Aksi |
| Tinju | `tinju` | Aksi |

## Status Proyek — ~80%

### ✅ Selesai
- [x] Auth (login, register, logout, forgot/reset password, email verification)
- [x] Katalog game (grid, search, filter kategori)
- [x] Halaman detail game (deskripsi, instruksi, thumbnail)
- [x] Game play via iframe (dengan fullscreen & BGM)
- [x] Rating bintang 1-5 (AJAX)
- [x] Favorit toggle (AJAX)
- [x] Komentar per game (AJAX)
- [x] Leaderboard (top 10)
- [x] Profil user (edit, riwayat skor, favorit)
- [x] Riwayat play
- [x] Panel admin CRUD game (dengan upload thumbnail & audio)
- [x] Panel admin detail game (statistik, distribusi rating, daftar pemberi rating/favorit/komentar)
- [x] Panel admin manajemen user
- [x] Rest API (auth token, submit skor, katalog)
- [x] 6 HTML5 games (Tebak Warna, Ular, Flappy Bird, Catur, Pesawat Tempur, Tinju)
- [x] Dark theme (CrazyGames-inspired)
- [x] Role-based access (super_admin, user)
- [x] Docker (PHP 8.3, Nginx, MariaDB, SSL)
- [x] Seeder (users, roles, categories, games)

### 🔜 Rencana ke Depan
- [ ] Halaman publik profil user
- [ ] Manajemen kategori di admin
- [ ] Pagination komentar
- [ ] Pencarian game di admin
- [ ] Notifikasi (event/achievement)
- [ ] Social login (Google/GitHub)
- [ ] Game achievements/badges
- [ ] Leaderboard global
- [ ] Mode multiplayer real-time
- [ ] API documentation (Swagger/Scramble)
- [ ] CI/CD pipeline
- [ ] Unit & feature tests lebih lengkap
- [ ] Game upload via admin (drag & drop zip)
