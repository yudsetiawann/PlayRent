<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('packages.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Edit Paket Tarif: {{ $package->name }}
                </h2>
                <p class="text-sm text-espresso-500 mt-0.5">
                    Perbarui nama, jenis konsol, durasi jam, tarif pokok, atau denda per jam.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="pr-panel p-6 md:p-8">
            <form method="POST" action="{{ route('packages.update', $package) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Paket -->
                <div>
                    <x-input-label for="name" value="Nama Paket Tarif *" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $package->name)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <!-- Jenis Konsol & Durasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="console_type" value="Berlaku Untuk Konsol *" />
                        <select id="console_type" name="console_type" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                            <option value="PS5" {{ old('console_type', $package->console_type) === 'PS5' ? 'selected' : '' }}>Khusus PlayStation 5</option>
                            <option value="PS4" {{ old('console_type', $package->console_type) === 'PS4' ? 'selected' : '' }}>Khusus PlayStation 4</option>
                            <option value="PS3" {{ old('console_type', $package->console_type) === 'PS3' ? 'selected' : '' }}>Khusus PlayStation 3</option>
                            <option value="all" {{ old('console_type', $package->console_type) === 'all' ? 'selected' : '' }}>Semua Konsol (Fleksibel)</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('console_type')" />
                    </div>

                    <div>
                        <x-input-label for="duration_hours" value="Durasi Sewa (Jam) *" />
                        <x-text-input id="duration_hours" name="duration_hours" type="number" min="1" max="72" class="mt-1 block w-full" :value="old('duration_hours', $package->duration_hours)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('duration_hours')" />
                    </div>
                </div>

                <!-- Tarif Pokok & Denda Keterlambatan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="price" value="Tarif Pokok Paket (Rp) *" />
                        <div class="relative mt-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-espresso-500 font-semibold text-sm">
                                Rp
                            </div>
                            <x-text-input id="price" name="price" type="number" step="1000" min="0" class="block w-full pl-10" :value="old('price', (int)$package->price)" required />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('price')" />
                    </div>

                    <div>
                        <x-input-label for="hourly_overdue_penalty" value="Denda Keterlambatan / Jam (Rp) *" />
                        <div class="relative mt-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-espresso-500 font-semibold text-sm">
                                Rp
                            </div>
                            <x-text-input id="hourly_overdue_penalty" name="hourly_overdue_penalty" type="number" step="1000" min="0" class="block w-full pl-10" :value="old('hourly_overdue_penalty', (int)$package->hourly_overdue_penalty)" required />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('hourly_overdue_penalty')" />
                    </div>
                </div>

                <!-- Deskripsi & Keterangan -->
                <div>
                    <x-input-label for="description" value="Keterangan / Fasilitas Paket" />
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-lg border-[#DFC9AE] shadow-xs focus:border-coral-500 focus:ring-coral-500 text-sm">{{ old('description', $package->description) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <!-- Status Aktif -->
                <div class="pt-2 border-t border-[#EFE2D0]">
                    <x-input-label value="Status Paket *" />
                    <div class="mt-2 flex items-center space-x-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" name="is_active" value="1" {{ old('is_active', (string)(int)$package->is_active) == '1' ? 'checked' : '' }} class="text-coral-600 focus:ring-indigo-500">
                            <span class="ms-2 text-sm text-espresso-800 font-medium">Aktif (Dapat Dipilih untuk Rental)</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="radio" name="is_active" value="0" {{ old('is_active', (string)(int)$package->is_active) == '0' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                            <span class="ms-2 text-sm text-espresso-800 font-medium">Non-aktif (Disembunyikan)</span>
                        </label>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('is_active')" />
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-[#EFE2D0]">
                    <a href="{{ route('packages.index') }}" class="px-4 py-2.5 text-sm font-medium text-espresso-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition">
                        Perbarui Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
