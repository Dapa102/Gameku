<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white">Riwayat Skor</h1>
            <p class="text-gray-400 text-sm mt-1">Semua skor yang pernah kamu cetak</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="game-card overflow-hidden">
                @if($scores->count())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-white/5 bg-white/5">
                                    <th class="py-3 px-4 text-left text-gray-400 font-medium">Game</th>
                                    <th class="py-3 px-4 text-left text-gray-400 font-medium">Skor</th>
                                    <th class="py-3 px-4 text-left text-gray-400 font-medium">Dimainkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($scores as $score)
                                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                        <td class="py-3 px-4">
                                            <a href="{{ route('games.show', $score->game->slug) }}" class="text-accent-light hover:text-accent transition-colors font-medium">
                                                {{ $score->game->title }}
                                            </a>
                                        </td>
                                        <td class="py-3 px-4 font-bold text-white">{{ number_format($score->score) }}</td>
                                        <td class="py-3 px-4 text-gray-500">{{ $score->played_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-white/5">
                        {{ $scores->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <svg class="w-16 h-16 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-white mb-2">Belum Ada Skor</h3>
                        <p class="text-gray-400 mb-6">Mainkan game untuk menyimpan skor!</p>
                        <a href="{{ route('games.index') }}" class="btn-primary !px-6 !py-2.5 text-sm">
                            Mainkan Game
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>