<x-guest-layout>
    <div class="mb-6">
        <h1 class="type-h1 text-ink">Konfirmasi Kata Sandi</h1>
        <p class="text-sm text-muted mt-1">
            Ini adalah area aman aplikasi PlayRent. Harap masukkan konfirmasi kata sandi Anda terlebih dahulu sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1.5 w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password"
                          placeholder="Masukkan kata sandi Anda" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex justify-end">
            <x-primary-button>
                Konfirmasi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
