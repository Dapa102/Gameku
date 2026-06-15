<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                    <a href="{{ route('admin.games.index') }}" class="hover:text-white transition-colors">Admin - Game</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-white">{{ $game->title }}</span>
                </nav>
                <h1 class="text-2xl md:text-3xl font-bold text-white">{{ $game->title }}</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.games.edit', $game) }}" class="btn-primary !px-4 !py-2 text-sm">Edit Game</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Game Info --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Informasi Game</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">Folder</span>
                                <p class="text-white font-medium mt-0.5">{{ $game->folder }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Kategori</span>
                                <p class="text-white font-medium mt-0.5">{{ $game->category->name ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Status</span>
                                <p class="mt-0.5">
                                    <span class="{{ $game->is_active ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $game->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-500">Dibuat oleh</span>
                                <p class="text-white font-medium mt-0.5">{{ $game->creator->name ?? '-' }}</p>
                            </div>
                        </div>
                        @if($game->description)
                            <div class="mt-4 pt-4 border-t border-white/5">
                                <span class="text-gray-500 text-sm">Deskripsi</span>
                                <p class="text-gray-300 mt-1">{{ $game->description }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Thumbnail Preview --}}
                    @if($game->thumbnail)
                        <div class="game-card !p-6">
                            <h3 class="text-lg font-bold text-white mb-3">Thumbnail</h3>
                            <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="w-full rounded-xl max-h-80 object-cover">
                        </div>
                    @endif

                    {{-- Comments --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            Komentar ({{ $game->comments->count() }})
                        </h3>

                        @forelse($game->comments as $comment)
                            <div class="flex gap-3 bg-white/5 rounded-xl p-4 mb-3">
                                <div class="w-8 h-8 rounded-full bg-accent/20 flex items-center justify-center text-xs font-bold text-accent-light shrink-0">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-white">{{ $comment->user->name }}</span>
                                        <span class="text-xs text-gray-500 shrink-0">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-sm text-gray-400 mt-1">{{ $comment->comment }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-4">Belum ada komentar.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Stats --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Statistik</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-sm">Rating Rata-rata</span>
                                <span class="text-yellow-400 font-medium flex items-center gap-1">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    {{ $averageRating ? number_format($averageRating, 1) : '-' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-sm">Total Rating</span>
                                <span class="text-white font-medium">{{ $ratingsCount }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-sm">Favorit</span>
                                <span class="text-red-400 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    {{ $favoritesCount }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-sm">Dimainkan</span>
                                <span class="text-white font-medium">{{ $game->play_count }}x</span>
                            </div>
                        </div>
                    </div>

                    {{-- Rating Distribution --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Distribusi Rating</h3>
                        <div class="space-y-2">
                            @foreach($ratingCounts as $star => $count)
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="flex items-center gap-0.5 w-32 text-yellow-400">
                                        <span class="font-medium text-sm w-3 text-right mr-1">{{ $star }}</span>
                                        @for($s = 0; $s < $star; $s++)
                                            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                        @endfor
                                    </span>
                                    <div class="flex-1 h-2 bg-white/5 rounded-full overflow-hidden">
                                        <div class="h-full bg-yellow-400 rounded-full transition-all" style="width: {{ ($count / $totalRatings) * 100 }}%"></div>
                                    </div>
                                    <span class="text-gray-500 w-8 text-right">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Who Rated --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Yang Memberi Rating ({{ $ratings->count() }})</h3>
                        @forelse($ratings as $rating)
                            <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-accent/20 flex items-center justify-center text-xs font-bold text-accent-light shrink-0">
                                        {{ strtoupper(substr($rating->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-white">{{ $rating->user->name }}</span>
                                </div>
                                <span class="text-yellow-400 text-sm flex items-center gap-0.5">
                                    {{ $rating->rating }}
                                    <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </span>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-4">Belum ada rating.</p>
                        @endforelse
                    </div>

                    {{-- Who Favorited --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Yang Memfavoritkan ({{ $favorites->count() }})</h3>
                        @forelse($favorites as $fav)
                            <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-red-500/20 flex items-center justify-center text-xs font-bold text-red-400 shrink-0">
                                        {{ strtoupper(substr($fav->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-white">{{ $fav->user->name }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-4">Belum ada yang memfavoritkan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
