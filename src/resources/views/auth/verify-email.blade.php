<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-white mb-2">Verifikasi Email</h2>
        <p class="text-sm text-gray-400">
            {{ __('Terima kasih sudah mendaftar! Sebelum memulai, verifikasi email kamu dengan mengklik tautan yang sudah kami kirim.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-400 bg-green-500/10 border border-green-500/20 rounded-xl px-4 py-3">
            {{ __('Tautan verifikasi baru telah dikirim ke email kamu.') }}
        </div>
    @endif

    <div class="flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Kirim Ulang Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-accent-light hover:text-accent underline transition-colors">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>