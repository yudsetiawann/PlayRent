<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                Pengaturan Profil & Keamanan
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Kelola informasi akun, kontak, dan kata sandi masuk PlayRent.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="p-6 bg-white border border-slate-200 shadow-xs rounded-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 bg-white border border-slate-200 shadow-xs rounded-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>
</x-app-layout>
