<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Florist Dashboard') - Tangankita Florist</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-moss-50" x-data="{ sidebarOpen: false }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-72 bg-white border-r border-moss-100 flex flex-col transform md:translate-x-0 md:static md:inset-auto transition-transform duration-300 ease-in-out shrink-0">
            <!-- Logo area -->
            <div class="p-8 pb-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-moss-50 rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-moss-600" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 2C9 2 7 4 7 6C7 8 9 10 12 10C15 10 17 8 17 6C17 4 15 2 12 2ZM8 8C5 8 3 10 3 13C3 16 5 18 8 18C11 18 13 16 13 13C13 10 11 8 8 8ZM16 8C13 8 11 10 11 13C11 16 13 18 16 18C19 18 21 16 21 13C21 10 19 8 16 8ZM12 14C9 14 7 16 7 18C7 20 9 22 12 22C15 22 17 20 17 18C17 16 15 14 12 14Z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-moss-900 leading-tight">Tangankita</h1>
                        <p class="text-[10px] text-moss-400 font-bold uppercase tracking-widest">Dashboard Florist</p>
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

            <div class="px-6 py-4">
                <p class="text-[10px] font-bold text-moss-400 uppercase tracking-widest mb-4">Menu Utama</p>
                <nav class="space-y-2">
                    <a href="{{ route('florist.dashboard') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-2xl text-sm font-bold transition-all {{ request()->routeIs('florist.dashboard') ? 'bg-moss-50 text-moss-800' : 'text-gray-400 hover:text-moss-600 hover:bg-moss-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('florist.orders.custom') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-2xl text-sm font-bold transition-all {{ request()->routeIs('florist.orders.custom') ? 'bg-moss-50 text-moss-800' : 'text-gray-400 hover:text-moss-600 hover:bg-moss-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Pesanan Custom
                    </a>

                    <a href="{{ route('florist.orders.ready_made') }}"
                        class="flex items-center gap-4 px-4 py-3 rounded-2xl text-sm font-bold transition-all {{ request()->routeIs('florist.orders.ready_made') ? 'bg-moss-50 text-moss-800' : 'text-gray-400 hover:text-moss-600 hover:bg-moss-50' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Pesanan Ready-Made
                    </a>


                </nav>
            </div>


            <!-- Profile & Logout area -->
            <div class="mt-auto p-6 border-t border-moss-100">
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
        <main class="flex-1 overflow-y-auto bg-moss-50 flex flex-col relative">
            <!-- Header/Navbar -->
            <header
                class="h-20 bg-white border-b border-moss-100 flex items-center justify-between px-4 md:px-10 shrink-0 relative z-10">
                <div class="flex items-center gap-4">
                    <!-- Toggle Sidebar (Mobile) -->
                    <button @click="sidebarOpen = true"
                        class="md:hidden p-2 bg-moss-50 rounded-xl text-moss-600 hover:bg-moss-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Notifications Trigger -->
                    <a href="{{ route('florist.notifications.index') }}"
                        class="relative w-10 h-10 bg-moss-50 rounded-xl flex items-center justify-center text-moss-400 hover:text-moss-600 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @php
                            $unreadCount = Auth::user()->notifications()->unread()->count();
                        @endphp
                        @if ($unreadCount > 0)
                            <span
                                class="absolute -top-1 -right-1 bg-baby-pink-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full border-2 border-white min-w-[20px] text-center flex items-center justify-center leading-none">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>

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

                            <a href="{{ route('florist.profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-[11px] font-bold text-gray-500 hover:text-baby-pink-600 hover:bg-baby-pink-50 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Edit Profil
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-10">
                <!-- Alerts / Flashes -->
                <!-- Alerts / Flashes -->
                <div class="fixed top-5 right-5 z-50 space-y-4 min-w-[300px] max-w-sm">
                    @if (session('success'))
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform translate-x-8"
                            x-transition:enter-end="opacity-100 transform translate-x-0"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 transform translate-x-0"
                            x-transition:leave-end="opacity-0 transform translate-x-8"
                            class="bg-moss-100 border border-moss-400 text-moss-800 px-6 py-4 rounded-3xl shadow-lg flex items-center gap-4 relative">
                            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm font-bold">{{ session('success') }}</p>
                            <button @click="show = false"
                                class="absolute top-2 right-3 text-moss-500 hover:text-moss-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform translate-x-8"
                            x-transition:enter-end="opacity-100 transform translate-x-0"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 transform translate-x-0"
                            x-transition:leave-end="opacity-0 transform translate-x-8"
                            class="bg-baby-pink-100 border border-baby-pink-400 text-baby-pink-800 px-6 py-4 rounded-3xl shadow-lg flex items-center gap-4 relative">
                            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm font-bold">{{ session('error') }}</p>
                            <button @click="show = false"
                                class="absolute top-2 right-3 text-baby-pink-600 hover:text-baby-pink-800">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>

</html>
