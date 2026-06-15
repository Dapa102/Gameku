<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Leaderboard Global</h1>
                <p class="text-gray-400 text-sm mt-1">Skor tertinggi di seluruh game</p>
            </div>
            <a href="{{ route('games.index') }}" class="btn-ghost text-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Game
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="game-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-white/5 bg-white/5">
                                <th class="py-3 px-4 text-left text-gray-400 font-medium w-12">#</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Pemain</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Game</th>
                                <th class="py-3 px-4 text-right text-gray-400 font-medium">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($scores as $index => $score)
                                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                    <td class="py-3 px-4">
                                        <span class="font-bold {{ $index === 0 ? 'text-yellow-500' : ($index === 1 ? 'text-gray-400' : ($index === 2 ? 'text-orange-500' : 'text-gray-600')) }}">
                                            @if($index == 0) 🥇
                                            @elseif($index == 1) 🥈
                                            @elseif($index == 2) 🥉
                                            @else {{ $scores->firstItem() + $index }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('users.show', $score->user) }}" class="flex items-center gap-3 group">
                                            <div class="w-8 h-8 rounded-full bg-accent/20 flex items-center justify-center text-sm font-bold text-accent-light group-hover:text-accent transition-colors">
                                                {{ strtoupper(substr($score->user->name, 0, 1)) }}
                                            </div>
                                            <span class="font-semibold text-white group-hover:text-accent-light transition-colors">{{ $score->user->name }}</span>
                                        </a>
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('games.show', $score->game->slug) }}" class="text-gray-400 hover:text-white transition-colors">{{ $score->game->title }}</a>
                                    </td>
                                    <td class="py-3 px-4 text-right font-bold text-accent-light">{{ number_format($score->score) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500">
                                        Belum ada skor yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($scores->hasPages())
                    <div class="p-4 border-t border-white/5">
                        {{ $scores->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
