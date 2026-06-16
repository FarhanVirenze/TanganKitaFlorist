<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner Dashboard') - Tangankita Florist</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-moss-50" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-moss-200 flex flex-col transform md:translate-x-0 md:static md:inset-auto transition-transform duration-300 ease-in-out shrink-0">
            <!-- Logo -->
            <div class="p-6 border-b border-moss-200 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-8 h-8 text-moss-600" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 2C9 2 7 4 7 6C7 8 9 10 12 10C15 10 17 8 17 6C17 4 15 2 12 2ZM8 8C5 8 3 10 3 13C3 16 5 18 8 18C11 18 13 16 13 13C13 10 11 8 8 8ZM16 8C13 8 11 10 11 13C11 16 13 18 16 18C19 18 21 16 21 13C21 10 19 8 16 8ZM12 14C9 14 7 16 7 18C7 20 9 22 12 22C15 22 17 20 17 18C17 16 15 14 12 14Z" />
                    </svg>
                    <div>
                        <h1 class="text-lg font-bold text-moss-900 leading-tight">Tangankita</h1>
                        <p class="text-[10px] text-moss-400 font-bold uppercase tracking-widest">Dashboard Owner</p>
                    </div>
                </div>
                <!-- Close Button (Mobile) -->
                <button @click="sidebarOpen = false" class="md:hidden text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 overflow-y-auto">
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('owner.catalog.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('owner.catalog.*') ? 'bg-moss-600 text-white shadow-md' : 'text-moss-700 hover:bg-moss-50 hover:text-moss-900' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Kelola Katalog
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('owner.custom-elements.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('owner.custom-elements.*') ? 'bg-moss-600 text-white shadow-md' : 'text-moss-700 hover:bg-moss-50 hover:text-moss-900' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                            </svg>
                            Kelola Custom Bouquet
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('owner.products.index') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('owner.products.*') ? 'bg-moss-600 text-white shadow-md' : 'text-moss-700 hover:bg-moss-50 hover:text-moss-900' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Kelola Ready-Made Bouquet
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('owner.reports') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('owner.reports*') ? 'bg-moss-600 text-white shadow-md' : 'text-moss-700 hover:bg-moss-50 hover:text-moss-900' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Laporan Penjualan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('owner.product-analysis') }}"
                            class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('owner.product-analysis*') ? 'bg-moss-600 text-white shadow-md' : 'text-moss-700 hover:bg-moss-50 hover:text-moss-900' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>Analisis Produk</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- User Profile & Logout -->
            <div class="p-4 border-t border-moss-200">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-moss-600 text-white font-bold py-2 rounded-2xl hover:bg-moss-700 transition-all shadow-sm">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Backdrop (Mobile) -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-black/20 backdrop-blur-sm md:hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;"></div>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto flex flex-col relative">
            <!-- Header -->
            <header
                class="h-20 bg-white border-b border-moss-200 flex items-center justify-between px-4 md:px-8 shrink-0 relative z-10">
                <div class="flex items-center gap-4">
                    <!-- Toggle Sidebar (Mobile) -->
                    <button @click="sidebarOpen = true"
                        class="md:hidden p-2 bg-moss-50 rounded-xl text-moss-600 hover:bg-moss-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                    <div class="md:hidden">
                        <h2 class="text-sm font-bold text-moss-900 leading-tight">Tangankita</h2>
                        <p class="text-[8px] text-moss-400 font-bold uppercase tracking-widest">Dashboard Owner</p>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">
                            <img src="{{ Auth::user()->avatar ?? asset('images/avatar.jpg') }}"
                                alt="{{ Auth::user()->name }}"
                                class="w-10 h-10 rounded-xl object-cover border border-moss-200 group-hover:border-moss-400 transition-all">
                            <div class="text-right hidden md:block">
                                <p
                                    class="text-sm font-bold text-gray-900 leading-none group-hover:text-moss-600 transition-all">
                                    {{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-gray-400 font-bold tracking-widest mt-1">
                                    {{ Auth::user()->email }}</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-all" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-moss-100 py-2 z-50 origin-top-right">

                            <div class="px-4 py-3 border-b border-gray-50 mb-1">
                                <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-gray-400 font-bold truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <a href="{{ route('owner.profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-[11px] font-bold text-gray-500 hover:text-baby-pink-600 hover:bg-baby-pink-50 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profil Saya
                            </a>


                        </div>
                    </div>
                </div>
            </header>
            <!-- Notifications -->
            @if (session('success'))
                <div data-notification
                    class="fixed top-5 right-4 z-[9999] w-96 bg-moss-50 border border-moss-200 text-moss-800 px-6 py-4 rounded-xl shadow-2xl flex items-center justify-between transform transition-all duration-500 hover:shadow-lg">
                    <div class="flex items-center">
                        <div class="bg-moss-100 p-2 rounded-full mr-3 shrink-0 shadow-sm">
                            <svg class="h-5 w-5 text-moss-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-moss-600 hover:text-moss-800 ml-4">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div data-notification
                    class="fixed top-5 right-4 z-[9999] w-96 bg-baby-pink-50 border border-baby-pink-200 text-baby-pink-800 px-6 py-4 rounded-xl shadow-2xl flex items-center justify-between transform transition-all duration-500 hover:shadow-lg">
                    <div class="flex items-center">
                        <div class="bg-baby-pink-100 p-2 rounded-full mr-3 shrink-0 shadow-sm">
                            <svg class="h-5 w-5 text-baby-pink-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <span class="font-medium text-sm">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()"
                        class="text-baby-pink-600 hover:text-baby-pink-800 ml-4">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')

    <script>
        // Auto-hide notifications after 4 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const notifications = document.querySelectorAll('[data-notification]');
            notifications.forEach(notification => {
                setTimeout(() => {
                    notification.style.transition = 'opacity 0.5s ease-out';
                    notification.style.opacity = '0';
                    setTimeout(() => {
                        notification.remove();
                    }, 500);
                }, 4000);
            });
        });
    </script>
</body>

</html>
