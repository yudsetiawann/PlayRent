<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Detail Peran: {{ strtoupper($role->name) }}</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Role & Hak Akses"
            title="Detail Peran: {{ strtoupper($role->name) }}"
            description="Daftar pengguna terdaftar dan seluruh izin operasional yang aktif pada peran ini."
        >
            <x-slot name="actions">
                <x-button variant="secondary" size="sm" :href="route('admin.roles.index')">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali
                </x-button>
                @can('roles.edit')
                    <x-button variant="primary" size="sm" :href="route('admin.roles.edit', $role)">Edit Hak Akses Role</x-button>
                @endcan
            </x-slot>
        </x-page-header>

    <div class="space-y-6 max-w-5xl">
        <!-- Rangkuman Peran -->
        <div class="pr-panel p-6 md:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <span class="text-xs font-medium text-espresso-500 uppercase tracking-wider">Nama Peran</span>
                    <p class="text-xl font-bold font-mono text-espresso-900 mt-1 uppercase">{{ $role->name }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-espresso-500 uppercase tracking-wider">Total Pengguna</span>
                    <p class="text-xl font-bold text-espresso-900 mt-1">{{ $role->users->count() }} Orang</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-espresso-500 uppercase tracking-wider">Total Hak Akses</span>
                    <p class="text-xl font-bold text-coral-600 mt-1">{{ $role->permissions->count() }} Izin Aktif</p>
                </div>
            </div>
        </div>

        <!-- Daftar Pengguna dengan Peran Ini -->
        <div class="pr-panel p-6 md:p-8">
            <h3 class="text-lg font-bold text-espresso-900 mb-1">Pengguna Terdaftar Pada Peran Ini</h3>
            <p class="text-xs text-espresso-500 mb-4">Daftar akun yang mewarisi hak akses dari peran {{ $role->name }}.</p>

            <div class="flex flex-wrap gap-2">
                @forelse($role->users as $u)
                    <a href="{{ route('admin.users.show', $u) }}" class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-[#FFF8EE] hover:bg-indigo-50 border border-[#E8D9C5] hover:border-indigo-200 transition text-xs font-medium text-espresso-800">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>{{ $u->name }}</span>
                        <span class="text-espresso-500 font-mono text-[10px]">({{ $u->email }})</span>
                    </a>
                @empty
                    <p class="text-sm text-espresso-500 italic">Belum ada pengguna yang ditugaskan pada peran ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Rincian Seluruh Permissions -->
        <div class="pr-panel p-6 md:p-8">
            <h3 class="text-lg font-bold text-espresso-900 mb-1">Daftar Hak Akses Aktif (Permissions)</h3>
            <p class="text-xs text-espresso-500 mb-6">Izin yang aktif dikelompokkan berdasarkan modul sistem PlayRent.</p>

            @php
                $activePermissions = $role->permissions->pluck('name')->toArray();
            @endphp

            <div class="space-y-6">
                @foreach($groupedPermissions as $groupTitle => $permissions)
                    @php
                        $groupActive = array_filter(array_keys($permissions), fn($p) => in_array($p, $activePermissions));
                    @endphp

                    <div class="p-4 rounded-xl border border-[#EFE2D0] bg-[#FFF8EE]/50">
                        <div class="flex items-center justify-between mb-3 border-b border-[#E8D9C5]/60 pb-2">
                            <h4 class="font-bold text-sm text-espresso-900 flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full {{ count($groupActive) > 0 ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                <span>{{ $groupTitle }}</span>
                            </h4>
                            <span class="text-xs text-espresso-500 font-medium">
                                {{ count($groupActive) }} / {{ count($permissions) }} aktif
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($permissions as $permissionKey => $description)
                                @php
                                    $hasPermission = in_array($permissionKey, $activePermissions);
                                @endphp
                                <div class="p-2.5 rounded-lg border text-xs flex items-start space-x-2.5
                                    {{ $hasPermission ? 'bg-emerald-50/40 border-emerald-200 text-emerald-950' : 'bg-[#FFF8EE] border-[#E8D9C5]/50 text-espresso-500 opacity-60' }}">
                                    @if($hasPermission)
                                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-espresso-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    @endif
                                    <div>
                                        <span class="font-mono font-bold {{ $hasPermission ? 'text-espresso-900' : 'text-espresso-500 line-through' }}">
                                            {{ $permissionKey }}
                                        </span>
                                        <p class="text-[11px] mt-0.5 {{ $hasPermission ? 'text-espresso-700' : 'text-espresso-500' }}">
                                            {{ $description }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
