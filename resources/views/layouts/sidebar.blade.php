<div class="hidden md:flex md:flex-col md:w-64 md:fixed md:inset-y-0 bg-moss-900">
    <!-- Sidebar Header -->
    <div
        class="flex items-center h-16 flex-shrink-0 px-4 bg-moss-900 border-b border-moss-800 text-white font-bold text-xl">
        <span class="text-baby-pink-300 mr-2">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M12 2C9 2 7 4 7 6C7 8 9 10 12 10C15 10 17 8 17 6C17 4 15 2 12 2ZM8 8C5 8 3 10 3 13C3 16 5 18 8 18C11 18 13 16 13 13C13 10 11 8 8 8ZM16 8C13 8 11 10 11 13C11 16 13 18 16 18C19 18 21 16 21 13C21 10 19 8 16 8ZM12 14C9 14 7 16 7 18C7 20 9 22 12 22C15 22 17 20 17 18C17 16 15 14 12 14Z" />
            </svg>
        </span>
        TK Florist
    </div>

    <!-- Sidebar Content -->
    <div class="flex-1 flex flex-col overflow-y-auto">
        <nav class="flex-1 px-2 py-4 space-y-1">
            @if (Auth::user()->hasRole('owner'))
                <a href="{{ route('owner.catalog.index') }}"
                    class="{{ request()->routeIs('owner.catalog.*') ? 'bg-moss-800 text-white border-l-4 border-baby-pink-400' : 'text-moss-100 hover:bg-moss-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-r-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-6 w-6 {{ request()->routeIs('owner.catalog.*') ? 'text-baby-pink-300' : 'text-moss-400 group-hover:text-baby-pink-300' }} transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Kelola Katalog
                </a>
                <a href="{{ route('owner.reports') }}"
                    class="{{ request()->routeIs('owner.reports') ? 'bg-moss-800 text-white border-l-4 border-baby-pink-400' : 'text-moss-100 hover:bg-moss-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-r-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-6 w-6 {{ request()->routeIs('owner.reports') ? 'text-baby-pink-300' : 'text-moss-400 group-hover:text-baby-pink-300' }} transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Laporan Penjualan
                </a>
                <a href="{{ route('owner.product-analysis') }}"
                    class="{{ request()->routeIs('owner.product-analysis') ? 'bg-moss-800 text-white border-l-4 border-baby-pink-400' : 'text-moss-100 hover:bg-moss-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-r-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-6 w-6 {{ request()->routeIs('owner.product-analysis') ? 'text-baby-pink-300' : 'text-moss-400 group-hover:text-baby-pink-300' }} transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 8v8m-4-5v5m-4-2v2M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Analisis Produk
                </a>
            @endif

            @if (Auth::user()->hasRole('florist'))
                <a href="{{ route('florist.dashboard') }}"
                    class="{{ request()->routeIs('florist.*') ? 'bg-moss-800 text-white border-l-4 border-baby-pink-400' : 'text-moss-100 hover:bg-moss-800 hover:text-white' }} group flex items-center px-2 py-2 text-sm font-medium rounded-r-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-6 w-6 {{ request()->routeIs('florist.*') ? 'text-baby-pink-300' : 'text-moss-400 group-hover:text-baby-pink-300' }} transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    Orders
                </a>
            @endif
        </nav>
    </div>

    <!-- User Profile & Logout -->
    <div class="flex-shrink-0 flex flex-col border-t border-moss-800 p-4">
        <div class="relative mb-4" x-data="{ open: false }">
            <button @click="open = !open"
                class="flex items-center w-full p-2 rounded-lg hover:bg-moss-800 transition-all text-left group">
                <div
                    class="h-8 w-8 rounded-md bg-moss-700 flex items-center justify-center text-white shrink-0 group-hover:bg-baby-pink-500 transition-colors">
                    <span class="text-xs font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <div class="ml-3 flex-1 min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-moss-300 truncate">{{ ucfirst(Auth::user()->role) }}</p>
                </div>
                <svg class="h-4 w-4 text-moss-400 transition-transform duration-300 transform"
                    :class="open ? 'rotate-180' : 'rotate-0'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown Menu (Opens Upward) -->
            <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="transform opacity-0 -translate-y-2 scale-95"
                x-transition:enter-end="transform opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="transform opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="transform opacity-0 -translate-y-2 scale-95" style="display: none;"
                class="absolute bottom-full left-0 right-0 mb-2 bg-white border border-moss-200 rounded-lg shadow-2xl z-50 overflow-hidden">
                <div class="p-1">
                    <a href="{{ Auth::user()->hasRole('owner') ? route('owner.profile.edit') : (Auth::user()->hasRole('florist') ? route('florist.profile.edit') : route('profile.edit')) }}"
                        class="flex items-center px-3 py-2 text-[11px] font-bold text-gray-700 hover:bg-moss-50 hover:text-moss-700 rounded-md transition-colors group/item">
                        <svg class="h-3.5 w-3.5 mr-2 text-gray-400 group-hover/item:text-moss-600 transition-colors"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Saya
                    </a>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full text-left text-sm text-moss-400 hover:text-white flex items-center transition-all active:scale-95">
                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Sign out
            </button>
        </form>
    </div>
</div>
