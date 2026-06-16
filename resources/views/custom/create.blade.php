@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Buat Buket Custom Impianmu</h1>
            <p class="text-gray-500 max-w-2xl mx-auto">Wujudkan kreativitasmu dengan memilih setiap detail buket sesuai
                selera dan kebutuhan spesialmu</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Builder Options (Left Column) -->
            <div class="lg:col-span-2 space-y-12">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Kustomisasi Buket</h2>

                    <!-- Step 1: Flowers -->
                    <div class="mb-10">
                        <div class="flex justify-between items-end mb-4">
                            <h3 class="text-sm font-medium text-gray-700">Jenis Bunga <span
                                    class="text-[10px] text-pink-500 font-bold ml-1">(Bisa Pilih Banyak)</span></h3>
                            <span class="text-[10px] text-gray-400 font-medium">*Harga per tangkai</span>
                        </div>
                        <div class="relative group/carousel">
                            <button onclick="scrollCarousel('flowers-carousel', 'left')"
                                class="absolute left-0 top-1/2 -translate-y-1/2 -ml-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100 disabled:opacity-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <div id="flowers-carousel"
                                class="flex overflow-x-auto gap-4 scroll-smooth snap-x snap-mandatory no-scrollbar pb-4 -mx-1 px-1">
                                @foreach ($flowers as $flower)
                                    <div id="flower-{{ $flower->id }}" data-colors="{{ $flower->colors->pluck('id') }}"
                                        class="flex-shrink-0 w-[calc(50%-1rem)] sm:w-[calc(33.33%-1rem)] md:w-[calc(25%-1rem)] snap-start option-card group relative border rounded-2xl p-3 cursor-pointer hover:border-black transition-all duration-200 {{ $flower->stock_quantity !== null && $flower->stock_quantity <= 0 ? 'opacity-50 grayscale cursor-not-allowed' : '' }}"
                                        onclick="{{ $flower->stock_quantity === null || $flower->stock_quantity > 0 ? "selectElement('flower', \"$flower->name\", $flower->price_modifier, '$flower->id', " . ($flower->stock_quantity ?? 'null') . ')' : '' }}">
                                        <div
                                            class="relative aspect-[4/5] w-full overflow-hidden rounded-xl bg-gray-100 mb-3 group">
                                            @if ($flower->image_path)
                                                <img src="{{ asset($flower->image_path) }}" alt="{{ $flower->name }}"
                                                    class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end justify-center p-3">
                                                    <p
                                                        class="text-xs text-center text-white font-medium drop-shadow-md line-clamp-2">
                                                        {{ $flower->description ?? $flower->name }}
                                                    </p>
                                                </div>
                                            @else
                                                <div
                                                    class="h-full w-full flex items-center justify-center bg-gray-100 p-2 text-center">
                                                    <p class="text-xs text-center text-gray-500 italic">
                                                        {{ $flower->description ?? $flower->name }}</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="text-center">
                                            <p class="text-sm font-bold text-gray-900 truncate">{{ $flower->name }}</p>
                                            <p class="text-[10px] text-gray-500">Rp
                                                {{ number_format($flower->price_modifier, 0, ',', '.') }}</p>
                                            <div
                                                class="mt-1.5 inline-block px-2 py-0.5 rounded-full text-[9px] font-bold {{ $flower->stock_quantity <= 0 ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">
                                                Stok: {{ $flower->stock_quantity ?? '∞' }}
                                            </div>
                                        </div>
                                        <div id="ring-flower-{{ $flower->id }}"
                                            class="hidden absolute inset-0 border-2 border-black rounded-2xl pointer-events-none">
                                        </div>
                                        <div class="hidden absolute top-3 right-3 bg-black text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-lg"
                                            id="badge-flower-{{ $flower->id }}">
                                            Dipilih
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button onclick="scrollCarousel('flowers-carousel', 'right')"
                                class="absolute right-0 top-1/2 -translate-y-1/2 -mr-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Color -->
                    <div class="mb-10">
                        <div class="flex justify-between items-end mb-4">
                            <h3 class="text-sm font-medium text-gray-700">Warna Utama <span
                                    class="text-[10px] text-pink-500 font-bold ml-1">(Bisa Pilih Banyak)</span></h3>
                            <span id="color-selection-hint"
                                class="text-[10px] text-orange-500 font-bold hidden italic">*Beberapa warna tidak tersedia
                                untuk jenis bunga pilihan Anda</span>
                            <span class="text-[10px] text-gray-400 font-medium">*Tambahan biaya per tangkai</span>
                        </div>
                        <div class="relative group/carousel">
                            <button onclick="scrollCarousel('colors-carousel', 'left')"
                                class="absolute left-0 top-1/2 -translate-y-1/2 -ml-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100 disabled:opacity-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <div id="colors-carousel"
                                class="flex overflow-x-auto gap-3 scroll-smooth snap-x snap-mandatory no-scrollbar pb-4 -mx-1 px-1">
                                @php
                                    $colorsMap = [
                                        'Merah' => 'bg-red-500',
                                        'Biru' => 'bg-blue-500',
                                        'Pink' => 'bg-pink-300',
                                        'Putih' => 'bg-white border-gray-300 text-gray-900',
                                        'Hitam' => 'bg-gray-900 text-white',
                                        'Kuning' => 'bg-yellow-400',
                                        'Ungu' => 'bg-purple-500',
                                    ];
                                @endphp

                                @foreach ($colors as $color)
                                    <div id="color-{{ $color->id }}"
                                        class="flex-shrink-0 w-[calc(25%-0.75rem)] sm:w-[calc(20%-0.75rem)] md:w-[calc(14.28%-0.75rem)] snap-start option-card group relative border rounded-2xl p-3 cursor-pointer hover:border-black transition-all duration-200 flex flex-col items-center {{ $color->stock_quantity !== null && $color->stock_quantity <= 0 ? 'opacity-50 grayscale cursor-not-allowed' : '' }}"
                                        onclick="{{ $color->stock_quantity === null || $color->stock_quantity > 0 ? "selectElement('color', \"$color->name\", $color->price_modifier, '$color->id', " . ($color->stock_quantity ?? 'null') . ')' : '' }}">

                                        <div
                                            class="w-12 h-12 rounded-full shadow-sm mb-2 {{ $colorsMap[$color->name] ?? 'bg-gray-200' }} flex items-center justify-center transition-transform group-hover:scale-110">
                                            <svg id="check-color-{{ $color->id }}"
                                                class="hidden w-6 h-6 {{ $color->name == 'Putih' || $color->name == 'Kuning' ? 'text-gray-900' : 'text-white' }}"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>

                                        <div class="text-center">
                                            <p class="text-[11px] font-bold text-gray-900 truncate w-full">
                                                {{ $color->name }}</p>
                                            <p class="text-[10px] text-gray-500">+Rp
                                                {{ number_format($color->price_modifier, 0, ',', '.') }}</p>
                                            <p
                                                class="text-[9px] mt-1 {{ $color->stock_quantity < 10 ? 'text-red-500' : 'text-gray-400' }}">
                                                Stok: {{ $color->stock_quantity ?? '∞' }}</p>
                                        </div>

                                        <div id="ring-color-{{ $color->id }}"
                                            class="hidden absolute inset-0 border-2 border-black rounded-2xl pointer-events-none">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button onclick="scrollCarousel('colors-carousel', 'right')"
                                class="absolute right-0 top-1/2 -translate-y-1/2 -mr-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Size -->
                    <div class="mb-10">
                        <h3 class="text-sm font-medium text-gray-700 mb-4">Ukuran Buket</h3>
                        <div class="relative group/carousel">
                            <button onclick="scrollCarousel('sizes-carousel', 'left')"
                                class="absolute left-0 top-1/2 -translate-y-1/2 -ml-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100 disabled:opacity-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <div id="sizes-carousel"
                                class="flex overflow-x-auto gap-4 scroll-smooth snap-x snap-mandatory no-scrollbar pb-4 -mx-1 px-1">
                                @foreach ($sizes as $size)
                                    <div id="size-{{ $size->id }}"
                                        class="flex-shrink-0 w-[calc(60%-1rem)] sm:w-[calc(40%-1rem)] md:w-[calc(33.33%-1rem)] snap-start option-card group relative border rounded-2xl p-6 cursor-pointer hover:border-black transition-all duration-200 {{ $size->stock_quantity !== null && $size->stock_quantity <= 0 ? 'opacity-50 grayscale cursor-not-allowed' : '' }}"
                                        onclick="{{ $size->stock_quantity === null || $size->stock_quantity > 0 ? "selectElement('size', \"$size->name\", $size->price_modifier, '$size->id', " . ($size->stock_quantity ?? 'null') . ')' : '' }}">
                                        <div class="text-center">
                                            <div
                                                class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-black transition-colors">
                                                <svg class="w-7 h-7 text-gray-400 group-hover:text-white" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                                </svg>
                                            </div>
                                            <p class="text-lg font-bold text-gray-900">{{ $size->name }}</p>
                                            <p class="text-xs text-gray-500 mt-1 italic">{{ $size->description }}</p>
                                            <span
                                                class="mt-3 inline-block px-3 py-1 bg-gray-100 rounded-lg text-xs font-bold text-gray-600">
                                                {{ (int) $size->price_modifier }} Tangkai
                                            </span>
                                        </div>
                                        <div id="ring-size-{{ $size->id }}"
                                            class="hidden absolute inset-0 border-2 border-black rounded-2xl pointer-events-none">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button onclick="scrollCarousel('sizes-carousel', 'right')"
                                class="absolute right-0 top-1/2 -translate-y-1/2 -mr-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Paper -->
                    <div class="mb-10">
                        <h3 class="text-sm font-medium text-gray-700 mb-4">Kertas Cellophane</h3>
                        <div class="relative group/carousel">
                            <button onclick="scrollCarousel('papers-carousel', 'left')"
                                class="absolute left-0 top-1/2 -translate-y-1/2 -ml-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100 disabled:opacity-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <div id="papers-carousel"
                                class="flex overflow-x-auto gap-4 scroll-smooth snap-x snap-mandatory no-scrollbar pb-4 -mx-1 px-1">
                                @foreach ($papers as $paper)
                                    <div id="paper-{{ $paper->id }}"
                                        class="flex-shrink-0 w-[calc(50%-1rem)] sm:w-[calc(33.33%-1rem)] md:w-[calc(25%-1rem)] snap-start option-card group relative border rounded-2xl p-3 cursor-pointer hover:border-black transition-all duration-200 {{ $paper->stock_quantity !== null && $paper->stock_quantity <= 0 ? 'opacity-50 grayscale cursor-not-allowed' : '' }}"
                                        onclick="{{ $paper->stock_quantity === null || $paper->stock_quantity > 0 ? "selectElement('paper', \"$paper->name\", $paper->price_modifier, '$paper->id', " . ($paper->stock_quantity ?? 'null') . ')' : '' }}">
                                        <div
                                            class="relative aspect-[4/3] w-full overflow-hidden rounded-xl bg-gray-100 mb-3 group">
                                            @if ($paper->image_path)
                                                <img src="{{ asset($paper->image_path) }}" alt="{{ $paper->name }}"
                                                    class="h-full w-full object-cover object-center group-hover:scale-110 transition-transform duration-500">
                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end justify-center p-3">
                                                    <p class="text-xs text-center text-white font-medium drop-shadow-md">
                                                        {{ $paper->description ?? $paper->name }}
                                                    </p>
                                                </div>
                                            @else
                                                <div
                                                    class="h-full w-full flex items-center justify-center bg-gray-100 p-2 text-center">
                                                    <p class="text-xs text-gray-400 italic">
                                                        {{ $paper->description ?? 'Kertas ' . $paper->name }}</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="text-center">
                                            <p class="text-sm font-bold text-gray-900 truncate">{{ $paper->name }}</p>
                                            <p class="text-[10px] text-gray-500">+Rp
                                                {{ number_format($paper->price_modifier, 0, ',', '.') }}</p>
                                            <p
                                                class="text-[9px] mt-1 {{ $paper->stock_quantity < 10 ? 'text-red-500 font-bold' : 'text-gray-400' }}">
                                                Stok: {{ $paper->stock_quantity ?? '∞' }}</p>
                                        </div>
                                        <div id="ring-paper-{{ $paper->id }}"
                                            class="hidden absolute inset-0 border-2 border-black rounded-2xl pointer-events-none">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button onclick="scrollCarousel('papers-carousel', 'right')"
                                class="absolute right-0 top-1/2 -translate-y-1/2 -mr-4 z-10 w-8 h-8 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:bg-black hover:text-white transition-all opacity-0 group-hover/carousel:opacity-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preview (Right Column) -->
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-100 shadow-xl rounded-3xl p-8 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Preview Buket</h3>

                    <!-- Summary List -->
                    <div class="space-y-4 mb-8 text-sm">
                        <div class="flex justify-between items-center bg-gray-50/50 p-2 rounded-lg">
                            <span class="text-gray-400 text-[11px] font-bold uppercase tracking-wider">Item</span>
                            <span class="text-gray-400 text-[11px] font-bold uppercase tracking-wider">Pilihan</span>
                        </div>
                        <div class="flex justify-between px-2">
                            <span class="text-gray-500">Bunga</span>
                            <span class="font-bold text-gray-900" id="summary-flower">-</span>
                        </div>
                        <div class="flex justify-between px-2">
                            <span class="text-gray-500">Warna</span>
                            <span class="font-bold text-gray-900" id="summary-color">-</span>
                        </div>
                        <div class="flex justify-between px-2">
                            <span class="text-gray-500">Ukuran</span>
                            <span class="font-bold text-gray-900" id="summary-size">-</span>
                        </div>
                        <div class="flex justify-between px-2">
                            <span class="text-gray-500">Kertas</span>
                            <span class="font-bold text-gray-900" id="summary-paper">-</span>
                        </div>

                        <!-- Stock Status Info -->
                        <div id="stock-info" class="hidden mt-6 bg-blue-50 border border-blue-100 rounded-xl p-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-100 p-1.5 rounded-full text-blue-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] text-blue-400 font-bold uppercase tracking-widest leading-none">
                                        Limit Pemesanan</p>
                                    <p class="text-sm font-bold text-blue-700 mt-1">Maks. <span
                                            id="summary-available-stock">0</span> Buket</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Price and Button -->
                    <div class="border-t border-gray-100 pt-8">
                        <!-- Quantity Selector -->
                        <div
                            class="mb-6 flex items-center justify-between bg-gray-50 p-4 rounded-2xl border border-gray-100">
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Jumlah</span>
                            <div class="flex items-center gap-4">
                                <button type="button" onclick="changeQty(-1)"
                                    class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center hover:bg-black hover:text-white transition-all text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 12H4" />
                                    </svg>
                                </button>
                                <input type="number" id="qty-input" name="qty" value="1" min="1"
                                    oninput="validateManualQty(this)" onchange="validateManualQty(this)"
                                    class="w-12 text-center bg-transparent font-bold text-gray-900 border-none focus:ring-0 p-0">
                                <button type="button" onclick="changeQty(1)"
                                    class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center hover:bg-black hover:text-white transition-all text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-col mb-8">
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Total Biaya
                                Pesanan</span>
                            <div class="flex items-baseline gap-2">
                                <span class="text-3xl font-black text-gray-900" id="total-price">Rp 0</span>
                                <span class="text-[10px] text-gray-400 font-medium hidden" id="unit-price-label">(Rp <span
                                        id="unit-price-display">0</span> / unit)</span>
                            </div>
                        </div>

                        <form action="{{ route('checkout.index') }}" method="GET" id="custom-form"
                            onsubmit="return validateForm()">
                            <input type="hidden" name="type" value="custom">
                            <input type="hidden" name="custom_details" id="custom-details-input">
                            <input type="hidden" name="total_price" id="total-price-input">
                            <input type="hidden" name="quantity" id="final-qty-input" value="1">

                            <button type="submit" id="submit-btn"
                                class="w-full bg-black text-white rounded-2xl py-5 font-bold text-sm hover:bg-gray-800 transition-all shadow-xl shadow-black/10 disabled:bg-gray-200 disabled:cursor-not-allowed group">
                                <span class="flex items-center justify-center gap-2">
                                    <span>Lanjut ke Form Pesanan</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let state = {
            flowers: [], // Array of objects {id, name, price, stock}
            paper: null,
            paperPrice: 0,
            paperId: null,
            paperStock: 9999,
            colors: [], // Array of objects {id, name, price, stock}
            size: null,
            sizeMultiplier: 0,
            sizeId: null,
            qty: 1,
            unitPrice: 0
        };

        function getAvailableStock() {
            const multiplier = state.sizeMultiplier || 1;

            let minFlowerStock = Infinity;
            state.flowers.forEach(f => {
                const s = (f.stock === null || f.stock === undefined) ? Infinity : f.stock;
                minFlowerStock = Math.min(minFlowerStock, s);
            });

            let minColorStock = Infinity;
            state.colors.forEach(c => {
                const s = (c.stock === null || c.stock === undefined) ? Infinity : c.stock;
                minColorStock = Math.min(minColorStock, s);
            });

            const paperStock = (state.paperStock === null || state.paperStock === undefined) ? Infinity : state.paperStock;

            const maxFromFlowers = minFlowerStock === Infinity ? Infinity : Math.floor((minFlowerStock * state.flowers
                .length) / multiplier);
            const maxFromColors = minColorStock === Infinity ? Infinity : Math.floor((minColorStock * state.colors.length) /
                multiplier);

            return Math.min(maxFromFlowers, maxFromColors, paperStock);
        }

        function changeQty(delta) {
            const minStock = getAvailableStock();

            let nextQty = parseInt(state.qty) + delta;
            if (isNaN(nextQty) || nextQty < 1) nextQty = 1;

            if (state.flowers.length > 0 && state.colors.length > 0 && state.size && state.paper) {
                if (minStock !== Infinity && minStock > 0 && nextQty > minStock) {
                    alert('Maksimal pemesanan sesuai stok bahan dan ukuran adalah ' + minStock + ' buket.');
                    nextQty = minStock;
                } else if (minStock <= 0) {
                    nextQty = 1;
                }
            }

            state.qty = nextQty;
            document.getElementById('qty-input').value = nextQty;
            document.getElementById('final-qty-input').value = nextQty;
            updateSummary();
        }

        function validateManualQty(input) {
            const minStock = getAvailableStock();

            let val = parseInt(input.value);
            if (isNaN(val) || val < 1) val = 1;

            if (state.flowers.length > 0 && state.colors.length > 0 && state.size && state.paper) {
                if (minStock !== Infinity && minStock > 0 && val > minStock) {
                    alert('Maksimal pemesanan sesuai stok bahan dan ukuran adalah ' + minStock + ' buket.');
                    val = minStock;
                    input.value = val;
                } else if (minStock <= 0) {
                    val = 1;
                    input.value = 1;
                }
            }

            state.qty = val;
            document.getElementById('final-qty-input').value = val;
            updateSummary();
        }

        function selectElement(type, name, price, id, stock) {
            if (type === 'flower') {
                const index = state.flowers.findIndex(f => f.id === id);
                const el = document.getElementById('flower-' + id);
                const allowedColors = JSON.parse(el.dataset.colors || '[]');

                if (index > -1) {
                    state.flowers.splice(index, 1);
                    document.getElementById('ring-flower-' + id).classList.add('hidden');
                } else {
                    state.flowers.push({
                        id,
                        name,
                        price,
                        stock,
                        allowedColors
                    });
                    document.getElementById('ring-flower-' + id).classList.remove('hidden');
                }
                updateAvailableColors();
            } else if (type === 'color') {
                const index = state.colors.findIndex(c => c.id === id);
                if (index > -1) {
                    state.colors.splice(index, 1);
                    document.getElementById('check-color-' + id).classList.add('hidden');
                    document.getElementById('ring-color-' + id).classList.add('hidden');
                } else {
                    state.colors.push({
                        id,
                        name,
                        price,
                        stock
                    });
                    document.getElementById('check-color-' + id).classList.remove('hidden');
                    document.getElementById('ring-color-' + id).classList.remove('hidden');
                }
            } else if (type === 'paper') {
                state.paper = name;
                state.paperPrice = price;
                state.paperId = id;
                state.paperStock = stock;
                document.querySelectorAll('[id^="ring-paper-"]').forEach(el => el.classList.add('hidden'));
                document.getElementById('ring-paper-' + id).classList.remove('hidden');
            } else if (type === 'size') {
                state.size = name;
                state.sizeMultiplier = price;
                state.sizeId = id;
                document.querySelectorAll('[id^="ring-size-"]').forEach(el => el.classList.add('hidden'));
                document.getElementById('ring-size-' + id).classList.remove('hidden');
            }

            updateSummary();
        }

        function updateAvailableColors() {
            if (state.flowers.length === 0) {
                // Show all colors if no flower selected? Or hide all? 
                // Let's show all but maybe with a hint to pick flower first.
                document.querySelectorAll('[id^="color-"]').forEach(el => el.classList.remove('hidden', 'opacity-30',
                    'pointer-events-none'));
                document.getElementById('color-selection-hint').classList.add('hidden');
                return;
            }

            // Union of allowed colors from all selected flowers
            let allowedColorIds = new Set();
            state.flowers.forEach(f => {
                f.allowedColors.forEach(id => allowedColorIds.add(parseInt(id)));
            });

            let anyHidden = false;
            let removedAny = false;

            document.querySelectorAll('[id^="color-"]').forEach(el => {
                const colorId = parseInt(el.id.replace('color-', ''));
                if (allowedColorIds.has(colorId)) {
                    el.classList.remove('hidden', 'opacity-30', 'pointer-events-none');
                } else {
                    el.classList.add('opacity-30', 'pointer-events-none');
                    anyHidden = true;

                    // If this color was selected, deselect it
                    const index = state.colors.findIndex(c => parseInt(c.id) === colorId);
                    if (index > -1) {
                        state.colors.splice(index, 1);
                        document.getElementById('check-color-' + colorId).classList.add('hidden');
                        document.getElementById('ring-color-' + colorId).classList.add('hidden');
                        removedAny = true;
                    }
                }
            });

            if (anyHidden) {
                document.getElementById('color-selection-hint').classList.remove('hidden');
            } else {
                document.getElementById('color-selection-hint').classList.add('hidden');
            }

            if (removedAny) {
                updateSummary();
            }
        }

        function updateSummary() {
            // Update Text Summary
            const flowerText = state.flowers.length > 0 ? state.flowers.map(f => f.name).join(' & ') : '-';
            const colorText = state.colors.length > 0 ? state.colors.map(c => c.name).join(', ') : '-';

            document.getElementById('summary-flower').innerText = flowerText;
            document.getElementById('summary-color').innerText = colorText;
            if (state.paper) document.getElementById('summary-paper').innerText = state.paper;
            if (state.size) document.getElementById('summary-size').innerText = state.size;

            // Price Calculation: ((AvgFlower + AvgColor) * Multiplier) + Paper
            let avgFlowerPrice = state.flowers.length > 0 ?
                state.flowers.reduce((sum, f) => sum + f.price, 0) / state.flowers.length :
                0;
            let avgColorPrice = state.colors.length > 0 ?
                state.colors.reduce((sum, c) => sum + c.price, 0) / state.colors.length :
                0;

            let unitPrice = 0;
            if (state.flowers.length > 0 && state.size) {
                unitPrice = ((avgFlowerPrice + avgColorPrice) * state.sizeMultiplier) + state.paperPrice;
            }

            state.unitPrice = unitPrice;
            let total = unitPrice * state.qty;
            document.getElementById('total-price').innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');

            if (state.qty > 1) {
                document.getElementById('unit-price-label').classList.remove('hidden');
                document.getElementById('unit-price-display').innerText = Math.round(unitPrice).toLocaleString('id-ID');
            } else {
                document.getElementById('unit-price-label').classList.add('hidden');
            }

            // Stock Calculation
            const minStock = getAvailableStock();

            const stockInfo = document.getElementById('stock-info');

            if (state.flowers.length > 0 && state.colors.length > 0 && state.paper && state.size) {
                stockInfo.classList.remove('hidden');
                document.getElementById('summary-available-stock').innerText = minStock === Infinity ? '∞' : minStock;

                if (state.qty > minStock && minStock > 0) {
                    state.qty = minStock;
                    document.getElementById('qty-input').value = minStock;
                    document.getElementById('final-qty-input').value = minStock;
                    total = unitPrice * minStock;
                    document.getElementById('total-price').innerText = 'Rp ' + Math.round(total).toLocaleString('id-ID');
                } else if (minStock <= 0) {
                    state.qty = 1;
                    document.getElementById('qty-input').value = 1;
                    document.getElementById('final-qty-input').value = 1;
                    total = 0;
                    document.getElementById('total-price').innerText = 'Rp 0';
                }

                if (minStock <= 0) {
                    document.getElementById('submit-btn').disabled = true;
                    document.getElementById('submit-btn').innerText = 'Stok Material Habis';
                } else {
                    document.getElementById('submit-btn').disabled = false;
                    document.getElementById('submit-btn').innerHTML = '<span>Lanjut ke Form Pesanan</span>';
                }
            } else {
                stockInfo.classList.add('hidden');
            }

            document.getElementById('total-price-input').value = Math.round(total);

            let details = {
                flower: flowerText,
                flower_ids: state.flowers.map(f => f.id),
                paper: state.paper,
                paper_id: state.paperId,
                color: colorText,
                color_ids: state.colors.map(c => c.id),
                size: state.size,
                size_id: state.sizeId,
                multiplier: state.sizeMultiplier,
                stock_available: minStock,
                unit_price: unitPrice
            };
            document.getElementById('custom-details-input').value = JSON.stringify(details);

        }

        function validateForm() {
            if (state.flowers.length === 0 || !state.paper || state.colors.length === 0 || !state.size) {
                alert(
                    'Mohon lengkapi semua pilihan kustomisasi (Minimal 1 Bunga, 1 Warna, Ukuran, Kertas) sebelum melanjutkan.'
                );
                return false;
            }

            const multiplier = state.sizeMultiplier || 1;
            let minFlowerStock = Infinity;
            state.flowers.forEach(f => minFlowerStock = Math.min(minFlowerStock, f.stock));

            let minColorStock = Infinity;
            state.colors.forEach(c => minColorStock = Math.min(minColorStock, c.stock));

            const maxFromFlowers = Math.floor((minFlowerStock * state.flowers.length) / multiplier);
            const maxFromColors = Math.floor((minColorStock * state.colors.length) / multiplier);
            const minStock = Math.min(maxFromFlowers, maxFromColors, state.paperStock);

            if (minStock <= 0) {
                alert('Maaf, salah satu bahan pilihan Anda saat ini sedang kehabisan stok untuk ukuran yang dipilih.');
                return false;
            }

            return true;
        }

        function scrollCarousel(id, direction) {
            const container = document.getElementById(id);
            const scrollAmount = container.clientWidth * 0.75;
            if (direction === 'left') {
                container.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            } else {
                container.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endsection
