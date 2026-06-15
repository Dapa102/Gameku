<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GameKu') }} - Game Portal</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-surface">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-white/5 bg-surface/50 backdrop-blur-xl">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>

            <footer class="border-t border-white/5 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-bold gradient-text">GameKu</span>
                            <span class="text-sm text-gray-500">— Portal Game Seru</span>
                        </div>
                        <p class="text-sm text-gray-500">
                            &copy; {{ date('Y') }} GameKu. All rights reserved.
                        </p>
                    </div>
                </div>
            </footer>
        </div>

        {{-- Toast Notifikasi --}}
        <div x-data="toast()"
             x-init="init()"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-8"
             class="fixed top-4 right-4 z-[999] max-w-sm w-full pointer-events-none"
             style="display: none;">
            <div class="pointer-events-auto bg-surface border border-white/10 rounded-xl shadow-2xl overflow-hidden">
                <div class="flex items-center gap-3 px-4 py-3">
                    <div class="shrink-0 w-9 h-9 rounded-lg bg-accent/15 flex items-center justify-center text-lg">🏆</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate" x-text="message"></p>
                        <p class="text-xs text-gray-500 mt-0.5">Pencapaian baru terbuka!</p>
                    </div>
                    <button @click="show = false" class="shrink-0 text-gray-600 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <script>
            function toast() {
                return {
                    show: false,
                    message: '',
                    timer: null,

                    init() {
                        @auth
                            @if(session('toast_name'))
                                this.showToast(@json(session('toast_name')));
                            @endif
                        @endauth

                        window.showAchievementToast = (name) => {
                            this.showToast(name);
                        };
                    },

                    showToast(name) {
                        this.message = name;
                        this.show = true;
                        if (this.timer) clearTimeout(this.timer);
                        this.timer = setTimeout(() => { this.show = false; }, 5000);
                    }
                };
            }

            document.addEventListener('DOMContentLoaded', function () {
                const origFetch = window.fetch;
                window.fetch = function (...args) {
                    return origFetch.apply(this, args).then(response => {
                        const ct = response.headers.get('content-type') || '';
                        if (ct.includes('application/json')) {
                            const cloned = response.clone();
                            cloned.json().then(data => {
                                if (data.achievement && window.showAchievementToast) {
                                    window.showAchievementToast(data.achievement);
                                }
                            }).catch(() => {});
                        }
                        return response;
                    });
                };
            });
        </script>
    </body>
</html>