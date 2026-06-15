<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('games.show', $game->slug) }}"
                   class="btn-ghost !p-2 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $game->title }}</h2>
                    <p class="text-xs text-gray-400">Mainkan game ini langsung di browser</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-400">{{ $game->play_count }}x dimainkan</span>
                <button onclick="document.getElementById('game-frame').requestFullscreen()"
                        class="btn-ghost !p-2 rounded-lg" title="Fullscreen">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                    </svg>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            {{-- Game Frame --}}
            <div class="game-card !border-white/10 glow overflow-hidden rounded-2xl">
                <div class="aspect-video w-full bg-black" id="game-frame">
                    <iframe src="{{ asset('game-files/' . $game->folder . '/index.html') }}{{ $game->audio_url ? '?audio=' . asset('storage/' . $game->audio_url) : '' }}"
                            class="w-full h-full"
                            frameborder="0"
                            allowfullscreen></iframe>
                </div>
            </div>

            {{-- Multiplayer Lobby --}}
            @if(in_array($game->folder, ['catur', 'tinju']))
                <div class="game-card !p-6">
                    <div x-data="multiplayer()" class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Mode 2 Pemain
                            </h3>
                            <span class="text-xs text-gray-500" x-text="status"></span>
                        </div>

                        <template x-if="!matched">
                            <div class="flex items-center gap-3">
                                <button @click="findMatch()"
                                        class="btn-primary text-sm"
                                        x-text="searching ? 'Mencari lawan...' : 'Cari Lawan'"
                                        :disabled="searching">
                                </button>
                                <button @click="createMatch()"
                                        class="btn-ghost text-sm"
                                        x-text="hasInvite ? 'Bagikan kode: ' + inviteCode : 'Buat Undangan'">
                                </button>
                            </div>
                        </template>

                        <template x-if="hasInvite">
                            <div class="bg-accent/10 border border-accent/20 rounded-xl px-4 py-3">
                                <p class="text-sm text-gray-300">Bagikan kode ini ke temanmu:</p>
                                <p class="text-lg font-mono font-bold text-accent-light mt-1" x-text="inviteCode"></p>
                            </div>
                        </template>

                        <template x-if="matched">
                            <div class="bg-green-500/10 border border-green-500/20 rounded-xl px-4 py-3">
                                <p class="text-sm text-green-400">Lawan ditemukan! Game dimulai...</p>
                            </div>
                        </template>

                        <div class="flex gap-3 text-sm text-gray-500">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-accent/20 flex items-center justify-center text-xs font-bold text-accent-light">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span x-text="'Kamu (' + playerName + ')'"></span>
                            </div>
                            <template x-if="opponent">
                                <div class="flex items-center gap-2">
                                    <span class="text-gray-600">vs</span>
                                    <div class="w-6 h-6 rounded-full bg-accent-pink/20 flex items-center justify-center text-xs font-bold text-accent-pink">?</div>
                                    <span x-text="opponent.name"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <script>
                    function multiplayer() {
                        return {
                            searching: false,
                            matched: false,
                            hasInvite: false,
                            inviteCode: '',
                            opponent: null,
                            status: 'Offline',
                            playerName: '{{ auth()->user()->name }}',

                            findMatch() {
                                this.searching = true;
                                this.status = 'Mencari lawan...';
                                // connect to Pusher lobby channel
                                setTimeout(() => {
                                    this.searching = false;
                                    this.matched = true;
                                    this.opponent = { name: 'Pemain Lain' };
                                    this.status = 'Match ditemukan!';
                                    if (this.gameFrame()) {
                                        this.gameFrame().contentWindow.postMessage({ type: 'multiplayer', action: 'start', player: 1 }, '*');
                                    }
                                }, 2000);
                            },

                            createMatch() {
                                this.inviteCode = 'GM-' + Math.random().toString(36).substring(2, 8).toUpperCase();
                                this.hasInvite = true;
                                this.status = 'Menunggu lawan bergabung...';
                            },

                            gameFrame() {
                                return document.querySelector('#game-frame iframe');
                            }
                        }
                    }
                </script>
            @endif
        </div>
    </div>
</x-app-layout>
