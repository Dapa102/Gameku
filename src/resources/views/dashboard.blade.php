<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white">Dashboard</h1>
            <p class="text-gray-400 text-sm mt-1">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="game-card !p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white">{{ \App\Models\Game::active()->count() }}</p>
                            <p class="text-sm text-gray-400">Game Tersedia</p>
                        </div>
                    </div>
                </div>
                <div class="game-card !p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-yellow-500/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white">{{ \App\Models\GameScore::whereHas('game', fn($q) => $q->active())->where('user_id', Auth::id())->count() }}</p>
                            <p class="text-sm text-gray-400">Skor Tersimpan</p>
                        </div>
                    </div>
                </div>
                <div class="game-card !p-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-red-500/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white">{{ \App\Models\Favorite::where('user_id', Auth::id())->count() }}</p>
                            <p class="text-sm text-gray-400">Game Favorit</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="game-card !p-8 text-center">
                <h2 class="text-2xl font-bold text-white mb-3">Selamat Datang di GameKu!</h2>
                <p class="text-gray-400 mb-6 max-w-lg mx-auto">Mainkan game seru, kumpulkan skor tertinggi, dan buktikan kamu yang terbaik di leaderboard!</p>
                <a href="{{ route('games.index') }}" class="btn-primary !px-8 !py-3">
                    Mulai Main
                </a>
            </div>
        </div>
    </div>
</x-app-layout>