@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-moss-50/50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl w-full mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

            <!-- Left Side: Welcome Text (Desktop) -->
            <div class="hidden md:block space-y-6">
                <div
                    class="inline-flex items-center space-x-2 bg-white/60 backdrop-blur-sm px-4 py-2 rounded-full border border-moss-100">
                    <span class="flex h-2 w-2 rounded-full bg-baby-pink-500"></span>
                    <span class="text-xs font-bold text-moss-700 tracking-wider uppercase">Moments in Bloom</span>
                </div>
                <h1 class="text-4xl lg:text-6xl font-bold text-moss-900 leading-tight">
                    Bergabung dengan<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-baby-pink-500 to-baby-pink-400">Keluarga
                        Besar</span><br>
                    TanganKita Florist
                </h1>
                <p class="text-lg text-moss-600 max-w-lg leading-relaxed">
                    Daftar sekarang untuk mendapatkan akses ke ribuan pilihan bunga segar, promo eksklusif, dan kemudahan
                    dalam mengirim hadiah spesial.
                </p>
            </div>

            <!-- Right Side: Register Card -->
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
                    <div class="text-center mb-8 relative">
                        <div class="flex justify-center items-center gap-2 mb-6">
                            <div class="p-2 bg-baby-pink-50 rounded-xl">
                                <svg class="w-8 h-8 text-moss-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C9 2 7 4 7 6C7 8 9 10 12 10C15 10 17 8 17 6C17 4 15 2 12 2ZM8 8C5 8 3 10 3 13C3 16 5 18 8 18C11 18 13 16 13 13C13 10 11 8 8 8ZM16 8C13 8 11 10 11 13C11 16 13 18 16 18C19 18 21 16 21 13C21 10 19 8 16 8ZM12 14C9 14 7 16 7 18C7 20 9 22 12 22C15 22 17 20 17 18C17 16 15 14 12 14Z" />
                                </svg>
                            </div>
                        </div>
                        <h2 class="text-3xl font-bold text-moss-900">Buat Akun Baru</h2>
                        <p class="text-moss-500 mt-2 text-sm">Lengkapi data diri Anda di bawah ini</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4 relative">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name"
                                class="block text-xs font-bold text-moss-700 uppercase tracking-widest mb-1.5">Nama
                                Lengkap</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-baby-pink-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                    autofocus placeholder="Tulis nama Anda"
                                    class="pl-11 block w-full py-3 bg-gray-50/50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-baby-pink-100 focus:border-baby-pink-500 text-sm transition-all outline-none text-moss-800 placeholder:text-gray-400 font-medium">
                            </div>
                            @error('name')
                                <p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email"
                                class="block text-xs font-bold text-moss-700 uppercase tracking-widest mb-1.5">Email</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-baby-pink-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                    placeholder="nama@email.com"
                                    class="pl-11 block w-full py-3 bg-gray-50/50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-baby-pink-100 focus:border-baby-pink-500 text-sm transition-all outline-none text-moss-800 placeholder:text-gray-400 font-medium">
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone"
                                class="block text-xs font-bold text-moss-700 uppercase tracking-widest mb-1.5">No.
                                WhatsApp</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-baby-pink-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                                    placeholder="08xxxxxxxxxx"
                                    class="pl-11 block w-full py-3 bg-gray-50/50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-baby-pink-100 focus:border-baby-pink-500 text-sm transition-all outline-none text-moss-800 placeholder:text-gray-400 font-medium">
                            </div>
                            @error('phone')
                                <p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password"
                                class="block text-xs font-bold text-moss-700 uppercase tracking-widest mb-1.5">Password</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-baby-pink-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    placeholder="••••••••"
                                    class="pl-11 block w-full py-3 bg-gray-50/50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-baby-pink-100 focus:border-baby-pink-500 text-sm transition-all outline-none text-moss-800 placeholder:text-gray-400 font-medium">
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation"
                                class="block text-xs font-bold text-moss-700 uppercase tracking-widest mb-1.5">Konfirmasi
                                Password</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-baby-pink-500 transition-colors"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <input id="password_confirmation" type="password" name="password_confirmation" required
                                    placeholder="••••••••"
                                    class="pl-11 block w-full py-3 bg-gray-50/50 border border-gray-100 rounded-xl focus:ring-4 focus:ring-baby-pink-100 focus:border-baby-pink-500 text-sm transition-all outline-none text-moss-800 placeholder:text-gray-400 font-medium">
                            </div>
                        </div>

                        <div class="flex items-center pt-2">
                            <input id="agree" type="checkbox" required
                                class="h-4 w-4 text-baby-pink-500 focus:ring-baby-pink-500 border-gray-300 rounded cursor-pointer">
                            <label for="agree" class="ml-2 block text-xs text-gray-500">
                                Saya setuju dengan <a href="#" class="text-moss-700 underline">Syarat &
                                    Ketentuan</a>
                            </label>
                        </div>

                        <!-- Button -->
                        <div>
                            <button type="submit"
                                class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-baby-pink-500/20 text-sm font-bold text-white bg-moss-700 hover:bg-moss-800 hover:shadow-xl hover:-translate-y-0.5 transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-baby-pink-500">
                                Daftar Sekarang
                            </button>
                        </div>

                        <!-- Divider -->
                        <div class="relative py-1">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-100"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-400 text-xs font-medium uppercase tracking-wider">
                                    atau
                                </span>
                            </div>
                        </div>


                        <!-- Google Login -->
                        <div>
                            <a href="{{ route('auth.google') }}"
                                class="w-full flex justify-center items-center py-3 px-4 border border-gray-200 rounded-xl text-sm font-bold text-gray-600 bg-white hover:bg-gray-50 hover:border-gray-300 transition-all focus:outline-none shadow-sm gap-3">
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


                        <!-- Login Link -->
                        <div class="text-center mt-6">
                            <p class="text-sm text-gray-500">
                                Sudah punya akun?
                                <a href="{{ route('login') }}"
                                    class="font-bold text-baby-pink-600 hover:text-baby-pink-700 transition-colors hover:underline decoration-2 underline-offset-2">
                                    Login Disini
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
