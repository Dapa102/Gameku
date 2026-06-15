<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white">Skor: {{ $user->name }}</h1>
            <p class="text-gray-400 text-sm mt-1">Riwayat skor yang pernah dicetak oleh {{ $user->name }}</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="game-card overflow-hidden">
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
                                    <td class="py-3 px-4 text-white">{{ $score->game->title }}</td>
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
            </div>
        </div>
    </div>
</x-app-layout>