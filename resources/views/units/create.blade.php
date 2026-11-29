<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('units.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Tambah Unit Konsol Baru
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    Masukkan spesifikasi stasiun konsol PlayStation baru ke dalam sistem rental.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 md:p-8">
            <form method="POST" action="{{ route('units.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Kode Unit & Tipe Konsol -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="code" value="Kode Unit Konsol *" />
                        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full uppercase font-mono" :value="old('code')" required autofocus placeholder="Contoh: PS5-04" />
                        <x-input-error class="mt-2" :messages="$errors->get('code')" />
                        <p class="text-xs text-slate-400 mt-1">Gunakan kode unik pembeda stasiun.</p>
                    </div>

                    <div>
                        <x-input-label for="type" value="Tipe Konsol PlayStation *" />
                        <select id="type" name="type" class="mt-1 block w-full py-2.5 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="">-- Pilih Tipe Konsol --</option>
                            <option value="PS5" {{ old('type') === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                            <option value="PS4" {{ old('type') === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                            <option value="PS3" {{ old('type') === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('type')" />
                    </div>
                </div>

                <!-- Nama Stasiun Konsol -->
                <div>
                    <x-input-label for="name" value="Nama Stasiun Konsol *" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required placeholder="Contoh: PlayStation 5 Disc Station 4" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <!-- Nomor Seri & Status Awal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="serial_number" value="Nomor Seri Perangkat (Opsional)" />
                        <x-text-input id="serial_number" name="serial_number" type="text" class="mt-1 block w-full font-mono text-sm" :value="old('serial_number')" placeholder="Contoh: CFI-1218A-xxxx" />
                        <x-input-error class="mt-2" :messages="$errors->get('serial_number')" />
                    </div>

                    <div>
                        <x-input-label for="status" value="Status Awal *" />
                        <select id="status" name="status" class="mt-1 block w-full py-2.5 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>Tersedia (Siap Digunakan)</option>
                            <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Dalam Perawatan</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>
                </div>

                <!-- Upload Foto Konsol -->
                <div>
                    <x-input-label for="photo" value="Foto Stasiun Konsol (Opsional)" />
                    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/jpg,image/webp" class="mt-1 block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                    <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, atau WEBP. Ukuran maksimal: 2MB.</p>
                </div>

                <!-- Deskripsi & Kelengkapan -->
                <div>
                    <x-input-label for="description" value="Deskripsi & Kelengkapan Perangkat" />
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-xs focus:border-indigo-500 focus:ring-indigo-500 text-sm" placeholder="Contoh: TV 55 inch 4K HDR, 2 Controller DualSense original, headset gaming.">{{ old('description') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('units.index') }}" class="px-4 py-2.5 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition">
                        Simpan Konsol
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
