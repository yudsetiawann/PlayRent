<x-guest-layout>
    <div class="mb-6">
        <h2 class="font-display text-2xl font-extrabold text-espresso-900 tracking-tight">Lupa Kata Sandi</h2>
        <p class="text-sm text-espresso-700 mt-1.5">
            Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-alert />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email Terdaftar" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-primary-button class="w-full justify-center py-3">
                Kirim Tautan Reset Kata Sandi
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-[#EFE2D0] text-center text-sm text-espresso-700">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="text-coral-600 font-bold hover:underline">
                Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
