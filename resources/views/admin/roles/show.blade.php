<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.roles.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        Detail Peran: <span class="font-mono text-indigo-600 uppercase">{{ $role->name }}</span>
                    </h2>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Daftar pengguna terdaftar dan seluruh izin operasional yang aktif pada peran ini.
                    </p>
                </div>
            </div>
            @can('roles.edit')
                <div>
                    <a href="{{ route('admin.roles.edit', $role) }}" class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Hak Akses Role
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl">
        <!-- Rangkuman Peran -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 md:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Nama Peran</span>
                    <p class="text-xl font-bold font-mono text-slate-900 mt-1 uppercase">{{ $role->name }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Total Pengguna</span>
                    <p class="text-xl font-bold text-slate-900 mt-1">{{ $role->users->count() }} Orang</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Total Hak Akses</span>
                    <p class="text-xl font-bold text-indigo-600 mt-1">{{ $role->permissions->count() }} Izin Aktif</p>
                </div>
            </div>
        </div>

        <!-- Daftar Pengguna dengan Peran Ini -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 md:p-8">
            <h3 class="text-lg font-bold text-slate-900 mb-1">Pengguna Terdaftar Pada Peran Ini</h3>
            <p class="text-xs text-slate-500 mb-4">Daftar akun yang mewarisi hak akses dari peran {{ $role->name }}.</p>

            <div class="flex flex-wrap gap-2">
                @forelse($role->users as $u)
                    <a href="{{ route('admin.users.show', $u) }}" class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 transition text-xs font-medium text-slate-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>{{ $u->name }}</span>
                        <span class="text-slate-400 font-mono text-[10px]">({{ $u->email }})</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-400 italic">Belum ada pengguna yang ditugaskan pada peran ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Rincian Seluruh Permissions -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 md:p-8">
            <h3 class="text-lg font-bold text-slate-900 mb-1">Daftar Hak Akses Aktif (Permissions)</h3>
            <p class="text-xs text-slate-500 mb-6">Izin yang aktif dikelompokkan berdasarkan modul sistem PlayRent.</p>

            @php
                $activePermissions = $role->permissions->pluck('name')->toArray();
            @endphp

            <div class="space-y-6">
                @foreach($groupedPermissions as $groupTitle => $permissions)
                    @php
                        $groupActive = array_filter(array_keys($permissions), fn($p) => in_array($p, $activePermissions));
                    @endphp

                    <div class="p-4 rounded-xl border border-slate-100 bg-slate-50/50">
                        <div class="flex items-center justify-between mb-3 border-b border-slate-200/60 pb-2">
                            <h4 class="font-bold text-sm text-slate-800 flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full {{ count($groupActive) > 0 ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                <span>{{ $groupTitle }}</span>
                            </h4>
                            <span class="text-xs text-slate-500 font-medium">
                                {{ count($groupActive) }} / {{ count($permissions) }} aktif
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($permissions as $permissionKey => $description)
                                @php
                                    $hasPermission = in_array($permissionKey, $activePermissions);
                                @endphp
                                <div class="p-2.5 rounded-lg border text-xs flex items-start space-x-2.5
                                    {{ $hasPermission ? 'bg-emerald-50/40 border-emerald-200 text-emerald-950' : 'bg-slate-50 border-slate-200/50 text-slate-400 opacity-60' }}">
                                    @if($hasPermission)
                                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    @endif
                                    <div>
                                        <span class="font-mono font-bold {{ $hasPermission ? 'text-slate-900' : 'text-slate-500 line-through' }}">
                                            {{ $permissionKey }}
                                        </span>
                                        <p class="text-[11px] mt-0.5 {{ $hasPermission ? 'text-slate-600' : 'text-slate-400' }}">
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
</x-app-layout>
