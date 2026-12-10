<x-guest-layout>
    <div class="mb-6">
        <h1 class="type-h1 text-ink">Daftar Akun Pelanggan</h1>
        <p class="text-sm text-muted mt-1">Buat akun untuk booking rental PlayStation secara online.</p>
    </div>

    <x-alert />

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" class="block mt-1.5 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama lengkap Anda" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="phone" value="Nomor WhatsApp / HP" />
            <x-text-input id="phone" class="block mt-1.5 w-full" type="text" name="phone" :value="old('phone')" required placeholder="Contoh: 081234567890" />
            <x-input-error :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi (Minimal 8 karakter)" />
            <x-text-input id="password" class="block mt-1.5 w-full"
                          type="password"
                          name="password"
                          required autocomplete="new-password"
                          placeholder="Buat kata sandi aman" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Ulangi Kata Sandi" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password"
                          placeholder="Ketik ulang kata sandi" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full">
            Daftar Akun Sekarang
        </x-primary-button>

        <div class="pt-4 border-t border-line text-center text-sm text-muted">
            Sudah memiliki akun?
            <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>
