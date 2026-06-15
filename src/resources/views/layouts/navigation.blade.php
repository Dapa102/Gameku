<nav x-data="{ open: false, searchOpen: false, searchQuery: '' }" class="sticky top-0 z-50 border-b border-white/5 bg-surface/80 backdrop-blur-2xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold gradient-text shrink-0">
                    GameKu
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('games.index') }}"
                       class="btn-ghost text-sm {{ request()->routeIs('games.*') ? 'text-white bg-white/10' : '' }}">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Game
                    </a>
                    <a href="{{ route('leaderboard') }}"
                       class="btn-ghost text-sm {{ request()->routeIs('leaderboard') ? 'text-white bg-white/10' : '' }}">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        Papan Skor
                    </a>
                    @auth
                        @if(auth()->user()?->isSuperAdmin())
                            <a href="{{ route('admin.games.index') }}"
                               class="btn-ghost text-sm {{ request()->routeIs('admin.*') ? 'text-white bg-white/10' : '' }}">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Admin
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button @click="searchOpen = !searchOpen"
                        class="btn-ghost p-2 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>

                @auth
                    <div x-data="{ notifOpen: false }" class="relative">
                        <button @click="notifOpen = !notifOpen; if(notifOpen) fetch('{{ route('notifications.read') }}?_='+Date.now()).then(() => $el.querySelector('span')?.remove())" @click.away="notifOpen = false"
                                class="btn-ghost p-2 rounded-lg relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-br from-red-500 to-red-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-lg shadow-red-500/30">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                            @endif
                        </button>

                        <div x-show="notifOpen" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             class="absolute right-0 mt-3 w-96 bg-surface border border-white/10 rounded-2xl shadow-2xl z-50 max-h-96 overflow-y-auto">
                            <div class="px-5 py-4 border-b border-white/10">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-accent/15 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-accent-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-white">Notifikasi</span>
                                </div>
                            </div>
                            @forelse(auth()->user()->notifications()->latest()->take(10)->get() as $notification)
                                <div class="px-5 py-4 hover:bg-white/[0.02] transition-colors border-b border-white/[0.04] last:border-b-0 group">
                                    <div class="flex items-start gap-3.5">
                                        <div class="shrink-0 w-9 h-9 rounded-lg bg-accent/15 flex items-center justify-center text-lg">🏆</div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm text-white leading-snug">{{ $notification->data['message'] ?? 'Notifikasi' }}</p>
                                            <div class="flex items-center gap-2 mt-1.5">
                                                <span class="text-[11px] text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                                                @if(is_null($notification->read_at))
                                                    <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                                                @endif
                                            </div>
                                        </div>
                                        @if(is_null($notification->read_at))
                                            <button onclick="event.stopPropagation(); fetch('{{ route('notifications.read', $notification->id) }}?_='+Date.now()).then(r => r.ok && this.closest('.group').remove())"
                                                    class="shrink-0 opacity-0 group-hover:opacity-100 transition-opacity text-[11px] text-accent-light/60 hover:text-accent-light font-medium mt-1">
                                                Tandai telah dibaca
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="flex flex-col items-center justify-center py-12 px-6">
                                    <div class="w-14 h-14 rounded-2xl bg-white/[0.03] flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    </div>
                                    <p class="text-sm text-gray-500 font-medium">Belum ada notifikasi</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 btn-ghost p-1.5 rounded-lg">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-accent to-accent-pink flex items-center justify-center text-white text-sm font-bold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="hidden md:block text-sm font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-white/5">
                                <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                            </div>
                            <x-dropdown-link :href="route('users.show', auth()->user())" class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Profil Publik
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Profile
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('profile.scores')" class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Riwayat Skor
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('profile.favorites')" class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                Game Favorit
                            </x-dropdown-link>

                            <div class="border-t border-white/5"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center gap-2 text-red-400 hover:text-red-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost text-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm !px-4 !py-2">Daftar</a>
                @endauth

                <button @click="open = ! open" class="md:hidden btn-ghost p-2 rounded-lg">
                    <svg class="w-5 h-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="searchOpen" x-cloak
         @click.away="searchOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="border-t border-white/5 bg-surface/95 backdrop-blur-2xl">
        <div class="max-w-3xl mx-auto px-4 py-4">
            <form action="{{ route('games.index') }}" method="GET" class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" x-model="searchQuery" placeholder="Cari game..." value="{{ request('search') }}"
                       class="w-full pl-12 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition-all">
            </form>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-white/5">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('games.index') }}" class="block btn-ghost text-sm w-full text-left {{ request()->routeIs('games.*') ? 'text-white bg-white/10' : '' }}">
                Game
            </a>
            <a href="{{ route('leaderboard') }}" class="block btn-ghost text-sm w-full text-left {{ request()->routeIs('leaderboard') ? 'text-white bg-white/10' : '' }}">
                Papan Skor
            </a>
            @auth
                @if(auth()->user()?->isSuperAdmin())
                    <a href="{{ route('admin.games.index') }}" class="block btn-ghost text-sm w-full text-left {{ request()->routeIs('admin.*') ? 'text-white bg-white/10' : '' }}">
                        Admin
                    </a>
                @endif
            @endauth
        </div>

        @auth
            <div class="border-t border-white/5 px-4 py-3">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-accent to-accent-pink flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="space-y-1">
                    <a href="{{ route('users.show', auth()->user()) }}" class="block btn-ghost text-sm w-full text-left">Profil Publik</a>
                    <a href="{{ route('profile.edit') }}" class="block btn-ghost text-sm w-full text-left">Profile</a>
                    <a href="{{ route('profile.scores') }}" class="block btn-ghost text-sm w-full text-left">Riwayat Skor</a>
                    <a href="{{ route('profile.favorites') }}" class="block btn-ghost text-sm w-full text-left">Game Favorit</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="block btn-ghost text-sm w-full text-left text-red-400">Log Out</button>
                    </form>
                </div>
            </div>
        @else
            <div class="border-t border-white/5 px-4 py-3 space-y-2">
                <a href="{{ route('login') }}" class="block btn-ghost text-sm w-full text-center">Login</a>
                <a href="{{ route('register') }}" class="block btn-primary text-sm w-full text-center">Daftar</a>
            </div>
        @endauth
    </div>
</nav>
