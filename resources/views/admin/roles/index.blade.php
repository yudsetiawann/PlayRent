<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Manajemen Peran & Hak Akses (RBAC)
                </h2>
                <p class="text-sm text-espresso-500 mt-1">
                    Atur peran pengguna dan konfigurasi izin operasional (*permissions*) per peran secara dinamis.
                </p>
            </div>
            @can('roles.create')
                <div>
                    <a href="{{ route('admin.roles.create') }}" class="inline-flex items-center px-4 py-2.5 bg-coral-500 hover:bg-coral-600 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Peran Baru
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Pencarian -->
        <div class="pr-card-tactile p-4">
            <form method="GET" action="{{ route('admin.roles.index') }}" class="flex gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peran..." class="w-full pl-10 pr-4 py-2 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-espresso-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <button type="submit" class="px-4 py-2 bg-espresso-900 hover:bg-coral-600 text-white text-sm font-medium rounded-lg transition">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.roles.index') }}" class="px-3 py-2 bg-[#FFF6EA] hover:bg-[#F7E8D4] text-espresso-700 border border-[#DFC9AE] text-sm font-medium rounded-lg transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Tabel Peran -->
        <div class="pr-panel overflow-hidden pr-enter">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-espresso-700">
                    <thead class="pr-table-head">
                        <tr>
                            <th scope="col" class="px-6 py-4">Nama Peran (Role)</th>
                            <th scope="col" class="px-6 py-4">Tipe Peran</th>
                            <th scope="col" class="px-6 py-4">Total Pengguna</th>
                            <th scope="col" class="px-6 py-4">Jumlah Hak Akses</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F2E6D7]">
                        @forelse($roles as $role)
                            @php
                                $isSystem = in_array($role->name, ['admin', 'kasir', 'pelanggan']);
                            @endphp
                            <tr class="hover:bg-[#FFF6EA]/70/80 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-espresso-900 text-base flex items-center space-x-2">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-mono uppercase tracking-wide
                                            @if($role->name === 'admin') bg-purple-100 text-purple-800 border border-purple-200
                                            @elseif($role->name === 'kasir') bg-blue-100 text-blue-800 border border-blue-200
                                            @elseif($role->name === 'pelanggan') bg-emerald-100 text-emerald-800 border border-emerald-200
                                            @else bg-slate-100 text-espresso-900 border border-[#E8D9C5] @endif">
                                            {{ $role->name }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($isSystem)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-coral-700 border border-indigo-200">
                                            Bawaan Sistem
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-[#F7EDE0] text-espresso-700">
                                            Kustom
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-espresso-900">
                                    {{ $role->users_count }} Pengguna
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F7EDE0] text-espresso-800">
                                        {{ $role->permissions_count }} Permissions
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('admin.roles.show', $role) }}" class="p-1.5 text-espresso-500 hover:text-coral-600 hover:bg-slate-100 rounded-md transition" title="Lihat Detail & Permissions">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @can('roles.edit')
                                            <a href="{{ route('admin.roles.edit', $role) }}" class="p-1.5 text-espresso-500 hover:text-amber-600 hover:bg-slate-100 rounded-md transition" title="Edit Role & Permissions">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        @endcan

                                        @can('roles.delete')
                                            @if(! $isSystem)
                                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peran {{ $role->name }}?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 text-espresso-500 hover:text-rose-600 hover:bg-slate-100 rounded-md transition" title="Hapus Peran">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-espresso-500">
                                    Tidak ada data peran yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($roles->hasPages())
                <div class="px-6 py-4 border-t border-[#EFE2D0] bg-[#FFF8EE]">
                    {{ $roles->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
