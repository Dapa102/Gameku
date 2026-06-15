<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white">Game Favorit</h1>
            <p class="text-gray-400 text-sm mt-1">Koleksi game favoritmu</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($favorites->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($favorites as $fav)
                        <a href="{{ route('games.show', $fav->game->slug) }}" class="group game-card">
                            <div class="relative overflow-hidden">
                                <div class="aspect-video bg-gradient-to-br from-accent/20 to-accent-pink/20 flex items-center justify-center">
                                    @if($fav->game->thumbnail)
                                        <img src="{{ asset('storage/' . $fav->game->thumbnail) }}" alt="{{ $fav->game->title }}" class="game-thumb">
                                    @else
                                        <span class="text-white/30 text-4xl font-bold">{{ substr($fav->game->title, 0, 2) }}</span>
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
                                    {{ $fav->game->title }}
                                </h3>
                                <p class="text-xs text-gray-500 mt-1.5">{{ $fav->game->play_count }}x dimainkan</p>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-8">{{ $favorites->links() }}</div>
            @else
                <div class="text-center py-20">
                    <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-white mb-2">Belum Ada Favorit</h3>
                    <p class="text-gray-400 mb-6">Temukan game seru dan tambahkan ke favorit!</p>
                    <a href="{{ route('games.index') }}" class="btn-primary !px-6 !py-2.5 text-sm">
                        Jelajahi Game
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>