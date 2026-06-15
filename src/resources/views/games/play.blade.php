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
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="game-card !border-white/10 glow overflow-hidden rounded-2xl">
                <div class="aspect-video w-full bg-black" id="game-frame">
                    <iframe src="{{ asset('game-files/' . $game->folder . '/index.html') }}{{ $game->audio_url ? '?audio=' . asset('storage/' . $game->audio_url) : '' }}"
                            class="w-full h-full"
                            frameborder="0"
                            allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>