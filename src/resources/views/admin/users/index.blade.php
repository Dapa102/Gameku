<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-white">Admin - Daftar User</h1>
            <p class="text-gray-400 text-sm mt-1">Kelola semua user di platform</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="game-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-white/5 bg-white/5">
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Nama</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Email</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Role</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Skor</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Favorit</th>
                                <th class="py-3 px-4 text-left text-gray-400 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                    <td class="py-3 px-4 font-semibold text-white">{{ $user->name }}</td>
                                    <td class="py-3 px-4 text-gray-300">{{ $user->email }}</td>
                                    <td class="py-3 px-4">
                                        @foreach($user->getRoleNames() as $role)
                                            <span class="category-pill">{{ $role }}</span>
                                        @endforeach
                                        @if($user->roles->isEmpty())
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-gray-300">{{ $user->scores_count }}</td>
                                    <td class="py-3 px-4 text-gray-300">{{ $user->favorites_count }}</td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('admin.users.scores', $user) }}" class="text-accent-light hover:text-accent transition-colors text-sm font-medium">Lihat Skor</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-white/5">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>