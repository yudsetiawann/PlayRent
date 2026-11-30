<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center space-x-2">
                    <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="flex items-center space-x-2 font-bold text-xl tracking-tight text-indigo-600 hover:text-indigo-700 transition">
                        <svg class="w-8 h-8 text-indigo-600" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 6a4 4 0 0 0-4 4v4a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4v-4a4 4 0 0 0-4-4H7zm3 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm6.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zM8.5 14.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm7 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                        </svg>
                        <span class="text-slate-900 font-extrabold">Play<span class="text-indigo-600">Rent</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex items-center">
                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        {{-- Menu Khusus Admin --}}
                        @role('admin')
                            @if (Route::has('admin.users.index'))
                                <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                    {{ __('Manajemen User') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('admin.roles.index'))
                                <x-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                                    {{ __('Role & Hak Akses') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('units.index'))
                                <x-nav-link :href="route('units.index')" :active="request()->routeIs('units.*')">
                                    {{ __('Unit Konsol') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('packages.index'))
                                <x-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                                    {{ __('Paket Tarif') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('customers.index'))
                                <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
                                    {{ __('Pelanggan') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('rentals.index'))
                                <x-nav-link :href="route('rentals.index')" :active="request()->routeIs('rentals.*')">
                                    {{ __('Transaksi Rental') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('admin.reports.index'))
                                <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                                    {{ __('Laporan') }}
                                </x-nav-link>
                            @endif
                        @endrole

                        {{-- Menu Khusus Kasir --}}
                        @role('kasir')
                            @if (Route::has('rentals.index'))
                                <x-nav-link :href="route('rentals.index')" :active="request()->routeIs('rentals.*')">
                                    {{ __('Kasir Rental') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('units.index'))
                                <x-nav-link :href="route('units.index')" :active="request()->routeIs('units.*')">
                                    {{ __('Status Unit') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('customers.index'))
                                <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
                                    {{ __('Pelanggan') }}
                                </x-nav-link>
                            @endif
                        @endrole

                        {{-- Menu Khusus Pelanggan --}}
                        @role('pelanggan')
                            @if (Route::has('catalog.units'))
                                <x-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.*')">
                                    {{ __('Katalog Unit & Tarif') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('customer.bookings.create'))
                                <x-nav-link :href="route('customer.bookings.create')" :active="request()->routeIs('customer.bookings.create')">
                                    {{ __('Booking Rental') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('customer.bookings.index'))
                                <x-nav-link :href="route('customer.bookings.index')" :active="request()->routeIs('customer.bookings.index')">
                                    {{ __('Riwayat Sewa Saya') }}
                                </x-nav-link>
                            @endif
                        @endrole
                    @else
                        @if (Route::has('catalog.units'))
                            <x-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.units')">
                                {{ __('Katalog Unit') }}
                            </x-nav-link>
                        @endif
                        @if (Route::has('catalog.packages'))
                            <x-nav-link :href="route('catalog.packages')" :active="request()->routeIs('catalog.packages')">
                                {{ __('Katalog Paket & Tarif') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown & Role Badge (Auth) or Login/Register (Guest) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">
                @auth
                    <!-- Badge Role Pengguna -->
                    @if (Auth::user()->roles->isNotEmpty())
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                            @if(Auth::user()->hasRole('admin')) bg-purple-100 text-purple-800 border border-purple-200
                            @elseif(Auth::user()->hasRole('kasir')) bg-blue-100 text-blue-800 border border-blue-200
                            @else bg-emerald-100 text-emerald-800 border border-emerald-200 @endif">
                            {{ ucfirst(Auth::user()->roles->first()->name) }}
                        </span>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-slate-200 text-sm leading-4 font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1.5">
                                    <svg class="fill-current h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                                Masuk sebagai <strong>{{ Auth::user()->email }}</strong>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil Saya') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();" class="text-rose-600 hover:text-rose-700">
                                    {{ __('Keluar (Logout)') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-indigo-600 px-3 py-2 rounded-lg transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg shadow-xs transition">
                            Daftar Akun
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-50 border-t border-slate-200">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                @role('admin')
                    @if (Route::has('admin.users.index'))
                        <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            {{ __('Manajemen User') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('admin.roles.index'))
                        <x-responsive-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                            {{ __('Role & Hak Akses') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('units.index'))
                        <x-responsive-nav-link :href="route('units.index')" :active="request()->routeIs('units.*')">
                            {{ __('Unit Konsol') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('packages.index'))
                        <x-responsive-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                            {{ __('Paket Tarif') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('customers.index'))
                        <x-responsive-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
                            {{ __('Pelanggan') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('rentals.index'))
                        <x-responsive-nav-link :href="route('rentals.index')" :active="request()->routeIs('rentals.*')">
                            {{ __('Transaksi Rental') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('admin.reports.index'))
                        <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                            {{ __('Laporan') }}
                        </x-responsive-nav-link>
                    @endif
                @endrole

                @role('kasir')
                    @if (Route::has('rentals.index'))
                        <x-responsive-nav-link :href="route('rentals.index')" :active="request()->routeIs('rentals.*')">
                            {{ __('Kasir Rental') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('units.index'))
                        <x-responsive-nav-link :href="route('units.index')" :active="request()->routeIs('units.*')">
                            {{ __('Status Unit') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('customers.index'))
                        <x-responsive-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
                            {{ __('Pelanggan') }}
                        </x-responsive-nav-link>
                    @endif
                @endrole

                @role('pelanggan')
                    @if (Route::has('catalog.units'))
                        <x-responsive-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.*')">
                            {{ __('Katalog Unit & Tarif') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('customer.bookings.create'))
                        <x-responsive-nav-link :href="route('customer.bookings.create')" :active="request()->routeIs('customer.bookings.create')">
                            {{ __('Booking Rental') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('customer.bookings.index'))
                        <x-responsive-nav-link :href="route('customer.bookings.index')" :active="request()->routeIs('customer.bookings.index')">
                            {{ __('Riwayat Sewa Saya') }}
                        </x-responsive-nav-link>
                    @endif
                @endrole
            @else
                @if (Route::has('catalog.units'))
                    <x-responsive-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.units')">
                        {{ __('Katalog Unit') }}
                    </x-responsive-nav-link>
                @endif
                @if (Route::has('catalog.packages'))
                    <x-responsive-nav-link :href="route('catalog.packages')" :active="request()->routeIs('catalog.packages')">
                        {{ __('Katalog Paket & Tarif') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-2 border-t border-slate-200">
            @auth
                <div class="px-4 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-base text-slate-800">{{ Auth::user()->name }}</div>
                        <div class="font-normal text-sm text-slate-500">{{ Auth::user()->email }}</div>
                    </div>
                    @if (Auth::user()->roles->isNotEmpty())
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-100 text-indigo-800">
                            {{ ucfirst(Auth::user()->roles->first()->name) }}
                        </span>
                    @endif
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profil Saya') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();" class="text-rose-600">
                            {{ __('Keluar (Logout)') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="block w-full text-center py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg">
                        Daftar Akun
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
