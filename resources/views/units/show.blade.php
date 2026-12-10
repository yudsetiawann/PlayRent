<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Spesifikasi Unit: {{ $unit->code }}</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Detail Unit Konsol"
            title="Spesifikasi Unit: {{ $unit->code }}"
            description="{{ $unit->name }} ({{ $unit->type }})"
        >
            <x-slot name="actions">
                <x-button variant="secondary" size="sm" :href="route('units.index')">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali
                </x-button>

                @can('units.status.update')
                    @if ($unit->status === 'available')
                        <form method="POST" action="{{ route('units.status.update', $unit) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="maintenance">
                            <x-button type="submit" variant="danger" size="sm">Set ke Perawatan</x-button>
                        </form>
                    @elseif ($unit->status === 'maintenance')
                        <form method="POST" action="{{ route('units.status.update', $unit) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="available">
                            <x-button type="submit" variant="success" size="sm">Set Siap Digunakan</x-button>
                        </form>
                    @endif
                @endcan

                @can('units.edit')
                    <x-button variant="primary" size="sm" :href="route('units.edit', $unit)">
                        Edit Konsol
                    </x-button>
                @endcan
            </x-slot>
        </x-page-header>

        <x-card padding="none" class="max-w-5xl overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_minmax(0,1.15fr)]">
                <!-- Foto Konsol -->
                <div class="min-w-0 overflow-hidden bg-surface-2 p-6 flex items-center justify-center border-b md:border-b-0 md:border-r border-line">
                    <div class="w-full max-w-full aspect-[4/3] overflow-hidden flex items-center justify-center rounded-md">
                        @if ($unit->photo_url)
                            <img
                                src="{{ $unit->photo_url }}"
                                alt="{{ $unit->name }} ({{ $unit->type }})"
                                loading="lazy"
                                class="w-full max-w-full h-auto max-h-80 object-contain"
                            >
                        @else
                            <div class="text-muted flex flex-col items-center text-center p-4">
                                <x-icon name="gamepad" class="w-16 h-16 opacity-50" />
                                <span class="text-xs font-medium mt-2">Belum ada foto yang diunggah</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Spesifikasi Teknis -->
                <div class="min-w-0 p-6 md:p-8 flex flex-col justify-between space-y-6">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-sm text-xs font-bold border border-line bg-surface-2 text-ink">
                                {{ $unit->type }}
                            </span>
                            <x-badge :status="$unit->status" size="sm" />
                        </div>

                        <h2 class="type-h2 text-ink break-words">{{ $unit->name }}</h2>
                        <p class="font-mono text-sm text-primary mt-1 font-semibold">KODE: {{ $unit->code }}</p>

                        <dl class="mt-6 space-y-3 text-sm border-t border-line pt-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 py-1 border-b border-line/60">
                                <dt class="text-muted">Nomor Seri (Serial No)</dt>
                                <dd class="font-mono font-medium text-ink">{{ $unit->serial_number ?: 'Tidak dicatat' }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 py-1 border-b border-line/60">
                                <dt class="text-muted">Status Operasional</dt>
                                <dd class="font-semibold text-ink">{{ $unit->status_label }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 py-1 border-b border-line/60">
                                <dt class="text-muted">Tanggal Ditambahkan</dt>
                                <dd class="text-ink">{{ $unit->created_at->translatedFormat('d F Y') }}</dd>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 py-1">
                                <dt class="text-muted">Terakhir Diperbarui</dt>
                                <dd class="text-ink">{{ $unit->updated_at->translatedFormat('d F Y - H:i') }} WIB</dd>
                            </div>
                        </dl>

                        <div class="mt-6 pt-4 border-t border-line">
                            <h3 class="text-xs font-bold text-muted uppercase tracking-wider mb-2">Catatan Kelengkapan &amp; Fasilitas</h3>
                            <p class="text-sm text-ink leading-relaxed bg-surface-2 p-3.5 rounded-md border border-line break-words">
                                {{ $unit->description ?: 'Tidak ada catatan fasilitas tambahan.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </x-card>
    </div>
</x-app-layout>
