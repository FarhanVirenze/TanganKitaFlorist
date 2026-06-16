@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-moss-50/50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl w-full mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

            <!-- Left Side: Welcome Text (Desktop) -->
            <div class="hidden md:block space-y-6">
                <div
                    class="inline-flex items-center space-x-2 bg-white/60 backdrop-blur-sm px-4 py-2 rounded-full border border-moss-100">
                    <span class="flex h-2 w-2 rounded-full bg-green-500"></span>
                    <span class="text-xs font-bold text-moss-700 tracking-wider uppercase">More Than Flowers</span>
                </div>
                <h1 class="text-4xl lg:text-6xl font-bold text-moss-900 leading-tight">
                    Selamat Datang di<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-moss-600 to-moss-400">TanganKita
                        Florist</span>
                </h1>
                <p class="text-lg text-moss-600 max-w-lg leading-relaxed">
                    Masuk untuk mengelola pesanan Anda, melihat katalog terbaru, dan mengirimkan kebahagiaan melalui bunga
                    pilihan terbaik.
                </p>
            </div>

            <!-- Right Side: Login Card -->
            <div class="flex justify-center md:justify-end">
                <div
                    class="w-full max-w-md bg-white rounded-3xl p-8 md:p-10 shadow-xl shadow-moss-900/5 border border-moss-100/50 relative overflow-hidden">
                    <!-- Decorative Circle -->
                    <div
                        class="absolute -top-10 -right-10 w-32 h-32 bg-baby-pink-50 rounded-full blur-3xl opacity-60 pointer-events-none">
                    </div>
                    <div
                        class="absolute -bottom-10 -left-10 w-32 h-32 bg-moss-50 rounded-full blur-3xl opacity-60 pointer-events-none">
                    </div>

                    <!-- Header -->
                    <div class="text-center mb-10 relative">
                        <div class="flex justify-center items-center gap-2 mb-6">
                            <div class="p-2 bg-moss-50 rounded-xl">
                                <svg class="w-8 h-8 text-moss-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C9 2 7 4 7 6C7 8 9 10 12 10C15 10 17 8 17 6C17 4 15 2 12 2ZM8 8C5 8 3 10 3 13C3 16 5 18 8 18C11 18 13 16 13 13C13 10 11 8 8 8ZM16 8C13 8 11 10 11 13C11 16 13 18 16 18C19 18 21 16 21 13C21 10 19 8 16 8ZM12 14C9 14 7 16 7 18C7 20 9 22 12 22C15 22 17 20 17 18C17 16 15 14 12 14Z" />
                                </svg>
                            </div>
                        </div>
                        <h2 class="text-3xl font-bold text-moss-900">Selamat Datang Kembali!</h2>
                        <p class="text-moss-500 mt-2 text-sm">Silakan masukkan detail akun Anda</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="space-y-6 relative">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email"
                                class="block text-xs font-bold text-moss-700 uppercase tracking-widest mb-2">Email</label>
                            <div class="relative group">
                                <div
                                    class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-moss-600">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-moss-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                    </svg>
                                </div>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                    autofocus placeholder="nama@email.com"
                                    class="pl-11 block w-full py-3.5 bg-gray-50/50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-moss-100 focus:border-moss-500 text-sm transition-all outline-none text-moss-800 placeholder:text-gray-400 font-medium">
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label for="password"
                                    class="block text-xs font-bold text-moss-700 uppercase tracking-widest">Password</label>
                                <a href="#"
                                    class="text-xs font-bold text-baby-pink-500 hover:text-baby-pink-600 transition-colors">
                                    Lupa Password?
                                </a>
                            </div>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-moss-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="password" type="password" name="password" required
                                    autocomplete="current-password" placeholder="••••••••"
                                    class="pl-11 block w-full py-3.5 bg-gray-50/50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-moss-100 focus:border-moss-500 text-sm transition-all outline-none text-moss-800 placeholder:text-gray-400 font-medium">
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="h-4 w-4 text-moss-600 focus:ring-moss-500 border-gray-300 rounded cursor-pointer">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-600 cursor-pointer select-none">
                                Ingat saya
                            </label>
                        </div>

                        <!-- Button -->
                        <div>
                            <button type="submit"
                                class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg shadow-moss-900/20 text-sm font-bold text-white bg-moss-700 hover:bg-moss-800 hover:shadow-xl hover:-translate-y-0.5 transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-moss-500">
                                Masuk Sekarang
                            </button>
                        </div>

                        <!-- Divider -->
                        <div class="relative py-2">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-100"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-400 text-xs font-medium uppercase tracking-wider">
                                    atau lanjutkan dengan
                                </span>
                            </div>
                        </div>

                        <!-- Google Login -->
                        <div>
                            <a href="{{ route('auth.google') }}"
                                class="w-full flex justify-center items-center py-3.5 px-4 border border-gray-200 rounded-xl text-sm font-bold text-gray-600 bg-white hover:bg-gray-50 hover:border-gray-300 transition-all focus:outline-none shadow-sm gap-3">
                                <svg class="h-5 w-5" viewBox="0 0 24 24">
                                    <path
                                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                        fill="#4285F4" />
                                    <path
                                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                        fill="#34A853" />
                                    <path
                                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.26.81-.58z"
                                        fill="#FBBC05" />
                                    <path
                                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                        fill="#EA4335" />
                                </svg>
                                Google
                            </a>
                        </div>

                        <!-- Register Link -->
                        <div class="text-center mt-8">
                            <p class="text-sm text-gray-500">
                                Belum memiliki akun?
                                <a href="{{ route('register') }}"
                                    class="font-bold text-baby-pink-600 hover:text-baby-pink-700 transition-colors hover:underline decoration-2 underline-offset-2">
                                    Daftar Sekarang
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
