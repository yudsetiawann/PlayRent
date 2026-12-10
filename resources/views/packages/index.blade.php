<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Master Paket &amp; Tarif Rental</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Data Master"
            title="Master Paket &amp; Tarif Rental"
            description="Kelola paket durasi sewa, tarif pokok per jam/paket, dan ketentuan denda keterlambatan."
        >
            <x-slot name="actions">
                @can('packages.create')
                    <x-button variant="primary" size="sm" :href="route('packages.create')">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Paket Baru
                    </x-button>
                @endcan
            </x-slot>
        </x-page-header>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <x-stat-card label="Total Paket" :value="$stats['total']" icon="tag" tone="neutral" />
            <x-stat-card label="Paket Aktif" :value="$stats['active']" icon="check-circle" tone="success" />
            <x-stat-card label="Paket PS5" :value="$stats['ps5']" icon="gamepad" tone="primary" />
            <x-stat-card label="Paket PS4" :value="$stats['ps4']" icon="gamepad" tone="accent" />
            <x-stat-card label="Paket PS3" :value="$stats['ps3']" icon="gamepad" tone="warning" />
        </div>

        <x-card padding="sm">
            <form method="GET" action="{{ route('packages.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <x-input type="text" name="search" :value="request('search')" placeholder="Cari nama paket tarif atau deskripsi..." class="pl-10" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </div>
                </div>
                <div class="w-full md:w-48">
                    <x-select name="console_type">
                        <option value="">Semua Konsol</option>
                        <option value="PS5" {{ request('console_type') === 'PS5' ? 'selected' : '' }}>PlayStation 5</option>
                        <option value="PS4" {{ request('console_type') === 'PS4' ? 'selected' : '' }}>PlayStation 4</option>
                        <option value="PS3" {{ request('console_type') === 'PS3' ? 'selected' : '' }}>PlayStation 3</option>
                        <option value="all" {{ request('console_type') === 'all' ? 'selected' : '' }}>Semua Konsol</option>
                    </x-select>
                </div>
                <div class="w-full md:w-40">
                    <x-select name="is_active">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Non-aktif</option>
                    </x-select>
                </div>
                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="accent" size="md">Filter</x-button>
                    @if (request()->hasAny(['search', 'console_type', 'is_active']))
                        <x-button variant="secondary" size="md" :href="route('packages.index')">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if ($packages->isEmpty())
            <x-empty-state title="Tidak ada paket ditemukan" description="Sesuaikan filter atau tambahkan paket tarif baru." />
        @else
            <x-table :headers="['Nama Paket', 'Konsol', 'Durasi', 'Tarif Pokok', 'Denda / Jam', 'Status', 'Aksi']">
                <x-slot name="mobile">
                    @foreach ($packages as $pkg)
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase text-accent">{{ $pkg->console_type_label }}</span>
                                <x-badge :status="$pkg->is_active ? 'available' : 'cancelled'" :label="$pkg->is_active ? 'Aktif' : 'Non-aktif'" size="sm" />
                            </div>
                            <p class="font-bold text-ink">{{ $pkg->name }}</p>
                            <div class="flex items-center justify-between text-xs pt-2 border-t border-line/60">
                                <span class="font-display font-bold text-primary">{{ $pkg->formatted_price }} ({{ $pkg->duration_hours }} Jam)</span>
                                <div class="flex gap-3 font-semibold">
                                    <a href="{{ route('packages.show', $pkg) }}" class="text-ink hover:underline">Detail</a>
                                    @can('packages.edit')
                                        <a href="{{ route('packages.edit', $pkg) }}" class="text-accent hover:underline">Edit</a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </x-slot>

                @foreach ($packages as $pkg)
                    <tr class="hover:bg-surface-2 transition-colors">
                        <td class="px-5 py-4">
                            <div class="font-semibold text-ink">{{ $pkg->name }}</div>
                            @if ($pkg->description)
                                <div class="text-xs text-muted truncate max-w-xs">{{ $pkg->description }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-xs font-bold uppercase text-accent">{{ $pkg->console_type_label }}</td>
                        <td class="px-5 py-4 text-sm text-ink">{{ $pkg->duration_hours }} Jam</td>
                        <td class="px-5 py-4 font-display font-bold text-ink">{{ $pkg->formatted_price }}</td>
                        <td class="px-5 py-4 text-xs text-muted">{{ $pkg->formatted_penalty }}</td>
                        <td class="px-5 py-4">
                            <x-badge :status="$pkg->is_active ? 'available' : 'cancelled'" :label="$pkg->is_active ? 'Aktif' : 'Non-aktif'" size="sm" />
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3 text-xs font-semibold">
                                <a href="{{ route('packages.show', $pkg) }}" class="text-ink hover:underline">Detail</a>
                                @can('packages.edit')
                                    <a href="{{ route('packages.edit', $pkg) }}" class="text-accent hover:underline">Edit</a>
                                @endcan
                                @can('packages.delete')
                                    <form method="POST" action="{{ route('packages.destroy', $pkg) }}" onsubmit="return confirm('Hapus paket {{ $pkg->name }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-700 hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$packages" />
        @endif
    </div>
</x-app-layout>
