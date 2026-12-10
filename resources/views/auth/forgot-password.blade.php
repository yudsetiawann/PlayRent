<x-guest-layout>
    <div class="mb-6">
        <h1 class="type-h1 text-ink">Lupa Kata Sandi</h1>
        <p class="text-sm text-muted mt-1.5">
            Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-alert />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email Terdaftar" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">
            Kirim Tautan Reset Kata Sandi
        </x-primary-button>

        <div class="pt-4 border-t border-line text-center text-sm text-muted">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="text-primary font-bold hover:underline">
                Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
