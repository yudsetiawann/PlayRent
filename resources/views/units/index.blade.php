<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Master Unit &amp; Konsol PlayStation</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Data Master"
            title="Master Unit &amp; Konsol PlayStation"
            description="Kelola data stasiun konsol PS3, PS4, dan PS5 beserta status ketersediaannya secara real-time."
        >
            <x-slot name="actions">
                @can('units.create')
                    <x-button variant="primary" size="sm" :href="route('units.create')">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Konsol Baru
                    </x-button>
                @endcan
            </x-slot>
        </x-page-header>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <x-stat-card label="Total Konsol" :value="$stats['total'] . ' Unit'" icon="gamepad" tone="neutral" />
            <x-stat-card label="Tersedia" :value="$stats['available']" icon="check-circle" tone="success" />
            <x-stat-card label="Sedang Digunakan" :value="$stats['in_use']" icon="play" tone="warning" />
            <x-stat-card label="Dipesan (Booked)" :value="$stats['booked']" icon="calendar" tone="accent" />
            <x-stat-card label="Perawatan" :value="$stats['maintenance']" icon="wrench" tone="danger" />
        </div>

        <x-card padding="sm">
            <form method="GET" action="{{ route('units.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <x-input type="text" name="search" :value="request('search')" placeholder="Cari kode unit, nama stasiun, no. seri..." class="pl-10" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </div>
                </div>
                <div class="w-full md:w-44">
                    <x-select name="type">
                        <option value="">Semua Tipe Konsol</option>
                        <option value="PS5" {{ request('type') === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                        <option value="PS4" {{ request('type') === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                        <option value="PS3" {{ request('type') === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                    </x-select>
                </div>
                <div class="w-full md:w-44">
                    <x-select name="status">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="in_use" {{ request('status') === 'in_use' ? 'selected' : '' }}>Sedang Digunakan</option>
                        <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dipesan</option>
                        <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Dalam Perawatan</option>
                    </x-select>
                </div>
                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="accent" size="md">Filter</x-button>
                    @if (request()->hasAny(['search', 'type', 'status']))
                        <x-button variant="secondary" size="md" :href="route('units.index')">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($units as $unit)
                <x-card padding="none" class="overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] h-48 w-full bg-surface-2 relative flex items-center justify-center p-3 border-b border-line">
                            @if ($unit->photo_url)
                                <img src="{{ $unit->photo_url }}" alt="{{ $unit->name }} ({{ $unit->type }})" loading="lazy" width="400" height="300" class="w-full h-full object-contain">
                            @else
                                <div class="text-muted flex flex-col items-center">
                                    <x-icon name="gamepad" class="w-14 h-14 opacity-50" />
                                    <span class="text-xs font-medium mt-1">{{ $unit->type }} Gaming Station</span>
                                </div>
                            @endif

                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-bold bg-surface border border-line text-ink">
                                {{ $unit->type }}
                            </span>
                            <div class="absolute top-3 right-3">
                                <x-badge :status="$unit->status" size="sm" />
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center justify-between text-xs text-muted font-mono mb-1">
                                <span>KODE: {{ $unit->code }}</span>
                                <span>SN: {{ $unit->serial_number ?? '-' }}</span>
                            </div>
                            <h3 class="type-h3 text-ink">
                                <a href="{{ route('units.show', $unit) }}" class="hover:text-primary transition-colors">{{ $unit->name }}</a>
                            </h3>
                            <p class="text-xs text-muted mt-2 line-clamp-2 leading-relaxed">
                                {{ $unit->description ?: 'Tidak ada catatan tambahan untuk stasiun ini.' }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-line bg-surface-2 flex items-center justify-between gap-2">
                        @can('units.status.update')
                            @if ($unit->status === 'available')
                                <form method="POST" action="{{ route('units.status.update', $unit) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="maintenance">
                                    <x-button type="submit" variant="danger" size="sm">Set Perawatan</x-button>
                                </form>
                            @elseif ($unit->status === 'maintenance')
                                <form method="POST" action="{{ route('units.status.update', $unit) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="available">
                                    <x-button type="submit" variant="success" size="sm">Set Tersedia</x-button>
                                </form>
                            @else
                                <span class="text-xs text-muted italic">Rental Aktif</span>
                            @endif
                        @endcan

                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('units.show', $unit) }}" class="px-2.5 py-1.5 rounded-sm text-xs font-semibold text-ink hover:bg-surface border border-transparent hover:border-line">Detail</a>
                            @can('units.edit')
                                <a href="{{ route('units.edit', $unit) }}" class="px-2.5 py-1.5 rounded-sm text-xs font-semibold text-accent hover:bg-surface border border-transparent hover:border-line">Edit</a>
                            @endcan
                            @can('units.delete')
                                @if (!in_array($unit->status, ['in_use', 'booked']))
                                    <form method="POST" action="{{ route('units.destroy', $unit) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit {{ $unit->code }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-sm text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>
                </x-card>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="Tidak ada unit konsol yang cocok" description="Coba sesuaikan kata kunci pencarian atau ubah filter tipe dan status konsol Anda." />
                </div>
            @endforelse
        </div>

        <x-pagination :paginator="$units" />
    </div>
</x-app-layout>
