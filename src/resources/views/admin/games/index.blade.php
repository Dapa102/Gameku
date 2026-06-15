<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Admin</h1>
                <p class="text-gray-400 text-sm mt-1">Kelola game dan kategori platform</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.categories.index') }}" class="btn-ghost !px-4 !py-2 text-sm {{ request()->routeIs('admin.categories.*') ? 'text-white bg-white/10' : '' }}">
                    Kategori
                </a>
                <a href="{{ route('admin.games.create') }}" class="btn-primary !px-4 !py-2 text-sm">
                    + Tambah Game
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-xl mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="game-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-white/5 bg-white/5">
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Game</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Kategori</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Rating</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Skor</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Aktif</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($games as $game)
                                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-white">{{ $game->title }}</div>
                                        <div class="text-xs text-gray-500">/game-files/{{ $game->folder }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($game->category)
                                            <span class="category-pill">{{ $game->category->name }}</span>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-gray-300">{{ $game->average_rating ? number_format($game->average_rating, 1) : '-' }}</td>
                                    <td class="py-3 px-4 text-gray-300">{{ $game->scores_count }}</td>
                                    <td class="py-3 px-4">
                                        <span class="{{ $game->is_active ? 'text-green-400' : 'text-red-400' }}">
                                            {{ $game->is_active ? 'Ya' : 'Tidak' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.games.show', $game) }}" class="text-white/60 hover:text-white transition-colors text-sm font-medium">Detail</a>
                                            <a href="{{ route('admin.games.edit', $game) }}" class="text-accent-light hover:text-accent transition-colors text-sm font-medium">Edit</a>
                                            <form action="{{ route('admin.games.destroy', $game) }}" method="POST" onsubmit="return confirm('Hapus game ini?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-400 hover:text-red-300 transition-colors text-sm font-medium">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-white/5">
                    {{ $games->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>