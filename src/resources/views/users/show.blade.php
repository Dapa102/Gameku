<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-white">{{ $user->name }}</h1>
                <p class="text-gray-400 text-sm mt-1">Profil publik pengguna</p>
            </div>
            @auth
                @if(auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}" class="btn-ghost text-sm">Edit Profil</a>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Profile Info --}}
                <div class="game-card !p-8 text-center">
                    <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-accent to-accent-pink flex items-center justify-center text-3xl font-bold text-white mb-4"
                         style="{{ $user->avatar ? 'background-image: url(' . $user->avatar . '); background-size: cover;' : '' }}">
                        @if(!$user->avatar)
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <h2 class="text-xl font-bold text-white">{{ $user->name }}</h2>
                    @if($user->bio)
                        <p class="text-gray-400 text-sm mt-2">{{ $user->bio }}</p>
                    @endif
                    <p class="text-gray-500 text-xs mt-2">Bergabung {{ $user->created_at->diffForHumans() }}</p>

                    <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-white/10">
                        <div>
                            <p class="text-2xl font-bold text-accent-light">{{ number_format($totalScore) }}</p>
                            <p class="text-xs text-gray-500">Total Skor</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-white">{{ $gamesPlayed }}</p>
                            <p class="text-xs text-gray-500">Dimainkan</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-red-400">{{ $favoritesCount }}</p>
                            <p class="text-xs text-gray-500">Favorit</p>
                        </div>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Achievements --}}
                    @if($achievements->count())
                        <div class="game-card !p-6">
                            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                Pencapaian ({{ $achievements->count() }})
                            </h3>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                @foreach($achievements as $a)
                                    <div class="bg-white/5 rounded-xl p-3 text-center" title="{{ $a->description }}">
                                        <span class="text-2xl">{{ $a->icon }}</span>
                                        <p class="text-xs text-white font-medium mt-1">{{ $a->name }}</p>
                                        <p class="text-[10px] text-gray-500">{{ $a->pivot->unlocked_at->diffForHumans() }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Scores --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Skor Tertinggi</h3>
                        @if($scores->count())
                            <div class="space-y-2">
                                @foreach($scores as $score)
                                    <a href="{{ route('games.show', $score->game->slug) }}" class="flex items-center justify-between px-4 py-3 rounded-xl bg-white/5 hover:bg-white/10 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-accent/20 flex items-center justify-center text-sm font-bold text-accent-light">{{ strtoupper(substr($score->game->title, 0, 2)) }}</div>
                                            <div>
                                                <p class="text-sm font-medium text-white">{{ $score->game->title }}</p>
                                            </div>
                                        </div>
                                        <span class="text-sm font-bold text-accent-light">{{ number_format($score->score) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-sm text-center py-4">Belum ada skor.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
