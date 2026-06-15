<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Jelajahi Game</h1>
                <p class="text-gray-400 text-sm mt-1">Temukan game seru untuk dimainkan</p>
            </div>
            <form action="{{ route('games.index') }}" method="GET" class="relative w-full sm:w-72">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" placeholder="Cari game..." value="{{ request('search') }}"
                       class="w-full pl-10 pr-4 py-2.5 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 text-sm transition-all">
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Categories --}}
            @if($categories->count())
                <div class="flex flex-wrap gap-2 mb-8">
                    <a href="{{ route('games.index') }}"
                       class="category-pill !px-4 !py-2 {{ !request('category') && !request('search') ? 'bg-accent/20 border-accent/40 text-accent-light' : '' }}">
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('games.index', array_filter(['category' => $category->slug, 'search' => request('search')])) }}"
                           class="category-pill !px-4 !py-2 {{ request('category') === $category->slug ? 'bg-accent/20 border-accent/40 text-accent-light' : '' }}">
                            {{ $category->name }}
                            <span class="ml-1.5 px-1.5 py-0.5 rounded-full bg-white/5 text-xs">{{ $category->games_count }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            @if(request('search') || request('category'))
                <div class="flex items-center gap-2 text-sm text-gray-400 mb-4">
                    <span>Filter aktif:</span>
                    @if(request('search'))
                        <span class="category-pill bg-accent/20 border-accent/40 text-accent-light">
                            Pencarian: "{{ request('search') }}"
                            <a href="{{ route('games.index', array_filter(['category' => request('category')])) }}" class="ml-1.5 hover:text-white">&times;</a>
                        </span>
                    @endif
                    @if(request('category'))
                        <span class="category-pill bg-accent/20 border-accent/40 text-accent-light">
                            Kategori: {{ request('category') }}
                            <a href="{{ route('games.index', array_filter(['search' => request('search')])) }}" class="ml-1.5 hover:text-white">&times;</a>
                        </span>
                    @endif
                    <a href="{{ route('games.index') }}" class="text-accent-light hover:text-accent ml-2">Reset</a>
                </div>
            @endif

            @if($games->count())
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
                                    @if($game->average_rating)
                                        <span>★ {{ number_format($game->average_rating, 1) }}</span>
                                        <span>•</span>
                                    @endif
                                    <span>{{ $game->play_count ?? 0 }}x dimainkan</span>
                                </div>
                                <div class="flex items-center gap-2 mt-2">
                                    @if($game->category)
                                        <span class="category-pill text-[10px]">{{ $game->category->name }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $games->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="text-xl font-semibold text-white mb-2">Game Tidak Ditemukan</h3>
                    <p class="text-gray-400">Coba kata kunci pencarian yang berbeda.</p>
                    <a href="{{ route('games.index') }}" class="btn-primary mt-6 !px-6 !py-2.5 text-sm">
                        Tampilkan Semua Game
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>