# Desain GameKu

## UI/UX Philosophy

GameKu mengadopsi tampilan **dark theme** terinspirasi dari portal game modern seperti CrazyGames, dengan fokus pada:

1. **Immersive** — Latar gelap mengurangi silau, game lebih menonjol
2. **Glassmorphism** — Efek kaca (transparansi, blur, border tipis) untuk depth
3. **Konsisten** — Setiap halaman menggunakan komponen yang sama (card, button, form)
4. **Responsif** — Grid games 1→2→3 kolom, sidebar collapse di mobile
5. **Aksesibel** — Kontras cukup, icon jelas, feedback visual tiap interaksi

## Color Palette

```css
/* Core */
--color-surface: #1a1b2e;       /* Latar utama */
--color-card: #252640;          /* Kartu / container */
--color-card-hover: #2d2e4a;    /* Kartu saat hover */

/* Accent Gradient */
--color-accent: #8b5cf6;        /* Ungu (primary) */
--color-accent-light: #a78bfa;  /* Ungu terang (hover/active) */
--color-accent-pink: #ec4899;   /* Pink (secondary accent) */

/* Text */
--color-text: #ffffff;          /* Teks utama */
--color-text-secondary: #9ca3af; /* Teks sekunder (gray-400) */
--color-text-muted: #6b7280;    /* Teks redup (gray-500) */

/* Status */
--color-success: #10b981;       /* Hijau (success) */
--color-warning: #f59e0b;       /* Kuning (warning) */
--color-danger: #ef4444;        /* Merah (error/danger) */
--color-star: #fbbf24;          /* Kuning rating (yellow-400) */
--color-favorite: #f87171;      /* Merah favorit (red-400) */

/* Cards */
--card-bg: rgba(37, 38, 64, 0.8);       /* Card background */
--card-border: rgba(255, 255, 255, 0.05); /* Card border */
--card-border-hover: rgba(139, 92, 246, 0.3); /* Card border hover */
```

## Komponen UI

### Game Card
```
┌──────────────────────┐
│ [Thumbnail]          │  ← aspect-video, gradient fallback
│                      │
│  Nama Game           │  ← font-semibold text-white
│  🎮 Kategori        │  ← category-pill
│  ⭐ 4.2 • ❤️ 12     │  ← rating + favorite count
└──────────────────────┘
```
- Border: 1px white/5 → hover: accent/30 glow
- Background: card-bg with backdrop-blur
- Scale: 1 → 1.02 on hover
- Transition: all 0.3s ease

### Button
```css
.btn-primary {
  background: linear-gradient gradient-to-r dari accent ke accent-pink;
  padding: 0.5rem 1.5rem;
  border-radius: 0.75rem;  /* rounded-xl */
  font-weight: 600;
  transition: all 0.2s;
}
.btn-primary:hover {
  opacity: 0.9;
  transform: scale(1.02);
  box-shadow: 0 0 20px accent/50%;
}
```

### Form Input
- Background: white/5
- Border: white/10
- Focus: border accent/50 + ring accent/30
- Placeholder: gray-500
- Padding: 0.75rem 1rem
- Border-radius: 0.75rem

### Navigation
```
┌─────────────────────────────────────────────────────────────────┐
│ Logo  Games  Papan Skor  [Admin]     [🔔 2]  [👤 User ▼]  ☰   │
└─────────────────────────────────────────────────────────────────┘
```
- Left: Logo + nav links (Games, Papan Skor, Admin for super_admin)
- Center: Search bar (slide-down toggle)
- Right: Notification bell (unread count badge) + User dropdown
- User dropdown: Profil Publik, Profile, Riwayat Skor, Game Favorit, Logout
- Mobile: Hamburger menu dengan slide-down (all links + user info)
- Notification dropdown: daftar recent, "Tandai dibaca" link

### Social Login Buttons
```
┌─────────────────┬─────────────────┐
│  [Google]       │  [GitHub]       │  ← bg-white/5, hover:bg-white/10
└─────────────────┴─────────────────┘
```
Muncul di halaman login dengan separator "Atau masuk dengan".

## Game Detail Page Layout

```
┌──────────────────────────────────────────────────┬──────────────┐
│                                                  │  Info Game   │
│  [Thumbnail / Preview]                           │  ├ Kategori  │
│                                                  │  ├ Rating    │
│  Deskripsi                                       │  └ Dimainkan │
│                                                  │              │
│  Cara Bermain                                    │  [Mainkan]   │
│                                                  │              │
│  ⭐⭐⭐⭐⭐  Beri Rating                           │  Leaderboard │
│                                                  │  ├ 🥇 User 1 │
│  ❤️  Favoritkan                                  │  ├ 🥈 User 2 │
│                                                  │  └ 🥉 User 3 │
│  💬 Komentar (N)                                 │              │
│  [Input komentar......] [Kirim]                  │              │
│  ┌ User A • 2m ago ┐                            │              │
│  │ Komentar ....   │                            │              │
│  └─────────────────┘                            │              │
│  ... (pagination)                                │              │
├──────────────────────────────────────────────────┴──────────────┤
│  Main Content (col-span-2)         Sidebar (col-span-1)        │
└─────────────────────────────────────────────────────────────────┘
```

### Perubahan dari versi sebelumnya:
- Komentar menggunakan pagination (10 per halaman) dengan `{{ $comments->links() }}`
- Avatar komentar jadi link ke profil publik
- Flash message pencapaian muncul di atas konten (jika ada achievement baru)

## User Profile Page Layout

```
┌─────────────────────────────┬───────────────────────────────────┐
│   [👤 Avatar]              │  Pencapaian (N)                   │
│   Nama User                 │  ┌────┐ ┌────┐ ┌────┐ ┌────┐   │
│   Bio                       │  │🎯  │ │🏆  │ │💎  │ │🎮  │   │
│   Bergabung 3 bulan lalu    │  │FS  │ │HS  │ │SM  │ │GE  │   │
│                             │  └────┘ └────┘ └────┘ └────┘   │
│  ┌───────┬───────┬───────┐  │                                   │
│  │ Total │ Main  │ Fav   │  │  Skor Tertinggi                   │
│  │ 15000 │   25  │   4   │  │  ┌ Game A  ████████████ 5000  ┐  │
│  └───────┴───────┴───────┘  │  └ Game B  ████████████ 3000  ┘  │
│                             │                                   │
│  Profile Info (col-span-1)  │  Main Content (col-span-2)       │
└─────────────────────────────┴───────────────────────────────────┘
```

## Leaderboard Global Page Layout

```
┌─────────────────────────────────────────────────────────────────┐
│  # │ Pemain      │ Game            │ Skor                       │
├───┼─────────────┼─────────────────┼────────────────────────────┤
│ 🥇│ 👤 Alice    │ Flappy Bird     │                    15,000  │
│ 🥈│ 👤 Bob      │ Ular            │                    12,000  │
│ 🥉│ 👤 Charlie  │ Catur           │                    10,000  │
│ 4 │ 👤 Dave     │ Pesawat Tempur  │                     8,500  │
│ ..│ ........... │ ............... │                     .....  │
└───┴─────────────┴─────────────────┴────────────────────────────┘
└──────────────────────────── pagination ────────────────────────┘
```

## Game Play + Multiplayer Layout

```
┌─────────────────────────────────────────────────────────────────┐
│ ← Back      Nama Game            Mode 2 Pemain                 │
│             Mainkan langsung     ═══════════════════            │
│                                  [Cari Lawan] [Buat Undangan] │
│                                  Status: Mencari lawan...      │
│ ┌─────────────────────────────────────────────────────────────┐│
│ │                                                             ││
│ │              [Game HTML5 iframe]                            ││
│ │                                                             ││
│ └─────────────────────────────────────────────────────────────┘│
│                        🎮 x dimainkan                    [⛶]  │
└─────────────────────────────────────────────────────────────────┘
```

### Multiplayer Lobby (Alpine.js)
- State: searching / matched / waiting for invite
- Tombol "Cari Lawan" → animasi pencarian, match setelah 2s (mock)
- Tombol "Buat Undangan" → generate kode undangan
- Saat matched → kirim postMessage ke iframe untuk mulai game
- Tampilkan info player (Kamu vs Lawan)

## Admin Game Detail Page

```
├───────────────────────────────────┬─────────────────────────────┤
│  Informasi Game                   │  Statistik                  │
│  ├ Folder, Kategori               │  ├ ⭐ Rating Rata-rata     │
│  ├ Status, Creator                │  ├ Total Rating             │
│  └ Deskripsi                      │  ├ ❤️ Favorit              │
│                                   │  └ Dimainkan                │
│  [Thumbnail Preview]              │                             │
│                                   │  Distribusi Rating          │
│  💬 Komentar (N)                  │  ├ 5 ★★★★★ ██████  10      │
│  ┌ A • 2m ago ┐                   │  ├ 4 ★★★★  ████     5      │
│  │ Komentar... │                  │  ├ 3 ★★★   ██        2      │
│  └────────────┘                   │  └ ...                     │
│                                   │                             │
│                                   │  Yang Memberi Rating        │
│                                   │  ├ A User • 5★             │
│                                   │  └ B User • 4★             │
│                                   │                             │
│                                   │  Yang Memfavoritkan         │
│                                   │  ├ A User                   │
│                                   │  └ B User                   │
├───────────────────────────────────┴─────────────────────────────┤
│  Main Content (col-span-2)               Sidebar (col-span-1)  │
└─────────────────────────────────────────────────────────────────┘
```

## Admin Categories Pages

### Index
```
┌─────────────────────────────────────────────────────────────────┐
│ Nama         │ Slug       │ Jumlah Game │ Aksi                  │
├──────────────┼───────────┼─────────────┼───────────────────────┤
│ Strategi     │ strategi  │ 2           │ Edit  Hapus           │
│ Aksi         │ aksi      │ 4           │ Edit  Hapus           │
│ Teka-teki    │ teka-teki │ 1           │ Edit  Hapus           │
└──────────────┴───────────┴─────────────┴───────────────────────┘
└────────────────────────── pagination ──────────────────────────┘
```

### Create / Edit
```
┌─────────────────────────────────────────────────────────────────┐
│ Nama Kategori    [________________________]                    │
│ Deskripsi        [                        ]                    │
│                  [                        ]                    │
│                                                               │
│ [Simpan]  [Batal]                                              │
└─────────────────────────────────────────────────────────────────┘
```

## Game Design (HTML5 Canvas Games)

### Pola Umum
Semua game menggunakan **Canvas 2D API** dengan `requestAnimationFrame` (atau `setInterval` untuk kompatibilitas):

```javascript
var canvas = document.getElementById('gameCanvas');
var ctx = canvas.getContext('2d');
canvas.width = 800;
canvas.height = 500;

function gameLoop() {
    update();
    draw();
    requestAnimationFrame(gameLoop);
}
```

### Fitur Bawaan Tiap Game
- **Fullscreen**: Tombol toggle fullscreen
- **BGM**: `?audio=` parameter dari iframe, auto-play setelah klik pertama
- **Score submission**: `POST /api/game/score` dengan `auth_token`
- **Back**: Tombol "Keluar" panggil `window.top.history.back()`
- **Multiplayer** (Catur & Tinju): Kirim gerakan via `postMessage` ke parent → Pusher → lawan

### Daftar Game & Kontrol

| Game | Kontrol P1 | Kontrol P2 | Target |
|------|-----------|-----------|--------|
| Tebak Warna | Klik warna | - | Tebak warna dari RGB |
| Ular | ↑↓←→ | - | Makan makanan, jangan nabrak |
| Flappy Bird | SPACE / Click | - | Terbang lewati pipa |
| Catur | Klik + klik | - / WebSocket | Skakmat lawan / AI |
| Pesawat Tempur | WASD + SPACE | - | Tembak musuh, jaga HP |
| Tinju | WASD + SPACE | ↑↓←→ + ENTER / WebSocket / AI | KO lawan |

### Snapshot Detail Game

| Game | Teknologi | AI? | Multiplayer? | HP? | Level? |
|------|-----------|-----|-------------|-----|--------|
| Tebak Warna | Canvas + DOM | - | - | - | Ya (6 tingkat) |
| Ular | Canvas | - | - | - | Ya (speed ↑) |
| Flappy Bird | Canvas | - | - | - | Ya (gravity ↑) |
| Catur | Canvas | Ya (random) | ✅ Pusher | - | - |
| Pesawat Tempur | Canvas | Ya | - | Ya (bar) | - |
| Tinju | Canvas | Ya (state machine) | ✅ Pusher | Ya (bar + block durability) | - |

## Mobile & Responsive

- **Games.index**: Grid 1→2→3 kolom (mobile→tablet→desktop)
- **Games.show**: Stack vertikal di mobile, sidebar geser ke bawah
- **Navigation**: Mobile hamburger menu dengan semua link (Games, Papan Skor, Admin)
- **User profile**: Grid collapse jadi stack vertikal di mobile
- **Leaderboard**: Table dengan horizontal scroll di mobile
- **Admin**: Table horizontal scroll di mobile
- **Game iframe**: 100% width, aspect-ratio, touch controls di game tertentu
