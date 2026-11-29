<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun PlayRent</h2>
        <p class="text-sm text-slate-500 mt-1">Sistem Informasi Rental PlayStation</p>
    </div>

    <!-- Notifikasi Alert Session -->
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
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-xs focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-slate-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-indigo-600 hover:text-indigo-800 font-medium" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <div>
            <x-primary-button class="w-full justify-center py-2.5">
                Masuk
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-600">
            Belum memiliki akun pelanggan?
            <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">
                Daftar sekarang
            </a>
        </div>
    </form>

    <!-- Info Akun Demo untuk Penilaian / Pengujian UAS -->
    <div class="mt-6 p-3 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-600 space-y-1">
        <p class="font-bold text-slate-700 flex items-center gap-1">
            <svg class="w-3.5 h-3.5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            Akun Demo Siap Pakai (Password: <code class="font-mono bg-slate-200 px-1 rounded">password</code>):
        </p>
        <div class="grid grid-cols-3 gap-1 pt-1 font-mono text-[11px]">
            <span class="bg-purple-50 text-purple-800 px-1 py-0.5 rounded border border-purple-100">admin@playrent.test</span>
            <span class="bg-blue-50 text-blue-800 px-1 py-0.5 rounded border border-blue-100">kasir@playrent.test</span>
            <span class="bg-emerald-50 text-emerald-800 px-1 py-0.5 rounded border border-emerald-100">pelanggan@playrent.test</span>
        </div>
    </div>
</x-guest-layout>
