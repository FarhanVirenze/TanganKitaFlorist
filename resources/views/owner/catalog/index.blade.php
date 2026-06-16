@extends('layouts.owner')

@section('title', 'Kelola Katalog Bouquet')

@section('content')
    <div class="p-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-2xl font-bold text-moss-900">Kelola Katalog Bouquet</h1>
                <p class="text-sm text-moss-500 mt-1">Kelola master elemen (Custom & Ready-Made) serta pengaturan khusus
                    katalog</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('owner.products.create') }}"
                    class="px-4 py-2 bg-moss-700 text-white rounded-xl text-sm font-bold hover:bg-moss-800 transition-all shadow-md">
                    + Tambah Ready-Made
                </a>
            </div>
        </div>



        <!-- Part 1: Master Elemen Buket (SHARED) -->
        <div class="mb-16">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <div class="h-8 w-1 bg-pink-500 rounded-full"></div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Master Elemen Buket</h2>
                        <p class="text-sm text-gray-500">Item ini digunakan oleh pelanggan (Custom) dan stok toko
                            (Ready-Made)</p>
                    </div>
                </div>
                <a href="{{ route('owner.custom-elements.index') }}"
                    class="text-sm font-bold text-pink-600 hover:underline">Lihat Detail Semua Elemen &rarr;</a>
            </div>

            <!-- Custom Elements Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Jenis Bunga Section -->
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-widest">🌸 Jenis Bunga</h2>
                        <button onclick="openGenericModal('flower')"
                            class="text-xs font-bold text-pink-600 hover:text-pink-800 transition-colors">
                            + TAMBAH
                        </button>
                    </div>
                    <div class="space-y-3 fixed-list-3 custom-scrollbar">

                        @forelse($flowers as $flower)
                            <div
                                class="bg-white rounded-xl border border-gray-100 p-4 flex justify-between items-center hover:shadow-md hover:border-pink-100 transition-all group">
                                <div class="flex items-center">
                                    <div
                                        class="h-10 w-10 bg-pink-50 rounded-lg flex items-center justify-center mr-4 group-hover:bg-pink-100 transition-colors">
                                        <span class="text-lg">🌸</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-gray-900">{{ $flower->name }}</p>
                                        <p class="text-[11px] text-gray-500 mt-0.5">
                                            {{ $flower->formatted_price }} | Stok: {{ $flower->stock_quantity ?? '∞' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-1 group-hover:opacity-100 opacity-0 transition-opacity">
                                    <button
                                        onclick="editGenericElement({{ $flower->id }}, 'flower', '{{ $flower->name }}', '{{ $flower->description }}', {{ $flower->price_modifier }}, {{ $flower->stock_quantity ?? 0 }}, {{ json_encode($flower->colors->pluck('id')) }})"
                                        class="p-2 text-gray-300 hover:text-blue-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        onclick="confirmDelete('{{ route('owner.custom-elements.destroy', $flower) }}', '{{ $flower->name }}')"
                                        class="p-2 text-gray-300 hover:text-red-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="bg-gray-50/50 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                                <p class="text-xs text-gray-400 italic">Belum ada data bunga.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Variasi Warna Section -->
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-widest">🎨 Variasi Warna</h2>
                        <button onclick="openGenericModal('color')"
                            class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">
                            + TAMBAH
                        </button>
                    </div>
                    <div class="space-y-3 fixed-list-3 custom-scrollbar">

                        @forelse($colors as $color)
                            <div
                                class="bg-white rounded-xl border border-gray-100 p-4 flex justify-between items-center hover:shadow-md hover:border-blue-100 transition-all group">
                                <div class="flex items-center">
                                    <div
                                        class="h-10 w-10 bg-blue-50 rounded-lg flex items-center justify-center mr-4 group-hover:bg-blue-100 transition-colors">
                                        <span class="text-lg">🎨</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-gray-900">{{ $color->name }}</p>
                                        <p class="text-[11px] text-gray-500 mt-0.5">
                                            {{ $color->formatted_price }} | Stok: {{ $color->stock_quantity ?? '∞' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-1 group-hover:opacity-100 opacity-0 transition-opacity">
                                    <button
                                        onclick="editGenericElement({{ $color->id }}, 'color', '{{ $color->name }}', '{{ $color->description }}', {{ $color->price_modifier }}, {{ $color->stock_quantity ?? 0 }})"
                                        class="p-2 text-gray-300 hover:text-blue-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        onclick="confirmDelete('{{ route('owner.custom-elements.destroy', $color) }}', '{{ $color->name }}')"
                                        class="p-2 text-gray-300 hover:text-red-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="bg-gray-50/50 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                                <p class="text-xs text-gray-400 italic">Belum ada data warna.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Ukuran Buket Section -->
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-widest">📏 Ukuran Buket</h2>
                        <button onclick="openGenericModal('size')"
                            class="text-xs font-bold text-green-600 hover:text-green-800 transition-colors">
                            + TAMBAH
                        </button>
                    </div>
                    <div class="space-y-3 fixed-list-3 custom-scrollbar">

                        @forelse($sizes as $size)
                            <div
                                class="bg-white rounded-xl border border-gray-100 p-4 flex justify-between items-center hover:shadow-md hover:border-green-100 transition-all group">
                                <div class="flex items-center">
                                    <div
                                        class="h-10 w-10 bg-green-50 rounded-lg flex items-center justify-center mr-4 group-hover:bg-green-100 transition-colors">
                                        <span class="text-lg">📏</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-gray-900">{{ $size->name }}</p>
                                        <p class="text-[11px] text-gray-500 mt-0.5">
                                            {{ $size->description ?? 'Komponen custom - ukuran' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-1 group-hover:opacity-100 opacity-0 transition-opacity">
                                    <button
                                        onclick="editGenericElement({{ $size->id }}, 'size', '{{ $size->name }}', '{{ $size->description }}', {{ $size->price_modifier }}, {{ $size->stock_quantity ?? 0 }})"
                                        class="p-2 text-gray-300 hover:text-blue-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        onclick="confirmDelete('{{ route('owner.custom-elements.destroy', $size) }}', '{{ $size->name }}')"
                                        class="p-2 text-gray-300 hover:text-red-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="bg-gray-50/50 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                                <p class="text-xs text-gray-400 italic">Belum ada data ukuran.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Kertas Cellophane Section -->
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-widest">📄 Jenis Kertas</h2>
                        <button onclick="openGenericModal('paper')"
                            class="text-xs font-bold text-purple-600 hover:text-purple-800 transition-colors">
                            + TAMBAH
                        </button>
                    </div>
                    <div class="space-y-3 fixed-list-3 custom-scrollbar">

                        @forelse($papers as $paper)
                            <div
                                class="bg-white rounded-xl border border-gray-100 p-4 flex justify-between items-center hover:shadow-md hover:border-purple-100 transition-all group">
                                <div class="flex items-center">
                                    <div
                                        class="h-10 w-10 bg-purple-50 rounded-lg flex items-center justify-center mr-4 group-hover:bg-purple-100 transition-colors">
                                        <span class="text-lg">📄</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm text-gray-900">{{ $paper->name }}</p>
                                        <p class="text-[11px] text-gray-500 mt-0.5">
                                            {{ $paper->formatted_price }} | Stok: {{ $paper->stock_quantity ?? '∞' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-1 group-hover:opacity-100 opacity-0 transition-opacity">
                                    <button
                                        onclick="editGenericElement({{ $paper->id }}, 'paper', '{{ $paper->name }}', '{{ $paper->description }}', {{ $paper->price_modifier }}, {{ $paper->stock_quantity ?? 0 }})"
                                        class="p-2 text-gray-300 hover:text-blue-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                        onclick="confirmDelete('{{ route('owner.custom-elements.destroy', $paper) }}', '{{ $paper->name }}')"
                                        class="p-2 text-gray-300 hover:text-red-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="bg-gray-50/50 rounded-xl border border-dashed border-gray-200 p-6 text-center">
                                <p class="text-xs text-gray-400 italic">Belum ada data kertas.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Part 2: Ready-Made ONLY Elements -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <div class="h-8 w-1 bg-orange-500 rounded-full"></div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Khusus Ready-Made Bouquet</h2>
                    <p class="text-sm text-gray-500">Item ini HANYA digunakan untuk mengelola produk siap jadi (Bukan
                        Custom)</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-6 border border-orange-200">
                        <div class="flex justify-between items-start mb-6">
                            <div class="p-3 bg-white rounded-xl shadow-sm">
                                <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                                </svg>
                            </div>
                            <span
                                class="px-3 py-1 bg-white/50 rounded-full text-[10px] font-bold text-orange-700 uppercase tracking-wider">Ready-Made
                                Only</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">Tema Buket</h3>
                        <p class="text-xs text-gray-600 mb-6">Kategori tema khusus untuk pengelompokkan produk Ready-Made.
                        </p>

                        <button onclick="openGenericModal('theme')"
                            class="w-full py-2.5 bg-moss-700 text-white rounded-xl text-sm font-bold hover:bg-moss-800 transition-all flex items-center justify-center gap-2 mb-4 shadow-sm">
                            + Tambah Tema
                        </button>

                        <div class="bg-white/40 rounded-xl p-4 border border-orange-200/50">
                            <p class="text-[10px] font-bold text-orange-800 uppercase tracking-widest mb-3">Daftar Tema
                                ({{ $themes->count() }})</p>
                            <div class="space-y-2 max-h-[200px] overflow-y-auto pr-2 custom-scrollbar">
                                @forelse($themes as $theme)
                                    <div
                                        class="bg-white rounded-lg p-3 border border-orange-100 flex justify-between items-center group">
                                        <span class="text-sm font-medium text-gray-900">{{ $theme->name }}</span>
                                        <div class="flex gap-1 group-hover:opacity-100 opacity-0 transition-opacity">
                                            <button
                                                onclick="editGenericElement({{ $theme->id }}, 'theme', '{{ $theme->name }}', '', 0, 0)"
                                                class="p-1 text-gray-400 hover:text-gray-900">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                            </button>
                                            <button type="button"
                                                onclick="confirmDelete('{{ route('owner.custom-elements.destroy', $theme) }}', '{{ $theme->name }}')"
                                                class="p-1 text-red-300 hover:text-red-600">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-[11px] text-gray-500 italic text-center py-4">Belum ada tema.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Short info card -->
                    <div class="bg-white rounded-2xl p-8 border border-gray-100 flex flex-col justify-center shadow-sm">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Penting Diketahui</h3>
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <div class="text-pink-500 mt-1">●</div>
                                <p class="text-sm text-gray-600"><span class="font-bold">Elemen Master</span> (Bunga dsb)
                                    digunakan di pesanan Custom PELANGGAN dan katalog Ready-Made ANDA.</p>
                            </div>
                            <div class="flex gap-3">
                                <div class="text-orange-500 mt-1">●</div>
                                <p class="text-sm text-gray-600"><span class="font-bold">Tema Buket</span> HANYA digunakan
                                    untuk kategori Ready-Made, tidak muncul di pilihan Custom pelanggan.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Shortcut -->
                    <div class="bg-moss-900 rounded-2xl p-8 text-white flex flex-col justify-center">
                        <p class="text-moss-400 text-xs font-bold uppercase tracking-widest mb-2">Akses Cepat</p>
                        <h3 class="text-lg font-bold mb-6">Master Produk Toko</h3>
                        <a href="{{ route('owner.products.index') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium hover:underline text-baby-pink-400">
                            Kelola Katalog Ready-Made &rarr;
                        </a>
                        <a href="{{ route('owner.custom-elements.index') }}"
                            class="inline-flex items-center gap-2 text-sm font-medium hover:underline mt-2 text-white">
                            Kelola Seluruh Master Elemen &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Unified Modal with Backdrop Blur -->
    <div id="genericModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <!-- Semi-transparent backdrop with blur -->
        <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" onclick="closeGenericModal()"></div>

        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div
                class="relative bg-white rounded-3xl p-8 w-full max-w-lg text-left shadow-2xl transform transition-all border border-gray-100">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h3 id="modalTitle" class="text-xl font-bold text-gray-900 tracking-tight">Judul Modal</h3>
                        <p id="modalSubtitle" class="text-[10px] text-gray-500 mt-1 uppercase font-bold tracking-widest">
                        </p>
                    </div>
                    <button onclick="closeGenericModal()"
                        class="p-2 bg-gray-50 rounded-full text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="genericForm" action="{{ route('owner.custom-elements.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" id="modal_type">
                    <input type="hidden" id="modal_method" name="_method" value="POST">

                    <div class="space-y-6">
                        <!-- Image Upload Field -->
                        <div id="modal_image_container" class="hidden">
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Foto
                                Element</label>
                            <input type="file" name="image" id="modal_image" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-black file:text-white hover:file:bg-gray-800 transition-all">
                        </div>

                        <div>
                            <label id="nameLabel"
                                class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Nama</label>
                            <input type="text" name="name" id="modal_name" required
                                placeholder="Tuliskan nama di sini..."
                                class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-medium placeholder:text-gray-300">
                        </div>

                        <div id="description_container">
                            <label
                                class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Deskripsi</label>
                            <input type="text" name="description" id="modal_description"
                                class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-medium placeholder:text-gray-300"
                                placeholder="Tambahkan info detail (opsional)">
                        </div>

                        <div id="price_container" class="grid grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Estimasi
                                    Harga</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-300 font-bold">Rp</span>
                                    <input type="number" name="price_modifier" id="modal_price"
                                        class="w-full pl-12 pr-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-bold">
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Stok
                                    Tersedia</label>
                                <input type="number" name="stock_quantity" id="modal_stock"
                                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-4 focus:ring-black/5 focus:border-black outline-none transition-all font-medium"
                                    placeholder="∞">
                            </div>
                        </div>

                        <!-- Variasi Warna Container (Hidden by default, shown for flowers) -->
                        <div id="modal_colors_container" class="hidden">
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2">Variasi
                                Warna</label>
                            <div
                                class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-4 bg-gray-50 rounded-2xl border border-gray-100 max-h-48 overflow-y-auto">
                                @foreach ($colors as $color)
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="checkbox" name="colors[]" value="{{ $color->id }}"
                                            id="modal_color_{{ $color->id }}"
                                            class="w-4 h-4 rounded border-gray-200 text-black focus:ring-black">
                                        <span
                                            class="text-xs text-gray-600 group-hover:text-black transition-colors">{{ $color->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 mt-10">
                        <button type="submit"
                            class="w-full py-4 bg-moss-700 text-white rounded-2xl text-sm font-bold hover:bg-moss-800 transition-all shadow-xl shadow-moss-900/10 flex items-center justify-center gap-2">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Konfirmasi Data</span>
                        </button>
                        <button type="button" onclick="closeGenericModal()"
                            class="w-full py-3.5 bg-white border border-gray-100 rounded-2xl text-xs font-bold text-gray-400 hover:text-gray-600 transition-colors uppercase tracking-widest">
                            Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
        <div class="fixed inset-0 bg-black/20 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                class="relative bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl transform transition-all border border-gray-100">
                <div class="text-center">
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-50 mb-6">
                        <svg class="h-10 w-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Elemen?</h3>
                    <p class="text-sm text-gray-500 mb-8 px-4">Anda yakin ingin menghapus <span id="deleteElementName"
                            class="font-bold text-gray-900"></span>? Tindakan ini tidak dapat dibatalkan.</p>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="flex flex-col gap-3">
                            <button type="submit"
                                class="w-full py-4 bg-red-600 text-white rounded-2xl text-sm font-bold hover:bg-red-700 transition-all shadow-xl shadow-red-900/10">
                                Ya, Hapus Elemen
                            </button>
                            <button type="button" onclick="closeDeleteModal()"
                                class="w-full py-3.5 bg-white border border-gray-100 rounded-2xl text-xs font-bold text-gray-400 hover:text-gray-600 transition-colors uppercase tracking-widest">
                                Batalkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.08);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.15);
        }

        /* ================= FIXED HEIGHT LIST (3 ITEMS) ================= */
        .fixed-list-3 {
            max-height: 270px;
            /* ± 3 item card */
            overflow-y: auto;
            padding-right: 6px;
        }
    </style>

    @push('scripts')
        <script>
            const typeLabelMap = {
                'flower': 'Jenis Bunga',
                'color': 'Variasi Warna',
                'size': 'Ukuran Buket',
                'paper': 'Jenis Kertas',
                'theme': 'Tema Buket'
            };

            const typeGroupMap = {
                'flower': 'Master Elemen (Global)',
                'color': 'Master Elemen (Global)',
                'size': 'Master Elemen (Global)',
                'paper': 'Master Elemen (Global)',
                'theme': 'Konfigurasi Ready-Made Only'
            };

            function openGenericModal(type) {
                const modal = document.getElementById('genericModal');
                const form = document.getElementById('genericForm');
                const title = document.getElementById('modalTitle');
                const subtitle = document.getElementById('modalSubtitle');
                const typeInput = document.getElementById('modal_type');
                const nameLabel = document.getElementById('nameLabel');
                const methodInput = document.getElementById('modal_method');

                form.reset();
                modal.classList.remove('hidden');
                typeInput.value = type;
                title.innerText = 'Tambah ' + typeLabelMap[type];
                subtitle.innerText = typeGroupMap[type];
                nameLabel.innerText = 'Nama ' + typeLabelMap[type];
                methodInput.value = 'POST';
                const priceLabel = document.querySelector('#price_container label');
                const pricePrefix = document.querySelector('#price_container .relative span');

                if (type === 'theme') {
                    document.getElementById('description_container').classList.add('hidden');
                    document.getElementById('price_container').classList.add('hidden');
                } else if (type === 'size') {
                    document.getElementById('description_container').classList.remove('hidden');
                    document.getElementById('price_container').classList.remove('hidden');
                    // Hide Stock Input for Size
                    document.querySelector('#price_container > div:last-child').classList.add('hidden');
                    priceLabel.innerText = 'Jumlah Tangkai';
                    pricePrefix.classList.add('hidden');
                } else {
                    document.getElementById('description_container').classList.remove('hidden');
                    document.getElementById('price_container').classList.remove('hidden');
                    document.querySelector('#price_container > div:last-child').classList.remove('hidden');
                    priceLabel.innerText = 'Estimasi Harga';
                    pricePrefix.classList.remove('hidden');
                }

                // Show/Hide Image Field
                if (type === 'flower' || type === 'paper') {
                    document.getElementById('modal_image_container').classList.remove('hidden');
                } else {
                    document.getElementById('modal_image_container').classList.add('hidden');
                }

                // Show/Hide Colors Field
                if (type === 'flower') {
                    document.getElementById('modal_colors_container').classList.remove('hidden');
                } else {
                    document.getElementById('modal_colors_container').classList.add('hidden');
                }

                form.action = '{{ route('owner.custom-elements.store') }}';
            }

            function editGenericElement(id, type, name, description, price, stock, activeColors = []) {
                openGenericModal(type);
                const title = document.getElementById('modalTitle');
                const form = document.getElementById('genericForm');
                const methodInput = document.getElementById('modal_method');

                title.innerText = 'Perbarui ' + typeLabelMap[type];
                methodInput.value = 'PUT';
                form.action = `/owner/custom-elements/${id}`;

                document.getElementById('modal_name').value = name;
                document.getElementById('modal_description').value = description || '';
                document.getElementById('modal_price').value = parseInt(price) || 0;
                document.getElementById('modal_stock').value = stock || '';

                // Handle Active Colors
                if (activeColors.length > 0) {
                    activeColors.forEach(colorId => {
                        const checkbox = document.getElementById(`modal_color_${colorId}`);
                        if (checkbox) checkbox.checked = true;
                    });
                }
            }

            function closeGenericModal() {
                document.getElementById('genericModal').classList.add('hidden');
            }

            function confirmDelete(url, name) {
                const modal = document.getElementById('deleteModal');
                const form = document.getElementById('deleteForm');
                const nameSpan = document.getElementById('deleteElementName');

                form.action = url;
                nameSpan.innerText = name;
                modal.classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
            }

            // Auto-hide notifications
            document.addEventListener('DOMContentLoaded', function() {
                const notifications = document.querySelectorAll('[data-notification]');
                notifications.forEach(notification => {
                    setTimeout(() => {
                        notification.style.transition =
                            'opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
                        notification.style.opacity = '0';
                        notification.style.transform = 'translateY(-10px)';
                        setTimeout(() => notification.remove(), 800);
                    }, 4000);
                });
            });
        </script>
    @endpush
@endsection
