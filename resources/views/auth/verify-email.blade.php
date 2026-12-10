<x-guest-layout>
    <div class="mb-6">
        <h1 class="type-h1 text-ink">Verifikasi Email</h1>
        <p class="text-sm text-muted mt-1.5 leading-relaxed">
            Terima kasih telah mendaftar di PlayRent! Sebelum memulai, silakan lakukan verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan ke email Anda.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-semibold text-sm text-status-available-fg bg-status-available-bg border border-status-available-border rounded-md p-3">
            Tautan verifikasi baru telah berhasil dikirimkan ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Kirim Ulang Email Verifikasi
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-sm text-muted hover:text-ink rounded-md">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
