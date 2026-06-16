@extends('layouts.app')

@section('content')
    <div class="bg-moss-50 min-h-screen pb-20">
        <!-- Header -->
        <div class="bg-white border-b border-moss-200 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="text-xs font-bold text-moss-400 uppercase tracking-[0.2em] mb-4 block">Our Collection</span>
                <h1 class="text-4xl font-black text-moss-900 sm:text-5xl tracking-tight">Ready-Made Bouquet</h1>
                <p class="mt-4 text-moss-500 max-w-2xl mx-auto text-lg">Pilih bouquet cantik yang sudah siap untuk momen
                    spesial Anda hari ini.</p>

                <!-- Filters -->
                <div class="mt-10 flex justify-center">
                    <form action="{{ route('catalog.index') }}" method="GET"
                        class="flex flex-wrap gap-3 items-center justify-center">
                        <!-- Price Filter -->
                        <div class="relative">
                            <select name="price_max" onchange="this.form.submit()"
                                class="appearance-none bg-moss-50 border-none text-moss-700 py-3 px-6 pr-10 rounded-2xl leading-tight focus:outline-none focus:bg-white focus:ring-2 focus:ring-moss-900 text-sm font-bold shadow-sm cursor-pointer transition-all">
                                <option value="">Semua Harga</option>
                                <option value="100000" {{ request('price_max') == '100000' ? 'selected' : '' }}>Di bawah
                                    100rb</option>
                                <option value="300000" {{ request('price_max') == '300000' ? 'selected' : '' }}>Di bawah
                                    300rb</option>
                                <option value="500000" {{ request('price_max') == '500000' ? 'selected' : '' }}>Di bawah
                                    500rb</option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-moss-400">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Theme Filter -->
                        <div class="relative">
                            <select name="theme" onchange="this.form.submit()"
                                class="appearance-none bg-moss-50 border-none text-moss-700 py-3 px-6 pr-10 rounded-2xl leading-tight focus:outline-none focus:bg-white focus:ring-2 focus:ring-moss-900 text-sm font-bold shadow-sm cursor-pointer transition-all">
                                <option value="">Semua Tema</option>
                                <option value="Romance" {{ request('theme') == 'romance' ? 'selected' : '' }}>Romantis
                                </option>
                                <option value="Graduation" {{ request('theme') == 'graduation' ? 'selected' : '' }}>Wisuda
                                </option>
                                <option value="Birthday" {{ request('theme') == 'birthday' ? 'selected' : '' }}>Ulang Tahun
                                </option>
                                <option value="Wedding" {{ request('theme') == 'wedding' ? 'selected' : '' }}>Pernikahan
                                </option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-moss-400">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Sort -->
                        <div class="relative">
                            <select name="sort" onchange="this.form.submit()"
                                class="appearance-none bg-moss-50 border-none text-moss-700 py-3 px-6 pr-10 rounded-2xl leading-tight focus:outline-none focus:bg-white focus:ring-2 focus:ring-moss-900 text-sm font-bold shadow-sm cursor-pointer transition-all">
                                <option value="">Urutkan</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga
                                    Terendah</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga
                                    Tertinggi</option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-moss-400">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                </svg>
                            </div>
                        </div>

                        @if (request()->anyFilled(['price_max', 'theme', 'sort']))
                            <a href="{{ route('catalog.index') }}"
                                class="text-xs font-bold text-moss-400 hover:text-moss-900 transition-colors ml-2">Reset
                                Filter</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Banner Diskon First Purchase -->
        @if (isset($isFirstOrder) && $isFirstOrder)
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
                <div
                    class="bg-gradient-to-r from-pink-100 to-pink-50 border border-pink-200 rounded-3xl p-8 relative overflow-hidden shadow-sm">
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="text-center md:text-left">
                            <h3 class="text-2xl font-black text-pink-500 mb-2">🎉 Diskon Spesial 20%</h3>
                            <p class="text-moss-600 font-medium">Khusus untuk pembelian pertama Anda! Diskon akan otomatis
                                terpasang saat checkout.</p>
                        </div>
                        <div class="bg-white/50 backdrop-blur px-6 py-3 rounded-2xl border border-pink-100">
                            <span class="text-sm font-bold text-pink-500 uppercase tracking-widest">Otomatis Aktif</span>
                        </div>
                    </div>
                    <!-- Decorative Circle -->
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-pink-200/50 rounded-full blur-2xl"></div>
                    <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-pink-200/50 rounded-full blur-2xl"></div>
                </div>
            </div>
        @endif

        <!-- Product Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            @if ($products->isEmpty())
                <div class="text-center py-20 bg-white rounded-3xl border border-moss-100 shadow-sm">
                    <div class="mb-4 flex justify-center">
                        <svg class="h-16 w-16 text-moss-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-4 4m-8-4l4 4m4-11h.01M17 7h.01M13 7h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-moss-900">Oops! Produk tidak ditemukan</h3>
                    <p class="text-moss-500 mt-2 mb-8">Coba ubah filter atau cari tema yang lain.</p>
                    <a href="{{ route('catalog.index') }}"
                        class="px-6 py-3 bg-moss-900 text-white rounded-2xl text-sm font-bold hover:bg-moss-800 transition-all shadow-lg">
                        Lihat Semua Produk
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                    @foreach ($products as $product)
                        <div
                            class="bg-white rounded-3xl overflow-hidden shadow-xl shadow-moss-900/5 hover:shadow-moss-900/10 transition-all duration-300 flex flex-col h-full border border-moss-100 group">
                            <!-- Image Container -->
                            <div class="relative overflow-hidden aspect-[4/3]">
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-500">

                                <!-- Floating Badges -->
                                <div class="absolute top-4 left-4 flex flex-col gap-2">
                                    <span
                                        class="bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-black text-moss-900 uppercase tracking-wider shadow-sm">
                                        {{ $product->theme }}
                                    </span>
                                </div>

                                <div class="absolute top-4 right-4">
                                    <div
                                        class="flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold shadow-sm {{ $product->calculated_stock > 0 ? 'bg-moss-500 text-white' : 'bg-baby-pink-500 text-white' }}">
                                        <div class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></div>
                                        Stok: {{ $product->calculated_stock }}
                                    </div>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-8 flex-1 flex flex-col">
                                <div class="flex-1">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-black text-moss-900 leading-tight">{{ $product->name }}
                                        </h3>
                                    </div>
                                    <p class="text-2xl font-black text-moss-900 mb-6">Rp
                                        {{ number_format($product->price, 0, ',', '.') }}</p>

                                    <!-- Details Grid -->
                                    <div class="grid grid-cols-2 gap-y-4 gap-x-6 py-6 border-t border-moss-50">
                                        <div class="space-y-1">
                                            <p
                                                class="text-[10px] font-bold text-moss-400 uppercase tracking-widest leading-none">
                                                Bunga</p>
                                            <p class="text-sm font-bold text-moss-900">{{ $product->flower_type ?? '-' }}
                                            </p>
                                        </div>
                                        <div class="space-y-1">
                                            <p
                                                class="text-[10px] font-bold text-moss-400 uppercase tracking-widest leading-none">
                                                Ukuran</p>
                                            <p class="text-sm font-bold text-moss-900">{{ $product->size ?? '-' }}</p>
                                        </div>
                                        <div class="space-y-1">
                                            <p
                                                class="text-[10px] font-bold text-moss-400 uppercase tracking-widest leading-none">
                                                Warna</p>
                                            <p class="text-sm font-bold text-moss-900">{{ $product->color ?? '-' }}</p>
                                        </div>
                                        <div class="space-y-1">
                                            <p
                                                class="text-[10px] font-bold text-moss-400 uppercase tracking-widest leading-none">
                                                Kertas</p>
                                            <p class="text-sm font-bold text-moss-900">{{ $product->paper_type ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quantity & Action -->
                                <div class="mt-8 pt-8 border-t border-moss-50 space-y-4">
                                    @if ($product->isAvailable())
                                        <div
                                            class="flex items-center justify-between bg-moss-50 p-4 rounded-2xl border border-moss-100">
                                            <span
                                                class="text-[10px] text-moss-400 font-bold uppercase tracking-widest">Jumlah</span>
                                            <div class="flex items-center gap-4">
                                                <button type="button"
                                                    onclick="adjustQty('qty-{{ $product->id }}', -1, {{ $product->calculated_stock }})"
                                                    class="w-8 h-8 rounded-full border border-moss-200 flex items-center justify-center hover:bg-moss-900 hover:text-white transition-all text-moss-400">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M20 12H4" />
                                                    </svg>
                                                </button>
                                                <input type="number" id="qty-{{ $product->id }}" value="1"
                                                    min="1" max="{{ $product->calculated_stock }}"
                                                    oninput="validateQtyInput(this, {{ $product->calculated_stock }}, '{{ $product->id }}', {{ $product->price }})"
                                                    class="w-12 text-center bg-transparent font-bold text-moss-900 border-none focus:ring-0 p-0">
                                                <button type="button"
                                                    onclick="adjustQty('qty-{{ $product->id }}', 1, {{ $product->calculated_stock }})"
                                                    class="w-8 h-8 rounded-full border border-moss-200 flex items-center justify-center hover:bg-moss-900 hover:text-white transition-all text-moss-400">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <form action="{{ route('checkout.index') }}" method="GET"
                                            onsubmit="return syncParams(this, '{{ $product->id }}', {{ $product->price }})">
                                            <input type="hidden" name="type" value="ready_made">
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="total_price" id="price-{{ $product->id }}"
                                                value="{{ $product->price }}" data-base-price="{{ $product->price }}">
                                            <input type="hidden" name="quantity" id="final-qty-{{ $product->id }}"
                                                value="1">

                                            <button type="submit"
                                                class="w-full bg-moss-900 text-white rounded-2xl py-5 font-black text-sm hover:bg-moss-800 transition-all shadow-xl shadow-moss-900/10 flex items-center justify-center gap-2 group">
                                                <span>Pesan Sekarang</span>
                                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <button disabled
                                            class="w-full bg-moss-100 text-moss-400 rounded-2xl py-5 font-bold text-sm cursor-not-allowed">
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        function adjustQty(id, delta, max) {
            const input = document.getElementById(id);
            let val = parseInt(input.value) + delta;
            if (isNaN(val) || val < 1) val = 1;
            if (val > max) {
                alert('Stok tersedia hanya ' + max + ' unit.');
                val = max;
            }
            input.value = val;

            // Update pricing based on the new value
            const productId = id.replace('qty-', '');
            const basePrice = parseFloat(document.getElementById('price-' + productId).getAttribute('data-base-price') ||
                0);
            updateQtySync(productId, val, basePrice);
        }

        function validateQtyInput(input, max, productId, basePrice) {
            let val = parseInt(input.value);
            if (isNaN(val) || val < 1) {
                // Jangan reset langsung saat mengetik jika kosong
                return;
            }
            if (val > max) {
                alert('Stok tersedia hanya ' + max + ' unit.');
                val = max;
                input.value = val;
            }
            updateQtySync(productId, val, basePrice);
        }

        function updateQtySync(productId, qty, basePrice) {
            const priceInput = document.getElementById('price-' + productId);
            const finalQtyInput = document.getElementById('final-qty-' + productId);

            if (priceInput) priceInput.value = basePrice * qty;
            if (finalQtyInput) finalQtyInput.value = qty;
        }

        function syncParams(form, productId, basePrice) {
            const qtyInput = document.getElementById('qty-' + productId);
            let qty = parseInt(qtyInput.value);
            if (isNaN(qty) || qty < 1) qty = 1;

            updateQtySync(productId, qty, basePrice);
            return true;
        }
    </script>
@endsection
