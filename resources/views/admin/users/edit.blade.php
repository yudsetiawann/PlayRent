<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.users.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Edit Pengguna: {{ $user->name }}
                </h2>
                <p class="text-sm text-espresso-500 mt-0.5">
                    Perbarui profil, peran, status, atau atur ulang kata sandi pengguna.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="pr-panel p-6 md:p-8">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap -->
                <div>
                    <x-input-label for="name" value="Nama Lengkap *" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <!-- Email & Phone -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="email" value="Alamat Email *" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div>
                        <x-input-label for="phone" value="Nomor WhatsApp / HP" />
                        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>
                </div>

                <!-- Role Selection -->
                <div>
                    <x-input-label for="role" value="Peran / Hak Akses Akun *" />
                    <select id="role" name="role" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', $user->roles->first()?->name) === $role->name ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }}
                                @if($role->name === 'admin') (Akses Penuh Sistem)
                                @elseif($role->name === 'kasir') (Operasional Kasir & Rental)
                                @elseif($role->name === 'pelanggan') (Portal Mandiri & Booking)
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('role')" />
                    @if($user->id === Auth::id())
                        <p class="text-xs text-amber-600 mt-1 font-medium">
                            * Anda sedang mengedit akun Anda sendiri. Peran Administrator tidak dapat dicabut dari akun sendiri.
                        </p>
                    @endif
                </div>

                <!-- Password & Confirmation (Optional) -->
                <div class="pt-4 border-t border-[#EFE2D0]">
                    <h3 class="text-sm font-semibold text-espresso-900 mb-1">Ganti Kata Sandi (Opsional)</h3>
                    <p class="text-xs text-espresso-500 mb-4">Kosongkan bagian ini jika tidak ingin mengubah kata sandi pengguna.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="password" value="Kata Sandi Baru" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" />
                            <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Ulangi Kata Sandi Baru" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" placeholder="Ulangi kata sandi baru" />
                            <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
                        </div>
                    </div>
                </div>

                <!-- Status Aktif -->
                <div class="pt-2 border-t border-[#EFE2D0]">
                    <x-input-label value="Status Akun *" />
                    <div class="mt-2 flex items-center space-x-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" name="is_active" value="1" {{ old('is_active', (string)(int)$user->is_active) == '1' ? 'checked' : '' }} class="text-coral-600 focus:ring-indigo-500">
                            <span class="ms-2 text-sm text-espresso-800 font-medium">Aktif (Dapat Login)</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" name="is_active" value="0" {{ old('is_active', (string)(int)$user->is_active) == '0' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                            <span class="ms-2 text-sm text-espresso-800 font-medium">Non-aktif (Akses Diblokir)</span>
                        </label>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('is_active')" />
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-[#EFE2D0]">
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 text-sm font-medium text-espresso-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition">
                        Perbarui Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
