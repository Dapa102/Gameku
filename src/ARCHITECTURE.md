# Arsitektur GameKu

## Diagram Arsitektur

```
┌─────────────────────────────────────────────────────────────┐
│                         Browser                              │
│  https://gameku.test (HTTPS)                                 │
└──────────────────┬──────────────────────────────────────────┘
                   │
┌──────────────────▼──────────────────────────────────────────┐
│  Nginx (Alpine)                                              │
│  ├─ SSL Termination (self-signed cert)                      │
│  ├─ Static files: /public, /game-files/*/index.html         │
│  └─ Proxy: /* → PHP-FPM :9000                               │
└──────────────────┬──────────────────────────────────────────┘
                   │
┌──────────────────▼──────────────────────────────────────────┐
│  PHP 8.3-FPM                                                 │
│  ├─ Laravel 12                                               │
│  ├─ app/Http/Controllers/  (Web + Admin + API)              │
│  ├─ app/Models/            (Eloquent ORM)                   │
│  ├─ app/Services/          (Multiplayer, Achievement logic) │
│  ├─ app/Notifications/     (Database notifications)         │
│  ├─ resources/views/       (Blade + Tailwind)               │
│  ├─ routes/                (web.php, api.php, auth.php)     │
│  └─ Filament Panel         (Admin UI via /admin)            │
└──────────────────┬──────────────────────────────────────────┘
                   │
┌──────────────────▼──────────────────────────────────────────┐
│  MariaDB 10.11                                               │
│  ├─ users, categories, games                                 │
│  ├─ ratings, favorites, comments, game_scores               │
│  ├─ play_histories, personal_access_tokens                  │
│  ├─ achievements, user_achievements                          │
│  ├─ notifications                                           │
│  └─ Spatie: permissions, roles, activity_log                │
└─────────────────────────────────────────────────────────────┘
```

## Routing

### Web Routes (`routes/web.php`)

Semua route web (session-based auth via Breeze):

| Prefix | Middleware | Fungsi |
|--------|-----------|--------|
| `/` | guest | Halaman utama |
| `/games` | guest | Katalog game + detail + play |
| `/leaderboard` | guest | Leaderboard global (pagination) |
| `/users/{user}` | guest | Profil publik pengguna |
| `/games/{game}/rate` | auth | Rating AJAX |
| `/games/{game}/favorite` | auth | Favorit AJAX |
| `/games/{game}/comment` | auth | Komentar AJAX |
| `/notifications/read` | auth | Tandai semua notifikasi dibaca |
| `/auth/{provider}` | guest | Redirect social login (Google/GitHub) |
| `/auth/{provider}/callback` | guest | Callback social login |
| `/dashboard` | auth+verified | Dashboard user |
| `/profile` | auth | Edit profil, riwayat skor, favorit |
| `/admin/games` | auth+role:super_admin | CRUD + detail game |
| `/admin/categories` | auth+role:super_admin | CRUD kategori |
| `/admin/users` | auth+role:super_admin | Manajemen user |

### API Routes (`routes/api.php`)

API stateless (token-based via Sanctum):

| Method | Endpoint | Auth | Fungsi |
|--------|----------|------|--------|
| POST | `/api/login` | - | Login, dapat token |
| GET | `/api/user` | Sanctum | Data user |
| POST | `/api/logout` | Sanctum | Hapus token |
| POST | `/api/game/score` | Sanctum | Submit skor |
| GET | `/api/user/scores` | Sanctum | Skor user |
| GET | `/api/user/favorites` | Sanctum | Favorit user |
| GET | `/api/games` | - | Katalog (API) |
| GET | `/api/games/{game}` | - | Detail game (API) |
| GET | `/api/game/scores/{game}` | - | Leaderboard (API) |

### Alur Auth

```
Web (Blade):
  Login → Session (Breeze) → auth middleware → Controller → View

Social Login:
  /auth/google → Google OAuth → callback → create/find user → login

API (Game):
  Login → POST /api/login → Token (Sanctum) → localStorage
  → fetch() with Bearer token → auth:sanctum → JSON response
```

## Struktur Database

```
users
├─ id, name, email, password, avatar_url, avatar, theme, theme_color
├─ provider, provider_id (socialite)
├─ bio
├─ hasMany → game_scores
├─ hasMany → ratings
├─ hasMany → favorites
├─ hasMany → comments
├─ hasMany → play_histories
├─ belongsToMany → achievements (pivot: user_achievements)
└─ morphMany → notifications

categories
├─ id, name, slug, description
└─ hasMany → games

games
├─ id, title, slug, description, instructions, folder
├─ category_id, thumbnail, audio_url, play_count, is_active, created_by
├─ belongsTo → category
├─ belongsTo → creator (User)
├─ hasMany → scores
├─ hasMany → ratings
├─ hasMany → favorites
├─ hasMany → comments
└─ hasMany → play_histories

ratings
├─ user_id, game_id, rating (1-5)
└─ UNIQUE(user_id, game_id)

favorites
├─ user_id, game_id
└─ UNIQUE(user_id, game_id)

comments
├─ user_id, game_id, comment (text)
└─ timestamps

game_scores
├─ user_id, game_id, score, played_at, metadata (JSON)
└─ indexes on: user_id, game_id, score

play_histories
├─ user_id, game_id, played_at
└─ indexes on: user_id, game_id

achievements
├─ id, name, slug (unique), description, icon, category, threshold
└─ belongsToMany → users (pivot: user_achievements)

user_achievements
├─ user_id, achievement_id, unlocked_at
└─ timestamps

notifications
├─ id, type, notifiable_type, notifiable_id, data (JSON)
├─ read_at, created_at, updated_at
└─ morphMany on User
```

## Struktur Direktori

```
src/
├── app/
│   ├── Console/Commands/        # Artisan commands
│   ├── Exceptions/              # Exception handler
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Admin CRUD controllers (Game, Category, User)
│   │   │   ├── Api/             # REST API controllers
│   │   │   ├── Auth/            # Breeze + Socialite auth controllers
│   │   │   └── *.php            # Web controllers (Game, Profile, UserProfile, Notifications)
│   │   ├── Middleware/           # CheckRole, etc
│   │   └── Requests/            # Form requests
│   ├── Models/                  # Eloquent models (10+)
│   ├── Notifications/           # AchievementUnlocked, etc
│   ├── Policies/                # Authorization policies
│   ├── Providers/               # Service + Filament providers
│   ├── Services/                # MultiplayerService, AchievementService
│   └── View/Components/         # Blade components
├── config/                      # Laravel + package configs
├── database/
│   ├── factories/               # Model factories
│   ├── migrations/              # ~19 migration files
│   └── seeders/                 # 6 seeders (+ AchievementSeeder)
├── public/
│   ├── game-files/              # 6 HTML5 game folders
│   └── storage/                 # Symlink → storage/app/public
├── resources/
│   ├── css/                     # Tailwind + Filament CSS
│   ├── js/                      # Alpine.js, app bootstrap
│   └── views/                   # Blade templates (45+)
│       ├── admin/
│       │   ├── categories/      # CRUD views
│       │   ├── games/           # CRUD + detail views
│       │   └── users/           # User management views
│       ├── auth/                # Login (with social buttons), register
│       ├── games/               # Index, show, play views
│       ├── layouts/             # Navigation (with notif bell + leaderboard link)
│       ├── profile/             # Edit, scores, favorites
│       └── users/               # Public profile
├── routes/
│   ├── web.php                  # ~30 routes
│   ├── api.php                  # ~11 routes
│   ├── auth.php                 # Breeze auth routes
│   └── console.php              # Artisan routes
├── storage/
│   └── app/public/
│       ├── games/thumbnails/    # Game thumbnail images
│       └── games/audio/         # Game BGM audio files
└── tests/                       # Pest test files
```

## Docker

```
docker-compose.yml
├── php (PHP 8.3-FPM)
│   ├── Dockerfile
│   ├── local.ini        (128M upload, 3G memory)
│   ├── www.conf          (FPM pool: max 40 children)
│   └── docker-entrypoint.sh (init script)
├── nginx (stable-alpine)
│   ├── Dockerfile
│   ├── default.conf     (HTTP→HTTPS, Laravel rewrite, 20M body)
│   └── ssl/             (self-signed certs)
└── db (mariadb:10.11)
    ├── conf.d/
    └── data/
```

## Alur Game Play

```
1. User klik "Mainkan" → GET /games/{slug}/play
2. Controller increment play_count + catat play_history
3. Controller cek achievement (first score, play count, dll)
4. Render view games.play → iframe src="/game-files/{folder}/index.html?audio={audio_url}"
5. Game HTML5 berjalan di iframe, bisa fullscreen
6. Saat game over → game panggil POST /api/game/score dengan auth_token
7. Skor tersimpan → leaderboard terupdate
8. BGM otomatis play setelah user pertama kali klik (auto-play policy)
```

## Alur Multiplayer

```
1. User buka game Catur/Tinju → play view dengan lobby multiplayer
2. Klik "Cari Lawan" → JavaScript cari match (Pusher presence channel)
3. Saat match ditemukan → kedua player terhubung
4. Gerakan game dikirim via Pusher private channel
5. Tiap gerakan diterima → update FEN/state → render ulang
6. Game over → skor disubmit seperti biasa
```

## Alur Achievement & Notifikasi

```
1. User melakukan aksi (main game, rate, favorit, komentar)
2. Controller panggil AchievementService::checkAndUnlock()
3. Jika memenuhi threshold → attach pivot + kirim AchievementUnlocked notification
4. Notification tersimpan di tabel notifications (database channel)
5. Navbar bell icon tampilkan unread count badge
6. Dropdown notifikasi tampilkan daftar recent notifications
7. Klik "Tandai dibaca" → markAsRead
```

## Keamanan

- **Session**: Encrypted, database driver, 120 menit lifetime
- **API**: Sanctum token-based, hash token di database
- **Roles**: Spatie permission, middleware `role:super_admin`
- **Social Login**: OAuth 2.0 via Google/GitHub, CSRF protection
- **File Upload**: Validasi tipe (`jpg,png,webp` / `mp3,wav,ogg`), max size (2MB / 5MB)
- **CSRF**: Token via meta tag untuk semua POST AJAX
- **SQL Injection**: Eloquent ORM (parameter binding)
- **XSS**: Blade auto-escape `{{ }}`
