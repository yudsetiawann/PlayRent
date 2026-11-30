<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('customers.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Edit Data Pelanggan
                </h2>
                <p class="text-sm text-espresso-500 mt-0.5">
                    Perbarui profil pelanggan: <span class="font-semibold text-espresso-800">{{ $customer->name }}</span> (<code>{{ $customer->code }}</code>)
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="pr-panel p-6 md:p-8">
            <!-- Informasi Akun Terhubung -->
            @if($customer->user)
                <div class="mb-6 p-4 rounded-lg bg-indigo-50 border border-indigo-100 flex items-start gap-3">
                    <svg class="w-5 h-5 text-coral-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <div class="text-xs text-indigo-900 leading-relaxed">
                        <strong>Akun Website Terhubung:</strong> Pelanggan ini memiliki akun login mandiri dengan email <strong>{{ $customer->user->email }}</strong>. Mengubah nama atau nomor telepon di sini akan otomatis menyelaraskan data pada akun login tersebut.
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Kode Pelanggan (Readonly) -->
                <div>
                    <x-input-label for="code_display" value="Kode Pelanggan (Sistem)" />
                    <x-text-input id="code_display" type="text" class="mt-1 block w-full bg-[#FFF8EE] text-espresso-500 font-mono cursor-not-allowed" :value="$customer->code" readonly />
                    <p class="text-xs text-espresso-500 mt-1">Kode pelanggan di-generate otomatis dan tidak dapat diubah.</p>
                </div>

                <!-- Nama Lengkap & Nomor Telepon/WhatsApp -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="name" value="Nama Lengkap Pelanggan *" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $customer->name)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="phone" value="Nomor WhatsApp / HP *" />
                        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $customer->phone)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        <p class="text-xs text-espresso-500 mt-1">Nomor telepon pelanggan untuk konfirmasi dan struk.</p>
                    </div>
                </div>

                <!-- Jenis Identitas & Nomor Identitas -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="identity_type" value="Jenis Kartu Identitas *" />
                        <select id="identity_type" name="identity_type" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                            <option value="ktp" {{ old('identity_type', $customer->identity_type) === 'ktp' ? 'selected' : '' }}>KTP (Kartu Tanda Penduduk)</option>
                            <option value="sim" {{ old('identity_type', $customer->identity_type) === 'sim' ? 'selected' : '' }}>SIM (Surat Izin Mengemudi)</option>
                            <option value="kartu_pelajar" {{ old('identity_type', $customer->identity_type) === 'kartu_pelajar' ? 'selected' : '' }}>Kartu Pelajar / Mahasiswa</option>
                            <option value="lainnya" {{ old('identity_type', $customer->identity_type) === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('identity_type')" />
                    </div>

                    <div>
                        <x-input-label for="identity_number" value="Nomor Identitas (NIK/No. SIM/NISN)" />
                        <x-text-input id="identity_number" name="identity_number" type="text" class="mt-1 block w-full" :value="old('identity_number', $customer->identity_number)" />
                        <x-input-error class="mt-2" :messages="$errors->get('identity_number')" />
                    </div>
                </div>

                <!-- Alamat Tinggal -->
                <div>
                    <x-input-label for="address" value="Alamat Lengkap" />
                    <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500">{{ old('address', $customer->address) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <x-input-label for="notes" value="Catatan Tambahan (Opsional)" />
                    <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500">{{ old('notes', $customer->notes) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#EFE2D0]">
                    <a href="{{ route('customers.index') }}" class="px-4 py-2.5 bg-[#FFF6EA] hover:bg-[#F7E8D4] text-espresso-800 border border-[#DFC9AE] text-sm font-medium rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-coral-500 hover:bg-coral-600 text-white text-sm font-semibold rounded-lg shadow-xs transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
