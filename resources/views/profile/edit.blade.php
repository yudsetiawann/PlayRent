<x-app-layout>
    <x-slot name="header">
        <x-page-header
            eyebrow="Akun Saya"
            title="Pengaturan Profil &amp; Keamanan"
            description="Kelola informasi akun, kontak, dan kata sandi masuk PlayRent."
            class="mb-0"
        />
    </x-slot>

    <div class="space-y-6">
        <x-card padding="lg">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </x-card>

        <x-card padding="lg">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </x-card>
    </div>
</x-app-layout>
