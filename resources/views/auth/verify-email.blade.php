<x-guest-layout>
    <div class="mb-4 text-sm text-espresso-700 leading-relaxed">
        Terima kasih telah mendaftar di PlayRent! Sebelum memulai, silakan lakukan verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan ke email Anda.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-semibold text-sm text-sage-700 bg-sage-50 border border-sage-100 rounded-xl p-3">
            Tautan verifikasi baru telah berhasil dikirimkan ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    Kirim Ulang Email Verifikasi
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-espresso-700 hover:text-coral-600 rounded-md focus:outline-none">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
