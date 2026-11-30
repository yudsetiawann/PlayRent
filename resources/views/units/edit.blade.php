<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('units.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Edit Unit Konsol: {{ $unit->code }}
                </h2>
                <p class="text-sm text-espresso-500 mt-0.5">
                    Perbarui spesifikasi, tipe, nomor seri, status, atau foto unit stasiun.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="pr-panel p-6 md:p-8">
            <form method="POST" action="{{ route('units.update', $unit) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Kode Unit & Tipe Konsol -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="code" value="Kode Unit Konsol *" />
                        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full uppercase font-mono" :value="old('code', $unit->code)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('code')" />
                    </div>

                    <div>
                        <x-input-label for="type" value="Tipe Konsol PlayStation *" />
                        <select id="type" name="type" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                            <option value="PS5" {{ old('type', $unit->type) === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                            <option value="PS4" {{ old('type', $unit->type) === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                            <option value="PS3" {{ old('type', $unit->type) === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('type')" />
                    </div>
                </div>

                <!-- Nama Stasiun Konsol -->
                <div>
                    <x-input-label for="name" value="Nama Stasiun Konsol *" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $unit->name)" required />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <!-- Nomor Seri & Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="serial_number" value="Nomor Seri Perangkat (Opsional)" />
                        <x-text-input id="serial_number" name="serial_number" type="text" class="mt-1 block w-full font-mono text-sm" :value="old('serial_number', $unit->serial_number)" />
                        <x-input-error class="mt-2" :messages="$errors->get('serial_number')" />
                    </div>

                    <div>
                        <x-input-label for="status" value="Status Unit *" />
                        <select id="status" name="status" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                            <option value="available" {{ old('status', $unit->status) === 'available' ? 'selected' : '' }}>Tersedia (Siap Digunakan)</option>
                            <option value="in_use" {{ old('status', $unit->status) === 'in_use' ? 'selected' : '' }}>Sedang Digunakan</option>
                            <option value="booked" {{ old('status', $unit->status) === 'booked' ? 'selected' : '' }}>Dipesan (Booked)</option>
                            <option value="maintenance" {{ old('status', $unit->status) === 'maintenance' ? 'selected' : '' }}>Dalam Perawatan</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>
                </div>

                <!-- Foto Konsol Saat Ini & Penggantian -->
                <div class="pt-2 border-t border-[#EFE2D0]">
                    <x-input-label value="Foto Unit Konsol" />

                    @if($unit->photo_url)
                        <div class="mt-3 flex items-start space-x-4 p-3 bg-[#FFF8EE] border border-[#E8D9C5] rounded-lg">
                            <img src="{{ $unit->photo_url }}" alt="{{ $unit->name }} ({{ $unit->type }})" loading="lazy" width="80" height="80" class="w-20 h-20 object-contain bg-white rounded-lg border border-[#EFE2D0] p-1 shrink-0">
                            <div class="text-xs text-espresso-700 space-y-2">
                                <p class="font-medium">Foto saat ini tersimpan.</p>
                                <label class="inline-flex items-center text-rose-600 cursor-pointer">
                                    <input type="checkbox" name="remove_photo" value="1" class="rounded border-[#DFC9AE] text-rose-600 focus:ring-rose-500">
                                    <span class="ms-2">Centang untuk menghapus foto ini</span>
                                </label>
                            </div>
                        </div>
                    @endif

                    <div class="mt-3">
                        <label for="photo" class="text-xs text-espresso-500 block mb-1">Pilih foto baru untuk mengganti:</label>
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/jpg,image/webp" class="block w-full text-sm text-espresso-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-coral-700 hover:file:bg-indigo-100 cursor-pointer">
                        <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                    </div>
                </div>

                <!-- Deskripsi & Kelengkapan -->
                <div>
                    <x-input-label for="description" value="Deskripsi & Kelengkapan Perangkat" />
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-[#DFC9AE] shadow-xs focus:border-coral-500 focus:ring-coral-500 text-sm">{{ old('description', $unit->description) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-[#EFE2D0]">
                    <a href="{{ route('units.index') }}" class="px-4 py-2.5 text-sm font-medium text-espresso-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition">
                        Perbarui Konsol
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
