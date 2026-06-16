@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl shadow-black/5 overflow-hidden border border-gray-100">
                <div class="p-8 sm:p-12">
                    <div class="mb-10 text-center">
                        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Profil Saya</h1>
                        <p class="mt-2 text-gray-500">Perbarui informasi akun Anda di bawah ini.</p>
                    </div>

                    @if (session('success'))
                        <div
                            class="mb-8 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-2xl flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm font-bold">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Form Informasi Profil -->
                    <form action="{{ route('profile.update-info') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama
                                    Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                    required
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Alamat
                                    Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    required
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nomor
                                    Telepon</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm {{ empty($user->phone) ? 'ring-2 ring-yellow-400 bg-yellow-50 placeholder-yellow-600' : '' }}"
                                    placeholder="Masukkan nomor telepon Anda (e.g. 08123456789)">
                                @if (empty($user->phone))
                                    <p class="mt-2 text-xs text-yellow-600 font-bold flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Mohon lengkapi nomor telepon Anda.
                                    </p>
                                @endif
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-black text-white px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-gray-800 transition-all shadow-xl shadow-black/10 active:scale-95">
                                Simpan Profil
                            </button>
                        </div>
                    </form>

                    <div class="my-10 border-t border-gray-100"></div>

                    <!-- Form Ganti Password -->
                    <form action="{{ route('profile.update-password') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-1">Ganti Password
                            </h3>
                            <p class="text-xs text-gray-500 mb-6">Amankan akun Anda dengan password yang kuat.</p>

                            <div class="space-y-6">
                                <div>
                                    <label for="current_password"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Password
                                        Saat Ini</label>
                                    <input type="password" name="current_password" id="current_password"
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                    @error('current_password')
                                        <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Password
                                        Baru</label>
                                    <input type="password" name="password" id="password"
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                    @error('password')
                                        <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Konfirmasi
                                        Password Baru</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-gray-200 text-gray-900 px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-gray-300 transition-all shadow-lg active:scale-95">
                                Ganti Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
