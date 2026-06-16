<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - TanganKita Florist</title>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-moss-50 font-sans antialiased text-moss-900">
    <div class="min-h-screen flex flex-col justify-center items-center px-6 py-12">
        <div class="max-w-md w-full text-center space-y-8">
            <!-- Icon/Illustration -->
            <div class="relative inline-block">
                <div class="absolute inset-0 bg-baby-pink-300 rounded-full blur-3xl opacity-30 animate-pulse"></div>
                <div class="relative bg-white p-8 rounded-[3rem] shadow-xl shadow-moss-900/5 border border-moss-100">
                    @yield('icon')
                </div>
            </div>

            <!-- Error Info -->
            <div class="space-y-4">
                <h1 class="text-7xl font-black text-moss-800 tracking-tighter">@yield('code')</h1>
                <h2 class="text-2xl font-black text-moss-900 uppercase tracking-widest leading-none">@yield('message')
                </h2>
                <p class="text-moss-600 font-medium leading-relaxed">@yield('description')</p>
            </div>

            <!-- Action -->
            <div class="pt-6">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-3 bg-moss-600 text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-moss-700 transition-all hover:scale-105 active:scale-95 shadow-lg shadow-moss-900/10">
                    <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            <!-- Footer Small Text -->
            <p class="text-[10px] font-bold text-moss-400 uppercase tracking-[0.2em] pt-12">
                &copy; {{ date('Y') }} TanganKita Florist - Universitas Muhammadiyah Yogyakarta
            </p>
        </div>
    </div>
</body>

</html>
