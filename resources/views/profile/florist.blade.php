@extends('layouts.florist')

@section('content')
    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="mb-10 flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Profil Florist</h1>
                <p class="text-gray-500 mt-1">Kelola informasi akun Anda di sini.</p>
            </div>
            <a href="{{ route('florist.dashboard') }}" class="text-pink-600 hover:text-pink-700 font-bold text-sm"> Kembali ke
                Dashboard</a>
        </div>

        @if (session('success'))
            <div class="mb-8 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center">
                <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <!-- Form Informasi Profil -->
            <form action="{{ route('florist.profile.update-info') }}" method="POST" class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Name -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-bold text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:border-pink-500 focus:ring-pink-500 px-4 py-3">
                        @error('name')
                            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-bold text-gray-700">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                            required
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:border-pink-500 focus:ring-pink-500 px-4 py-3">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <label for="phone" class="block text-sm font-bold text-gray-700">Nomor Telepon</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:border-pink-500 focus:ring-pink-500 px-4 py-3 {{ empty($user->phone) ? 'border-yellow-300 ring-2 ring-yellow-200 bg-yellow-50' : '' }}"
                            placeholder="Contoh: 08123456789">
                        @if (empty($user->phone))
                            <p class="mt-1 text-xs text-yellow-600 font-bold flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Wajib diisi untuk keperluan order.
                            </p>
                        @endif
                        @error('phone')
                            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-pink-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-pink-700 transition-all shadow-lg active:scale-95">
                        Simpan Profil
                    </button>
                </div>
            </form>

            <div class="border-t border-gray-100"></div>

            <!-- Form Ganti Password -->
            <form action="{{ route('florist.profile.update-password') }}" method="POST" class="p-8 space-y-8">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900">Ubah Password</h3>
                    <p class="text-sm text-gray-500">Amankan akun Anda dengan password baru.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label for="current_password" class="block text-sm font-bold text-gray-700">Password Saat
                            Ini</label>
                        <input type="password" name="current_password" id="current_password"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:border-pink-500 focus:ring-pink-500 px-4 py-3">
                        @error('current_password')
                            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-bold text-gray-700">Password Baru</label>
                        <input type="password" name="password" id="password"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:border-pink-500 focus:ring-pink-500 px-4 py-3">
                        @error('password')
                            <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700">Konfirmasi
                            Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:border-pink-500 focus:ring-pink-500 px-4 py-3">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition-all shadow-sm active:scale-95">
                        Ganti Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
