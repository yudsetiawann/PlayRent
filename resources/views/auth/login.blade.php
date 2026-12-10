<x-guest-layout>
    <div class="mb-6">
        <h1 class="type-h1 text-ink">Masuk ke PlayRent</h1>
        <p class="text-sm text-muted mt-1">Lanjutkan sesi bermain atau kelola rental dengan nyaman.</p>
    </div>

    <x-alert />
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ submitting: false }" @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1.5 w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password"
                          placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded-sm bg-surface-2 border-line text-primary focus:ring-accent" name="remember">
                <span class="ms-2 text-muted">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-primary hover:underline font-semibold" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <x-primary-button class="w-full" x-bind:disabled="submitting">
            <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
        </x-primary-button>

        <div class="pt-4 border-t border-line text-center text-sm text-muted">
            Belum memiliki akun pelanggan?
            <a href="{{ route('register') }}" class="text-primary font-bold hover:underline">
                Daftar sekarang
            </a>
        </div>
    </form>
</x-guest-layout>
