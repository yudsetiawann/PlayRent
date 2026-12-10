<x-guest-layout>
    <div class="mb-6">
        <h1 class="type-h1 text-ink">Atur Ulang Kata Sandi</h1>
        <p class="text-sm text-muted mt-1">Masukkan kata sandi baru Anda untuk akun PlayRent.</p>
    </div>

    <x-alert />

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi Baru" />
            <x-text-input id="password" class="block mt-1.5 w-full" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Ulangi Kata Sandi Baru" />
            <x-text-input id="password_confirmation" class="block mt-1.5 w-full"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password"
                          placeholder="Ketik ulang kata sandi baru" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full">
            Simpan Kata Sandi Baru
        </x-primary-button>
    </form>
</x-guest-layout>
