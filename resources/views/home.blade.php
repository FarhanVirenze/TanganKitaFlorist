@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-moss-900 h-[70vh] min-h-[600px] max-h-[700px] flex items-center overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/landing.jpg') }}" alt="Background" class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-moss-900 via-transparent to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center pt-20">
            <h1
                class="text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-6 drop-shadow-lg transform transition-all duration-700 animate-fade-in-up">
                Sampaikan Rasa<br><span class="text-baby-pink-300">Lewat Bunga</span>
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-moss-100 mb-10 font-semibold leading-relaxed">
                Rangkai cerita indah di setiap momen spesial Anda bersama <span
                    class="font-bold text-white">TanganKitaFlorist</span>. Solusi kado romantis dan penuh makna.
            </p>
            <div class="flex justify-center gap-4 animate-fade-in-up delay-200">
                <a href="{{ route('custom.create') }}"
                    class="px-8 py-4 bg-white text-moss-900 font-bold rounded-full hover:bg-baby-pink-50 hover:scale-105 transition-all duration-300 shadow-lg flex items-center gap-2 group">
                    <span>Buat Buket Sendiri</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <a href="{{ route('catalog.index') }}"
                    class="px-8 py-4 border-2 border-white text-white font-bold rounded-full hover:bg-white/10 hover:border-baby-pink-300 hover:text-baby-pink-300 transition-all duration-300 backdrop-blur-sm">
                    Katalog Ready
                </a>
            </div>
        </div>
    </div>

    <!-- Features / About Us -->
    <div class="bg-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-baby-pink-600 font-bold tracking-widest uppercase text-xs">Kenapa Memilih Kami?</span>
                <h2 class="text-4xl font-extrabold text-moss-900 mt-2">Lebih Dari Sekadar Bunga</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Feature 1 -->
                <div
                    class="group p-8 rounded-3xl bg-moss-50 hover:bg-baby-pink-50 transition-all duration-300 hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 text-baby-pink-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-moss-900 mb-3">Dibuat dengan Hati</h3>
                    <p class="text-moss-600 leading-relaxed">Setiap buket dirangkai oleh tangan ahli yang mengerti bahasa
                        bunga, memastikan pesan Anda tersampaikan dengan sempurna.</p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="group p-8 rounded-3xl bg-moss-50 hover:bg-baby-pink-50 transition-all duration-300 hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 text-baby-pink-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-moss-900 mb-3">Harga Bersahabat</h3>
                    <p class="text-moss-600 leading-relaxed">Kemewahan tidak harus mahal. Dapatkan rangkaian bunga premium
                        dengan harga yang tetap ramah di kantong.</p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="group p-8 rounded-3xl bg-moss-50 hover:bg-baby-pink-50 transition-all duration-300 hover:-translate-y-2">
                    <div
                        class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 text-baby-pink-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-moss-900 mb-3">Siap Tepat Waktu</h3>
                    <p class="text-moss-600 leading-relaxed">Kami menghargai momen spesial Anda. Tim kami memastikan setiap
                        pesanan siap sesuai jadwal yang dijanjikan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Categories -->
    <div id="categories" class="py-20 bg-moss-50 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-moss-900">Temukan Gaya Anda</h2>
                <p class="text-moss-500 mt-4">Pilih cara berbelanja yang paling sesuai dengan kebutuhan Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Custom Card -->
                <a href="{{ route('custom.create') }}"
                    class="group relative overflow-hidden rounded-3xl h-96 shadow-xl cursor-pointer">
                    <div class="absolute inset-0 bg-moss-900">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-baby-pink-600 to-moss-800 opacity-90 group-hover:scale-110 transition-transform duration-700">
                        </div>
                    </div>
                    <div class="absolute inset-0 p-10 flex flex-col justify-between items-start">
                        <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-4xl font-extrabold text-white mb-2">Custom Bouquet</h3>
                            <p class="text-white/80 font-medium text-lg mb-6">Bebaskan imajinasi Anda. Pilih bunga, warna,
                                dan ukuran sesuai selera.</p>
                            <span
                                class="inline-flex items-center gap-2 text-white font-bold group-hover:translate-x-2 transition-transform">
                                Mulai Kreasikan
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>

                <!-- Ready Made Card -->
                <a href="{{ route('catalog.index') }}"
                    class="group relative overflow-hidden rounded-3xl h-96 shadow-xl cursor-pointer">
                    <div class="absolute inset-0 bg-moss-900">
                        <div
                            class="absolute inset-0 bg-gradient-to-bl from-moss-700 to-moss-900 opacity-90 group-hover:scale-110 transition-transform duration-700">
                        </div>
                    </div>
                    <div class="absolute inset-0 p-10 flex flex-col justify-between items-start">
                        <div class="bg-white/20 backdrop-blur-md p-3 rounded-2xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-4xl font-extrabold text-white mb-2">Ready-Made</h3>
                            <p class="text-white/80 font-medium text-lg mb-6">Solusi cepat dan praktis. Koleksi buket siap
                                kirim yang dirangkai sempurna.</p>
                            <span
                                class="inline-flex items-center gap-2 text-white font-bold group-hover:translate-x-2 transition-transform">
                                Lihat Katalog
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Collection -->
    @if ($featuredProducts->count() > 0)
        <div id="collection" class="py-24 bg-white scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-end mb-12">
                    <div>
                        <h2 class="text-3xl font-extrabold text-moss-900">Koleksi Terpopuler</h2>
                        <p class="text-moss-500 mt-2">Favorit pelanggan kami bulan ini</p>
                    </div>
                    <a href="{{ route('catalog.index') }}"
                        class="hidden md:flex items-center gap-2 text-baby-pink-600 font-bold hover:text-baby-pink-700 transition-colors">
                        Lihat Semua
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($featuredProducts->take(3) as $product)
                        <a href="{{ route('catalog.index') }}" class="group block">
                            <div class="relative overflow-hidden rounded-2xl aspect-[4/5] bg-moss-100 mb-4">
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/20 transition-colors"></div>
                                <div
                                    class="absolute bottom-4 right-4 bg-white px-4 py-2 rounded-full shadow-lg font-bold text-moss-900 group-hover:-translate-y-2 transition-transform duration-300">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </div>
                            </div>
                            <h3 class="text-lg font-bold text-moss-900 group-hover:text-baby-pink-600 transition-colors">
                                {{ $product->name }}</h3>
                            <p class="text-sm text-moss-500 line-clamp-1">
                                {{ $product->description ?? 'Rangkaian bunga indah.' }}</p>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8 text-center md:hidden">
                    <a href="{{ route('catalog.index') }}"
                        class="inline-flex items-center gap-2 text-baby-pink-600 font-bold">
                        Lihat Semua
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Promo / News Section -->
    <div id="promo" class="bg-moss-50 py-24 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="relative rounded-3xl overflow-hidden h-96 group shadow-xl">
                    <img src="{{ asset('images/landing.jpg') }}" alt="Promo"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-moss-900/80 via-moss-900/30 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8 text-white">
                        <span
                            class="bg-baby-pink-600 text-white text-xs font-bold px-3 py-1 rounded-full mb-3 inline-block">Flash
                            Sale</span>
                        <h3 class="text-3xl font-bold mb-2">Diskon 20% Pembelian Pertama</h3>
                        <p class="text-moss-100 mb-6">dapatkan potongan harga spesial untuk semua jenis
                            buket.</p>
                        <a href="{{ route('home') }}#categories"
                            class="inline-flex items-center gap-2 font-bold hover:text-baby-pink-300 transition-colors">
                            Beli Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="space-y-8">
                    <div
                        class="flex gap-6 items-start group p-4 rounded-2xl hover:bg-white transition-colors duration-300">
                        <div
                            class="w-20 h-20 bg-baby-pink-100 rounded-2xl flex-shrink-0 flex items-center justify-center text-baby-pink-600 font-bold text-2xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-moss-900 group-hover:text-baby-pink-600 transition-colors">
                                Tips
                                Merawat Bunga</h4>
                            <p class="text-moss-500 mt-2 text-sm leading-relaxed">Pelajari cara menjaga kesegaran buket
                                Anda agar tetap cantik hingga 7 hari lebih lama.</p>
                            <a href="#"
                                class="text-baby-pink-600 font-bold text-sm mt-3 inline-block hover:underline">Baca
                                Selengkapnya</a>
                        </div>
                    </div>
                    <div
                        class="flex gap-6 items-start group p-4 rounded-2xl hover:bg-white transition-colors duration-300">
                        <div
                            class="w-20 h-20 bg-moss-200 rounded-2xl flex-shrink-0 flex items-center justify-center text-moss-600 font-bold text-2xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-moss-900 group-hover:text-moss-600 transition-colors">
                                Koleksi Wisuda Terbaru</h4>
                            <p class="text-moss-500 mt-2 text-sm leading-relaxed">Temukan paduan warna elegan untuk momen
                                kelulusan yang tak terlupakan.</p>
                            <a href="{{ route('catalog.index') }}"
                                class="text-moss-600 font-bold text-sm mt-3 inline-block hover:underline">Lihat
                                Koleksi</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Location Section with Leaflet Map -->
    <div id="location" class="bg-moss-900 py-20 relative overflow-hidden scroll-mt-24">
        <div
            class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-baby-pink-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
        </div>
        <div
            class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 bg-moss-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
        </div>

        <div class="relative max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-white mb-4">Kunjungi Toko Kami</h2>
                <p class="text-moss-100 text-lg">Temukan kami di dekat Universitas Muhammadiyah Yogyakarta</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Map Container -->
                <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-moss-700 h-96">
                    <div id="leaflet-map" class="w-full h-full"></div>
                </div>

                <!-- Contact Info Cards -->
                <div class="space-y-6">
                    <div
                        class="bg-moss-800/70 p-6 rounded-2xl backdrop-blur-sm border border-moss-700 hover:border-baby-pink-500 transition-colors duration-300">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="w-12 h-12 bg-baby-pink-500/20 rounded-xl flex items-center justify-center text-baby-pink-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-baby-pink-400 font-bold text-lg">Alamat</h4>
                                <p class="text-moss-100">Area Universitas Muhammadiyah Yogyakarta<br>Kasihan, Bantul, D.I.
                                    Yogyakarta</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-moss-800/70 p-6 rounded-2xl backdrop-blur-sm border border-moss-700 hover:border-baby-pink-500 transition-colors duration-300">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="w-12 h-12 bg-moss-500/40 rounded-xl flex items-center justify-center text-moss-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-moss-300 font-bold text-lg">Jam Operasional</h4>
                                <p class="text-moss-100">Senin - Minggu<br>09:00 - 20:00 WIB</p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-moss-800/70 p-6 rounded-2xl backdrop-blur-sm border border-moss-700 hover:border-moss-500 transition-colors duration-300">
                        <div class="flex items-center gap-4 mb-3">
                            <div
                                class="w-12 h-12 bg-moss-500/20 rounded-xl flex items-center justify-center text-moss-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-moss-400 font-bold text-lg">Hubungi Kami</h4>
                                <p class="text-moss-100">WhatsApp: <a href="https://wa.me/6287817184079"
                                        class="hover:text-moss-400 transition-colors font-medium">0878-1718-4079</a></p>
                            </div>
                        </div>
                    </div>

                    <a href="https://wa.me/6287817184079" target="_blank"
                        class="block w-full bg-gradient-to-r from-moss-500 to-moss-600 text-white font-bold py-4 px-6 rounded-2xl text-center hover:from-moss-600 hover:to-moss-700 transition-all duration-300 shadow-lg hover:shadow-moss-500/25">
                        <span class="flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // UMY coordinates
            const lat = -7.8115;
            const lng = 110.3235;

            // Initialize map
            const map = L.map('leaflet-map').setView([lat, lng], 16);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            // Custom marker icon
            const pinkIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background: linear-gradient(135deg, #F7D1D1, #4A5D3F); width: 36px; height: 36px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 0 4px 15px rgba(74, 93, 63, 0.4);"></div>`,
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -36]
            });

            // Add marker
            const marker = L.marker([lat, lng], {
                icon: pinkIcon
            }).addTo(map);

            // Add popup
            marker.bindPopup(`
                <div style="text-align: center; padding: 5px;">
                    <strong style="font-size: 14px; color: #4A5D3F;">🌸 TanganKita Florist</strong><br>
                    <span style="font-size: 12px; color: #6b7280;">Area Universitas Muhammadiyah Yogyakarta</span><br>
                    <a href="https://wa.me/6287817184079" style="color: #4A5D3F; font-weight: bold; font-size: 12px;">Hubungi Kami</a>
                </div>
            `).openPopup();
        });
    </script>
@endsection
