<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-white">Admin - Kategori</h1>
                <p class="text-gray-400 text-sm mt-1">Kelola kategori game</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.games.index') }}" class="btn-ghost !px-4 !py-2 text-sm">
                    Game
                </a>
                <a href="{{ route('admin.categories.create') }}" class="btn-primary !px-4 !py-2 text-sm">
                    + Tambah Kategori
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
            @if(session('error'))
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl mb-6 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="game-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-white/5 bg-white/5">
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Nama</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Slug</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Jumlah Game</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-white">{{ $category->name }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-gray-400">{{ $category->slug }}</td>
                                    <td class="py-3 px-4 text-gray-300">{{ $category->games_count }}</td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-accent-light hover:text-accent transition-colors text-sm font-medium">Edit</a>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
