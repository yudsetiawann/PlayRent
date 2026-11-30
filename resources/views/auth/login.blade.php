<x-guest-layout>
    <div class="mb-6">
        <h2 class="font-display text-2xl font-extrabold text-espresso-900 tracking-tight">Masuk ke PlayRent</h2>
        <p class="text-sm text-espresso-500 mt-1">Lanjutkan sesi bermain atau kelola rental dengan nyaman.</p>
    </div>

    <x-alert />
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-[#DFC9AE] text-coral-500 shadow-xs focus:ring-coral-500" name="remember">
                <span class="ms-2 text-espresso-700">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-coral-600 hover:text-coral-700 font-semibold" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <div>
            <x-primary-button class="w-full justify-center py-3">
                Masuk
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-[#EFE2D0] text-center text-sm text-espresso-700">
            Belum memiliki akun pelanggan?
            <a href="{{ route('register') }}" class="text-coral-600 font-bold hover:underline">
                Daftar sekarang
            </a>
        </div>
    </form>
</x-guest-layout>
