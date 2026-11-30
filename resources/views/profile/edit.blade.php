<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-display font-extrabold text-2xl text-espresso-900 leading-tight">
                Pengaturan Profil &amp; Keamanan
            </h2>
            <p class="text-sm text-espresso-700 mt-1">
                Kelola informasi akun, kontak, dan kata sandi masuk PlayRent.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="pr-panel p-6 sm:p-8 pr-enter">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="pr-panel p-6 sm:p-8 pr-enter pr-enter-1">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>
</x-app-layout>
