<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Lupa Kata Sandi</h2>
        <p class="text-sm text-slate-600 mt-2">
            Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-alert />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat Email Terdaftar" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-primary-button class="w-full justify-center py-2.5">
                Kirim Tautan Reset Kata Sandi
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-600">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">
                Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
