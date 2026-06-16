<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TanganKita Florist</title>
    <link href="https://fonts.bunny.net/css?family=jetbrains-mono:400,500,600,700&family=instrument-sans:400,500,600,700"
        rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-moss-50 text-gray-800 font-sans antialiased">
    <div class="min-h-screen flex flex-col">

        @php
            $isAdmin = Auth::check() && (Auth::user()->role === 'owner' || Auth::user()->role === 'florist');
        @endphp

        @if ($isAdmin)
            @include('layouts.sidebar')
        @else
            @include('layouts.navigation')
        @endif

        <!-- Page Content -->
        <main class="flex-grow {{ $isAdmin ? 'md:ml-64 bg-moss-50 min-h-screen' : '' }}">
            <!-- Notifications -->
            <div class="fixed top-20 right-5 z-[2000] space-y-4 min-w-[300px] max-w-sm">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform translate-x-8"
                        x-transition:enter-end="opacity-100 transform translate-x-0"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform translate-x-0"
                        x-transition:leave-end="opacity-0 transform translate-x-8"
                        class="bg-moss-100 border border-moss-400 text-moss-800 px-4 py-3 rounded-xl shadow-lg flex items-start gap-3 relative"
                        role="alert">
                        <svg class="h-5 w-5 text-moss-600 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="block sm:inline text-sm font-bold">{{ session('success') }}</span>
                        <button @click="show = false" class="absolute top-1 right-1 text-moss-500 hover:text-moss-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif
                @if ($errors->any())
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform translate-x-8"
                        x-transition:enter-end="opacity-100 transform translate-x-0"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform translate-x-0"
                        x-transition:leave-end="opacity-0 transform translate-x-8"
                        class="bg-baby-pink-100 border border-baby-pink-400 text-baby-pink-800 px-4 py-3 rounded-xl shadow-lg flex items-start gap-3 relative"
                        role="alert">
                        <svg class="h-5 w-5 text-baby-pink-600 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button @click="show = false"
                            class="absolute top-1 right-1 text-baby-pink-600 hover:text-baby-pink-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            @yield('content')
        </main>

        @if (!$isAdmin)
            <footer class="bg-moss-600 border-t border-moss-700 mt-auto">
                <div
                    class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <p class="font-bold text-lg text-white">TanganKita Florist</p>
                    </div>
                    <div class="flex space-x-6 text-sm text-moss-100">
                        <a href="#" class="hover:text-baby-pink-300 transition-colors">Alamat</a>
                        <a href="#" class="hover:text-baby-pink-300 transition-colors">Jam Operasional</a>
                        <a href="#" class="hover:text-baby-pink-300 transition-colors">Kontak</a>
                    </div>
                    <p class="mt-4 md:mt-0 text-center text-moss-200 text-sm">
                        &copy; {{ date('Y') }} TanganKita Florist. All rights reserved.
                    </p>
                </div>
            </footer>
        @endif
    </div>

    <script>
        // Alpine.js handles notifications
    </script>
    @stack('scripts')
</body>

</html>
