<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                    <a href="{{ route('games.index') }}" class="hover:text-white transition-colors">Game</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-white">{{ $game->title }}</span>
                </nav>
                <h1 class="text-2xl md:text-3xl font-bold text-white">{{ $game->title }}</h1>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Game Thumbnail / Preview --}}
                    <div class="group relative game-card !border-0 glow overflow-hidden rounded-2xl">
                        <div class="aspect-video bg-gradient-to-br from-accent/20 to-accent-pink/20 flex items-center justify-center">
                            @if($game->thumbnail)
                                <img src="{{ asset('storage/' . $game->thumbnail) }}" alt="{{ $game->title }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-white/20 text-8xl font-bold">{{ substr($game->title, 0, 2) }}</span>
                            @endif
                        </div>
                        <a href="{{ route('games.play', $game->slug) }}"
                           class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="btn-primary text-lg !px-10 !py-4 transform scale-90 group-hover:scale-100 transition-transform">
                                <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                Mainkan Sekarang
                            </span>
                        </a>
                    </div>

                    {{-- Description --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Deskripsi
                        </h3>
                        <p class="text-gray-400 leading-relaxed">{{ $game->description ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    {{-- Instructions --}}
                    @if($game->instructions)
                        <div class="game-card !p-6">
                            <h3 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                </svg>
                                Cara Bermain
                            </h3>
                            <p class="text-gray-400 leading-relaxed">{{ $game->instructions }}</p>
                        </div>
                    @endif

                    {{-- Rating --}}
                    @auth
                        <div class="game-card !p-6">
                            <h3 class="text-lg font-bold text-white mb-4">Beri Rating</h3>
                            <div class="flex gap-1 text-3xl" id="star-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <button class="star cursor-pointer transition-all hover:scale-110 {{ $userRating && $i <= $userRating ? 'text-yellow-400' : 'text-gray-600' }} hover:text-yellow-400"
                                            data-rating="{{ $i }}">★</button>
                                @endfor
                            </div>
                        </div>
                    @endauth

                    {{-- Favorite --}}
                    @auth
                        <div class="game-card !p-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-bold text-white">Favorit</h3>
                                <button id="favorite-btn"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-medium transition-all duration-200 {{ $isFavorited ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-white/5 text-gray-400 border border-white/10 hover:bg-white/10' }}">
                                    <svg class="w-5 h-5" :class="'{{ $isFavorited ? 'fill-current' : 'fill-none' }}'" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    <span id="favorite-text">{{ $isFavorited ? 'Difavoritkan' : 'Favoritkan' }}</span>
                                </button>
                            </div>
                        </div>
                    @endauth

                    {{-- Comments --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            Komentar ({{ $comments->total() }})
                        </h3>

                        {{-- Comment Form --}}
                        @auth
                            <div class="mb-6">
                                <form id="comment-form" class="flex gap-3">
                                    <input type="text" id="comment-input"
                                           class="flex-1 bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm placeholder-gray-500 focus:outline-none focus:border-accent/50 transition-colors"
                                           placeholder="Tulis komentar..." maxlength="1000" required>
                                    <button type="submit" class="btn-primary !py-2 !px-5 text-sm">
                                        Kirim
                                    </button>
                                </form>
                            </div>
                        @endauth

                        {{-- Comments List --}}
                        <div id="comments-list" class="space-y-4">
                            @forelse($comments as $comment)
                                <div class="flex gap-3 bg-white/5 rounded-xl p-4">
                                    <a href="{{ route('users.show', $comment->user) }}" class="shrink-0">
                                        @php
                                            $commentAvatar = $comment->user->avatar ?? $comment->user->avatar_url ?? null;
                                        @endphp
                                        <div class="w-9 h-9 rounded-full bg-accent/20 flex items-center justify-center text-sm font-bold text-accent-light hover:text-accent transition-colors overflow-hidden"
                                             @if($commentAvatar) style="background-image: url('{{ $commentAvatar }}'); background-size: cover; background-position: center;" @endif>
                                            @if(!$commentAvatar)
                                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                            @endif
                                        </div>
                                    </a>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between gap-2">
                                            <a href="{{ route('users.show', $comment->user) }}" class="text-sm font-semibold text-white hover:text-accent-light transition-colors">{{ $comment->user->name }}</a>
                                            <span class="text-xs text-gray-500 shrink-0">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="text-sm text-gray-400 mt-1">{{ $comment->comment }}</p>
                                    </div>
                                </div>
                            @empty
                                <p id="no-comments" class="text-gray-500 text-sm text-center py-4">Belum ada komentar. Jadilah yang pertama!</p>
                            @endforelse
                            <div class="pt-4">
                                {{ $comments->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Game Info --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4">Info Game</h3>
                        <div class="space-y-4">
                            @if($game->category)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-400 text-sm">Kategori</span>
                                    <span class="category-pill">{{ $game->category->name }}</span>
                                </div>
                            @endif
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-sm">Rating</span>
                                <span class="text-yellow-400 font-medium flex items-center gap-1">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    <span id="average-rating">{{ $averageRating ? number_format($averageRating, 1) : 'Belum ada rating' }}</span>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400 text-sm">Dimainkan</span>
                                <span class="text-white font-medium">{{ $game->play_count }}x</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    <a href="{{ route('games.play', $game->slug) }}" class="btn-primary w-full text-center text-base !py-4 !px-6">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                        Mainkan Game
                    </a>

                    {{-- Leaderboard --}}
                    <div class="game-card !p-6">
                        <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            Leaderboard
                        </h3>
                        @if($game->scores->count())
                            <ol class="space-y-2">
                                @foreach($game->scores as $index => $score)
                                    <li class="flex items-center justify-between px-3 py-2 rounded-lg {{ $index < 3 ? 'bg-white/5' : '' }} {{ $index === 0 ? 'border border-yellow-500/20' : '' }} {{ $index === 1 ? 'border border-gray-400/10' : '' }} {{ $index === 2 ? 'border border-orange-500/10' : '' }}">
                                        <div class="flex items-center gap-3">
                                            <span class="w-6 text-center text-sm font-bold {{ $index === 0 ? 'text-yellow-500' : ($index === 1 ? 'text-gray-400' : ($index === 2 ? 'text-orange-500' : 'text-gray-600')) }}">
                                                @if($index == 0)🥇
                                                @elseif($index == 1)🥈
                                                @elseif($index == 2)🥉
                                                @else {{ $index + 1 }}
                                                @endif
                                            </span>
                                            <div>
                                                <p class="text-sm font-medium text-white">{{ $score->user->name }}</p>
                                            </div>
                                        </div>
                                        <span class="text-sm font-bold text-accent-light">{{ number_format($score->score) }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <div class="text-center py-6">
                                <svg class="w-10 h-10 mx-auto text-gray-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-gray-500 text-sm">Belum ada skor.</p>
                                <p class="text-gray-600 text-xs mt-1">Jadilah yang pertama!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stars = document.querySelectorAll('.star');
            const gameId = {{ $game->id }};

            stars.forEach(star => {
                star.addEventListener('click', function () {
                    const rating = this.dataset.rating;

                    fetch(`/games/${gameId}/rate`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ rating: parseInt(rating) })
                    })
                    .then(res => res.json())
                    .then(data => {
                        stars.forEach((s, i) => {
                            s.classList.toggle('text-yellow-400', i < rating);
                            s.classList.toggle('text-gray-600', i >= rating);
                        });
                        const avgEl = document.getElementById('average-rating');
                        if (avgEl && data.average_rating) {
                            avgEl.textContent = data.average_rating;
                        }
                    })
                    .catch(() => {
                        alert('Gagal memberi rating. Silakan coba lagi.');
                    });
                });
            });

            const favBtn = document.getElementById('favorite-btn');
            const favText = document.getElementById('favorite-text');
            if (favBtn) {
                favBtn.addEventListener('click', function () {
                    fetch(`/games/${gameId}/favorite`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.is_favorited) {
                            favBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-medium transition-all duration-200 bg-red-500/20 text-red-400 border border-red-500/30';
                            favText.textContent = 'Difavoritkan';
                        } else {
                            favBtn.className = 'inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-medium transition-all duration-200 bg-white/5 text-gray-400 border border-white/10 hover:bg-white/10';
                            favText.textContent = 'Favoritkan';
                        }
                    })
                    .catch(() => {
                        alert('Gagal memproses favorit. Silakan coba lagi.');
                    });
                });
            }

            const commentForm = document.getElementById('comment-form');
            const commentInput = document.getElementById('comment-input');
            const commentsList = document.getElementById('comments-list');
            const noComments = document.getElementById('no-comments');

            if (commentForm) {
                commentForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const comment = commentInput.value.trim();
                    if (!comment) return;

                    fetch(`/games/${gameId}/comment`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ comment })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.comment) {
                            const div = document.createElement('div');
                            div.className = 'flex gap-3 bg-white/5 rounded-xl p-4';
                            const avatar = data.comment.user.avatar || data.comment.user.avatar_url;
                            const avatarStyle = avatar ? `style="background-image: url('${avatar}'); background-size: cover; background-position: center;"` : '';
                            const avatarContent = avatar ? '' : data.comment.user.name[0].toUpperCase();
                            div.innerHTML = `
                                <a href="/users/${data.comment.id}" class="shrink-0">
                                    <div class="w-9 h-9 rounded-full bg-accent/20 flex items-center justify-center text-sm font-bold text-accent-light overflow-hidden" ${avatarStyle}>${avatarContent}</div>
                                </a>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-white">${data.comment.user.name}</span>
                                        <span class="text-xs text-gray-500 shrink-0">${data.comment.created_at}</span>
                                    </div>
                                    <p class="text-sm text-gray-400 mt-1">${data.comment.comment}</p>
                                </div>
                            `;
                            if (noComments) noComments.remove();
                            commentsList.insertBefore(div, commentsList.firstChild);
                            commentInput.value = '';
                        }
                    })
                    .catch(() => {
                        alert('Gagal mengirim komentar. Silakan coba lagi.');
                    });
                });
            }
        });
    </script>
</x-app-layout>