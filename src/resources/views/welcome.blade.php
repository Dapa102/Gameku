<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>GameKu - Portal Game Seru</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-surface">
    <nav class="fixed top-0 w-full z-50 border-b border-white/5 bg-surface/80 backdrop-blur-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="/" class="text-xl font-bold gradient-text">
                    GameKu
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ route('games.index') }}" class="btn-ghost text-sm">Jelajahi</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-ghost text-sm">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn-ghost text-sm text-red-400">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost text-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm !px-4 !py-2">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-accent/5 via-transparent to-surface pointer-events-none"></div>
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-accent/10 rounded-full blur-3xl animate-pulse-slow"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-accent-pink/10 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1.5s"></div>

        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <h1 class="text-6xl md:text-8xl font-bold mb-6 animate-fade-in">
                <span class="gradient-text">GameKu</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-400 mb-4 animate-slide-up">
                Portal Game Seru, Mainkan Langsung di Browser!
            </p>
            <p class="text-gray-500 mb-10 max-w-2xl mx-auto animate-slide-up" style="animation-delay: 0.1s">
                Kumpulan game HTML5 seru. Kumpulkan skor, bersaing di leaderboard, dan jadilah yang terbaik!
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-slide-up" style="animation-delay: 0.2s">
                <a href="{{ route('games.index') }}" class="btn-primary text-lg !px-10 !py-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Mainkan Sekarang
                </a>
                <a href="#games" class="btn-ghost text-lg !px-8 !py-4">
                    Lihat Game
                </a>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </section>

    {{-- Categories --}}
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Kategori Game</h2>
                <p class="text-gray-400">Temukan game favoritmu berdasarkan kategori</p>
            </div>
            @php $categories = App\Models\Category::withCount('games')->get(); @endphp
            @if($categories->count())
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('games.index') }}"
                       class="category-pill !px-5 !py-2.5 !text-sm {{ !request('category') ? 'bg-accent/20 border-accent/40 text-accent-light' : '' }}">
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('games.index', ['category' => $category->slug]) }}"
                           class="category-pill !px-5 !py-2.5 !text-sm">
                            {{ $category->name }}
                            <span class="ml-1.5 px-1.5 py-0.5 rounded-full bg-white/5 text-xs">{{ $category->games_count }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Featured Games --}}
    <section id="games" class="pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @php
                $featured = App\Models\Game::active()
                    ->withAvg('ratings', 'rating')
                    ->withCount('scores')
                    ->latest()
                    ->take(3)
                    ->get();
                $games = App\Models\Game::active()
                    ->withAvg('ratings', 'rating')
                    ->withCount('scores')
                    ->latest()
                    ->skip(3)
                    ->take(8)
                    ->get();
            @endphp

            @if($featured->count())
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-8 flex items-center gap-3">
                    <span class="w-1 h-8 bg-accent rounded-full inline-block"></span>
                    Game Terbaru
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                    @foreach($featured as $game)
                        <a href="{{ route('games.show', $game->slug) }}" class="group game-card glow">
                            <div class="relative overflow-hidden">
                                <div class="aspect-video bg-gradient-to-br from-accent/20 to-accent-pink/20 flex items-center justify-center">
                                    @if($game->thumbnail)
                                        <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="game-thumb">
                                    @else
                                        <span class="text-white/30 text-6xl font-bold">{{ substr($game->title, 0, 2) }}</span>
                                    @endif
                                </div>
                                <div class="game-overlay">
                                    <span class="play-btn btn-primary text-sm !px-6 !py-2.5">
                                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                        Mainkan
                                    </span>
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-white group-hover:text-accent-light transition-colors mb-2">
                                    {{ $game->title }}
                                </h3>
                                <div class="flex items-center gap-3 text-sm text-gray-400">
                                    @if($game->ratings_avg_rating)
                                        <span class="game-stat">
                                            <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                            {{ number_format($game->ratings_avg_rating, 1) }}
                                        </span>
                                    @endif
                                    <span class="game-stat">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $game->scores_count }}x dimainkan
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            @if($games->count())
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-8 flex items-center gap-3">
                    <span class="w-1 h-8 bg-accent-pink rounded-full inline-block"></span>
                    Semua Game
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($games as $game)
                        <a href="{{ route('games.show', $game->slug) }}" class="group game-card">
                            <div class="relative overflow-hidden">
                                <div class="aspect-video bg-gradient-to-br from-accent/20 to-accent-pink/20 flex items-center justify-center">
                                    @if($game->thumbnail)
                                        <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="game-thumb">
                                    @else
                                        <span class="text-white/30 text-4xl font-bold">{{ substr($game->title, 0, 2) }}</span>
                                    @endif
                                </div>
                                <div class="game-overlay">
                                    <span class="play-btn btn-primary text-sm !px-5 !py-2">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                        Mainkan
                                    </span>
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-white group-hover:text-accent-light transition-colors text-sm">
                                    {{ $game->title }}
                                </h3>
                                <div class="flex items-center gap-2 mt-1.5 text-xs text-gray-400">
                                    @if($game->ratings_avg_rating)
                                        <span>★ {{ number_format($game->ratings_avg_rating, 1) }}</span>
                                        <span>•</span>
                                    @endif
                                    <span>{{ $game->scores_count }}x dimainkan</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="text-center mt-12">
                    <a href="{{ route('games.index') }}" class="btn-primary text-lg !px-10 !py-3">
                        Lihat Semua Game
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <footer class="border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-xl font-bold gradient-text">GameKu</span>
                    <span class="text-sm text-gray-500">— Portal Game Seru</span>
                </div>
                <p class="text-sm text-gray-500">
                    &copy; {{ date('Y') }} GameKu. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>