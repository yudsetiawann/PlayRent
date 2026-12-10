<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Rincian Paket: {{ $package->name }}</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Detail Paket Tarif"
            title="Rincian Paket: {{ $package->name }}"
            description="Skema durasi, tarif pokok sewa, dan perhitungan denda keterlambatan."
        >
            <x-slot name="actions">
                <x-button variant="secondary" size="sm" :href="route('packages.index')">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali
                </x-button>
                @can('packages.edit')
                    <x-button variant="primary" size="sm" :href="route('packages.edit', $package)">Edit Paket Tarif</x-button>
                @endcan
            </x-slot>
        </x-page-header>

    <div class="max-w-3xl space-y-6">
        <div class="pr-panel p-6 md:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[#EFE2D0]">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-extrabold border {{ $package->console_type_badge_class }}">
                            {{ $package->console_type_label }}
                        </span>
                        @if($package->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Paket Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F7EDE0] text-espresso-700 border border-[#E8D9C5]">
                                Non-aktif
                            </span>
                        @endif
                    </div>
                    <h3 class="text-2xl font-bold text-espresso-900 leading-snug">{{ $package->name }}</h3>
                </div>

                <div class="sm:text-right">
                    <span class="text-xs text-espresso-500 uppercase font-semibold tracking-wider">Tarif Paket</span>
                    <p class="text-3xl font-extrabold text-coral-600">{{ $package->formatted_price }}</p>
                    <span class="text-xs text-espresso-500 font-medium">untuk durasi {{ $package->duration_hours }} Jam</span>
                </div>
            </div>

            <!-- Rincian Parameter Kalkulasi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6">
                <div class="p-4 rounded-xl bg-[#FFF8EE] border border-[#EFE2D0]">
                    <span class="text-xs text-espresso-500 font-medium">Durasi Sewa Pokok</span>
                    <p class="text-xl font-bold text-espresso-900 mt-1">{{ $package->duration_hours }} Jam</p>
                    <span class="text-[11px] text-espresso-500">Jadwal sewa standar</span>
                </div>

                <div class="p-4 rounded-xl bg-[#FFF8EE] border border-[#EFE2D0]">
                    <span class="text-xs text-espresso-500 font-medium">Rata-rata Tarif / Jam</span>
                    <p class="text-xl font-bold text-espresso-900 mt-1">Rp {{ number_format($package->hourly_rate, 0, ',', '.') }}</p>
                    <span class="text-[11px] text-espresso-500">Dasar jam tambahan</span>
                </div>

                <div class="p-4 rounded-xl bg-rose-50 border border-rose-100">
                    <span class="text-xs text-rose-700 font-medium">Denda Keterlambatan</span>
                    <p class="text-xl font-bold text-rose-700 mt-1">{{ $package->formatted_penalty }}</p>
                    <span class="text-[11px] text-rose-500">per jam (lewat toleransi 10 mnt)</span>
                </div>
            </div>

            <!-- Deskripsi Fasilitas -->
            <div class="mt-6 pt-6 border-t border-[#EFE2D0]">
                <h4 class="text-xs font-bold text-espresso-500 uppercase tracking-wider mb-2">Fasilitas & Keterangan</h4>
                <p class="text-sm text-espresso-800 leading-relaxed bg-[#FFF8EE] p-4 rounded-xl border border-[#EFE2D0]">
                    {{ $package->description ?: 'Tidak ada keterangan tambahan untuk paket tarif ini.' }}
                </p>
            </div>

            <!-- Metadata Tanggal -->
            <div class="mt-6 pt-4 border-t border-[#EFE2D0] flex items-center justify-between text-xs text-espresso-500">
                <span>Dibuat: {{ $package->created_at->translatedFormat('d F Y') }}</span>
                <span>Terakhir Diperbarui: {{ $package->updated_at->translatedFormat('d F Y - H:i') }} WIB</span>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
