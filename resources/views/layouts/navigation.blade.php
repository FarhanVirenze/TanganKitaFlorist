<nav x-data="{ mobileMenuOpen: false }" class="bg-moss-600 border-b border-moss-700 shadow-sm sticky top-0 z-[1001]">
    @auth
        @php
            $unreadCount = auth()->user()->unreadNotifications->where('type', '!=', 'stock_low')->count();
        @endphp
    @endauth
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <!-- Custom Logo Icon (Grid/Flower shape) -->
                        <svg class="w-8 h-8 text-baby-pink-300" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 2C9 2 7 4 7 6C7 8 9 10 12 10C15 10 17 8 17 6C17 4 15 2 12 2ZM8 8C5 8 3 10 3 13C3 16 5 18 8 18C11 18 13 16 13 13C13 10 11 8 8 8ZM16 8C13 8 11 10 11 13C11 16 13 18 16 18C19 18 21 16 21 13C21 10 19 8 16 8ZM12 14C9 14 7 16 7 18C7 20 9 22 12 22C15 22 17 20 17 18C17 16 15 14 12 14Z" />
                        </svg>
                        <span class="text-xl font-bold text-white tracking-tight">TanganKita Florist</span>
                    </a>
                </div>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="flex items-center sm:hidden">
                @auth
                    <!-- Fast Notification Access on Mobile -->
                    <div class="flex items-center">
                        @if (empty(Auth::user()->phone))
                            <a href="{{ Auth::user()->hasRole('florist') ? route('florist.profile.edit') : route('profile.edit') }}"
                                class="flex items-center gap-1 px-2 py-1 bg-yellow-400 text-yellow-900 rounded-lg text-[9px] font-black uppercase tracking-tighter animate-pulse mr-1">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>Lengkapi No. Telp</span>
                            </a>
                        @endif
                        <a href="{{ route('notifications.index') }}"
                            class="p-2 text-moss-200 hover:text-white mr-2 relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if ($unreadCount > 0)
                                <span
                                    class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[8px] font-bold leading-none text-moss-900 bg-baby-pink-300 rounded-full">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                @endauth
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="p-2 rounded-md text-moss-200 hover:text-white hover:bg-moss-700 focus:outline-none transition-colors">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Right Side Links (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-8">
                <a href="{{ route('home') }}#collection"
                    class="text-sm font-medium hover:text-baby-pink-300 transition-colors {{ request()->routeIs('home') ? 'text-white' : 'text-moss-100' }}">Koleksi
                    Buquet</a>
                <a href="{{ route('home') }}#categories"
                    class="text-sm font-medium hover:text-baby-pink-300 transition-colors {{ request()->routeIs('home') ? 'text-white' : 'text-moss-100' }}">Kategori
                    Produk</a>
                <a href="{{ route('home') }}#promo"
                    class="text-sm font-medium text-moss-100 hover:text-baby-pink-300 transition-colors">Promo
                    dan Berita</a>
                <a href="{{ route('home') }}#location"
                    class="text-sm font-medium text-moss-100 hover:text-baby-pink-300 transition-colors">Lokasi</a>

                @auth
                    <!-- Notification Icon -->
                    <a href="{{ route('notifications.index') }}"
                        class="relative p-2 text-moss-200 hover:text-white transition-all mr-2 group">
                        <svg class="w-6 h-6 group-hover:text-baby-pink-300 transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if ($unreadCount > 0)
                            <span
                                class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-moss-900 transform translate-x-1/4 -translate-y-1/4 bg-baby-pink-300 rounded-full">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <div class="relative ml-3 group">
                        <button
                            class="flex items-center text-sm font-medium text-moss-100 hover:text-white focus:outline-none transition duration-150 ease-in-out">
                            <img src="{{ Auth::user()->avatar ?: asset('images/avatar.jpg') }}"
                                alt="{{ Auth::user()->name }}"
                                class="h-8 w-8 rounded-full object-cover mr-2 border border-moss-400">
                            <div class="flex items-center">
                                {{ Auth::user()->name }}
                                @if (empty(Auth::user()->phone))
                                    <span
                                        class="ml-2 flex items-center bg-yellow-100 text-yellow-800 text-[10px] px-2 py-0.5 rounded-full font-bold border border-yellow-200 whitespace-nowrap">
                                        <svg class="w-3 h-3 mr-1 text-yellow-500 animate-pulse" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Lengkapi No. Telp
                                    </span>
                                @endif
                            </div>
                            <svg class="ml-1 fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div
                            class="absolute right-0 w-64 mt-2 origin-top-right bg-white border border-gray-100 divide-y divide-gray-100 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden">
                            @if (empty(Auth::user()->phone))
                                <div class="px-4 py-3 bg-yellow-50 border-b border-yellow-100">
                                    <p class="text-[11px] text-yellow-800 font-bold leading-tight">
                                        ⚠ Profil Belum Lengkap
                                    </p>
                                    <p class="text-[10px] text-yellow-600 mt-0.5 leading-normal italic font-medium">
                                        Silakan lengkapi nomor telepon Anda untuk kemudahan transaksi.
                                    </p>
                                </div>
                            @endif
                            <div class="py-1">
                                <a href="{{ Auth::user()->hasRole('florist') ? route('florist.profile.edit') : route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-moss-50 hover:text-moss-600 font-bold">Profil
                                    Saya</a>
                                <a href="{{ Auth::user()->hasRole('florist') ? route('florist.dashboard') : route('orders.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-moss-50 hover:text-moss-600">{{ Auth::user()->hasRole('florist') ? 'Dashboard Florist' : 'Riwayat Pemesanan' }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-moss-50 hover:text-moss-600">Log
                                        Out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-bold text-white hover:text-baby-pink-300 transition-colors">Login</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" class="sm:hidden bg-moss-700 border-t border-moss-800"
        style="display: none;">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}#collection"
                class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-moss-800 transition-colors">Koleksi
                Bouquet</a>
            <a href="{{ route('home') }}#categories"
                class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-moss-800 transition-colors">Kategori
                Produk</a>
            <a href="{{ route('home') }}#promo"
                class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-moss-800 transition-colors">Promo
                dan Berita</a>
            <a href="{{ route('home') }}#location"
                class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-moss-800 transition-colors">Lokasi</a>
        </div>

        <div class="pt-4 pb-1 border-t border-moss-800">
            @auth
                <div class="flex items-center px-4 mb-3">
                    <div class="shrink-0">
                        <img class="h-10 w-10 rounded-full border-2 border-moss-400"
                            src="{{ Auth::user()->avatar ?: asset('images/avatar.jpg') }}"
                            alt="{{ Auth::user()->name }}">
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-bold text-white">{{ Auth::user()->name }}</div>
                        <div class="text-sm font-medium text-moss-200">{{ Auth::user()->email }}</div>
                        @if (empty(Auth::user()->phone))
                            <div
                                class="mt-1 flex items-center bg-yellow-400 text-yellow-900 text-[10px] px-2 py-0.5 rounded-md font-black w-fit uppercase tracking-tighter">
                                ⚠ Lengkapi Nomor Telepon
                            </div>
                        @endif
                    </div>
                </div>
                <div class="px-2 space-y-1">
                    <a href="{{ Auth::user()->hasRole('florist') ? route('florist.profile.edit') : route('profile.edit') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-moss-100 hover:text-white hover:bg-moss-800">Profil
                        Saya</a>
                    <a href="{{ Auth::user()->hasRole('florist') ? route('florist.dashboard') : route('orders.index') }}"
                        class="block px-3 py-2 rounded-md text-base font-medium text-moss-100 hover:text-white hover:bg-moss-800">{{ Auth::user()->hasRole('florist') ? 'Dashboard Florist' : 'Riwayat Pemesanan' }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-moss-100 hover:text-white hover:bg-moss-800">
                            Log Out
                        </button>
                    </form>
                </div>
            @else
                <div class="px-2 pb-3">
                    <a href="{{ route('login') }}"
                        class="block px-3 py-2 rounded-md text-base font-bold text-white bg-baby-pink-600 hover:bg-baby-pink-700 text-center transition-colors shadow-md">
                        Login
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
