@extends('layouts.florist')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')
    <div class="space-y-10">
        <!-- Header area -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-4">
                    <a href="{{ $order->type == 'custom' ? route('florist.orders.custom') : route('florist.orders.ready_made') }}"
                        class="w-10 h-10 bg-white border border-gray-100 rounded-xl flex shrink-0 items-center justify-center text-gray-400 hover:text-gray-900 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 break-all md:break-normal">Detail Pesanan
                        {{ $order->order_number }}</h2>
                </div>
                <p class="text-gray-400 text-xs md:text-sm font-bold ml-14 uppercase tracking-tight">Diposting pada
                    {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <a href="{{ route('orders.invoice', $order) }}"
                    class="px-6 md:px-8 py-4 bg-white text-gray-400 text-[11px] font-bold rounded-2xl border border-gray-100 hover:text-gray-900 transition-all flex items-center justify-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Lihat Invoice</span>
                </a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="w-full sm:w-auto px-8 md:px-10 py-4 bg-gray-900 text-white text-[11px] font-bold rounded-2xl shadow-lg hover:bg-black transition-all flex items-center justify-center gap-3">
                        Ubah Status
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute right-0 mt-3 w-64 bg-white rounded-[32px] shadow-2xl border border-gray-50 z-20 p-2 overflow-hidden">
                        <form action="{{ route('florist.orders.update-status', $order) }}" method="POST">
                            @csrf
                            <button name="status" value="processing"
                                class="w-full text-left px-6 py-4 text-[11px] font-bold text-gray-500 hover:text-gray-900 hover:bg-gray-50 rounded-2xl transition-all">Processing</button>
                            <button name="status" value="ready_to_pickup"
                                class="w-full text-left px-6 py-4 text-[11px] font-bold text-gray-500 hover:text-gray-900 hover:bg-gray-50 rounded-2xl transition-all">Ready
                                to Pick Up</button>
                            <button name="status" value="completed"
                                class="w-full text-left px-6 py-4 text-[11px] font-bold text-gray-500 hover:text-gray-900 hover:bg-gray-50 rounded-2xl transition-all">Completed</button>
                            <div class="h-px bg-gray-50 my-1 mx-2"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Main Detail Column -->
            <div class="lg:col-span-2 space-y-10">
                <!-- Order Status Card -->
                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm p-6 md:p-10">
                    <h3 class="text-xl font-extrabold text-gray-900 mb-8 uppercase tracking-widest">Status Pengerjaan</h3>

                    <div class="relative">
                        <!-- Progress Line -->
                        <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-100"></div>

                        <div class="space-y-10">
                            <!-- Pending -->
                            <div class="relative pl-16">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-2xl {{ $order->status != 'unpaid' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center z-10 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-gray-900">Pembayaran Terkonfirmasi</p>
                                    <p class="text-[11px] text-gray-400 font-bold mt-1 uppercase tracking-widest">
                                        {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                                </div>
                            </div>

                            <!-- Processing -->
                            <div class="relative pl-16">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-2xl {{ $order->processing_at ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center z-10 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-extrabold {{ $order->processing_at ? 'text-gray-900' : 'text-gray-300' }}">
                                        Sedang Diproses</p>
                                    @if ($order->processing_at)
                                        <p class="text-[11px] text-gray-400 font-bold mt-1 uppercase tracking-widest">
                                            {{ $order->processing_at->format('d M Y, H:i') }} WIB</p>
                                    @else
                                        <p class="text-[11px] text-gray-300 font-bold mt-1 uppercase tracking-widest">Belum
                                            dimulai</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Ready -->
                            <div class="relative pl-16">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-2xl {{ $order->ready_at ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center z-10 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-extrabold {{ $order->ready_at ? 'text-gray-900' : 'text-gray-300' }}">
                                        Siap Diambil</p>
                                    @if ($order->ready_at)
                                        <p class="text-[11px] text-gray-400 font-bold mt-1 uppercase tracking-widest">
                                            {{ $order->ready_at->format('d M Y, H:i') }} WIB</p>
                                    @else
                                        <p class="text-[11px] text-gray-300 font-bold mt-1 uppercase tracking-widest">
                                            Menunggu penyelesaian</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Completed -->
                            <div class="relative pl-16">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-2xl {{ $order->completed_at ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-400' }} flex items-center justify-center z-10 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-extrabold {{ $order->completed_at ? 'text-gray-900' : 'text-gray-300' }}">
                                        Pesanan Selesai</p>
                                    @if ($order->completed_at)
                                        <p class="text-[11px] text-gray-400 font-bold mt-1 uppercase tracking-widest">
                                            {{ $order->completed_at->format('d M Y, H:i') }} WIB</p>
                                    @else
                                        <p class="text-[11px] text-gray-300 font-bold mt-1 uppercase tracking-widest">
                                            Menunggu pengambilan</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Details Card -->
                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm p-10">
                    <h3 class="text-xl font-extrabold text-gray-900 mb-8">Detail Produk</h3>

                    <div class="space-y-10">
                        @foreach ($order->orderItems as $item)
                            <div class="flex flex-col md:flex-row gap-10">
                                @if ($order->type !== 'custom')
                                    <div
                                        class="w-full md:w-60 h-60 bg-gray-50 rounded-[32px] overflow-hidden border border-gray-100 flex items-center justify-center p-4">
                                        @if ($item->product && $item->product->image_path)
                                            <img src="{{ asset($item->product->image_path) }}"
                                                class="w-full h-full object-cover rounded-2xl">
                                        @else
                                            <svg class="w-20 h-20 text-gray-100" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </div>
                                @endif

                                <div class="flex-1 space-y-8">
                                    <div>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Nama
                                            Produk:</p>
                                        <div class="flex items-center gap-3">
                                            <h4 class="text-2xl font-extrabold text-gray-900">
                                                {{ $item->product->name ?? 'Custom Bouquet' }}</h4>
                                            @if ($item->product && $item->product->theme)
                                                <span
                                                    class="text-[10px] bg-pink-50 text-pink-500 px-3 py-1 rounded-full font-bold uppercase">{{ $item->product->theme }}</span>
                                            @endif
                                        </div>
                                        <p class="text-sm font-bold text-gray-400 mt-1">
                                            {{ $order->type == 'custom' ? 'Custom Design' : 'Ready-Made' }} —
                                            x{{ $item->quantity }}</p>
                                    </div>

                                    @if ($order->type == 'custom' && $item->custom_details)
                                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                                            @foreach (['flower' => 'Jenis Bunga', 'color' => 'Warna Bunga', 'paper' => 'Kertas Cellophane', 'size' => 'Ukuran'] as $key => $label)
                                                @php
                                                    $stock = $detailedStock[$key] ?? null;
                                                @endphp
                                                <div
                                                    class="bg-gray-50 rounded-2xl p-4 border border-gray-50 hover:border-gray-100 transition-all shadow-sm">
                                                    <p
                                                        class="text-[9px] text-gray-300 font-bold uppercase tracking-widest mb-1">
                                                        {{ $label }}:</p>
                                                    <div class="flex items-center justify-between">
                                                        <p class="text-[11px] font-extrabold text-gray-900 leading-tight">
                                                            {{ $stock['name'] ?? '-' }}
                                                        </p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif($order->type == 'ready_made' && $item->product)
                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-y-6 gap-x-10">
                                            <div>
                                                <p
                                                    class="text-[10px] text-gray-300 font-bold uppercase tracking-widest mb-1">
                                                    Jenis Bunga:</p>
                                                <p class="text-xs font-extrabold text-gray-900">
                                                    {{ $item->product->flower_type ?? '-' }}</p>
                                            </div>
                                            <div>
                                                <p
                                                    class="text-[10px] text-gray-300 font-bold uppercase tracking-widest mb-1">
                                                    Warna Bunga:</p>
                                                <p class="text-xs font-extrabold text-gray-900">
                                                    {{ $item->product->color ?? '-' }}</p>
                                            </div>
                                            <div>
                                                <p
                                                    class="text-[10px] text-gray-300 font-bold uppercase tracking-widest mb-1">
                                                    Kertas Cellophane:</p>
                                                <p class="text-xs font-extrabold text-gray-900">
                                                    {{ $item->product->paper_type ?? '-' }}</p>
                                            </div>
                                            <div>
                                                <p
                                                    class="text-[10px] text-gray-300 font-bold uppercase tracking-widest mb-1">
                                                    Ukuran:</p>
                                                <p class="text-xs font-extrabold text-gray-900">
                                                    {{ $item->product->size ?? 'Medium' }}</p>
                                            </div>
                                            <div>
                                                <p
                                                    class="text-[10px] text-gray-300 font-bold uppercase tracking-widest mb-1">
                                                    Stock Tersedia:</p>
                                                <p class="text-xs font-extrabold text-gray-900">
                                                    {{ $item->product->stock_quantity ?? '0' }} Bouquet</p>
                                            </div>
                                        </div>
                                    @endif

                                    <div
                                        class="p-6 bg-gray-50 rounded-3xl border border-gray-50 flex items-center justify-between">
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">
                                                Harga Satuan:</p>
                                            <p class="text-lg font-extrabold text-gray-900">Rp
                                                {{ number_format($item->price / $item->quantity, 0, ',', '.') }}</p>
                                        </div>
                                        <div>
                                            <p
                                                class="text-[10px] text-gray-400 font-bold text-right uppercase tracking-widest mb-1">
                                                Total:</p>
                                            <p class="text-lg font-extrabold text-gray-900 text-right">Rp
                                                {{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Sales Summary Card (Newly Added for Discount Visibility) -->
                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm p-10">
                    <h3 class="text-xl font-extrabold text-gray-900 mb-8">Rincian Harga</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-sm font-bold text-gray-500">
                            <span>Total Harga Produk</span>
                            <span>Rp {{ number_format($order->total_price + $order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="flex justify-between items-center text-sm font-bold text-pink-500">
                                <span>Diskon Pembelian Pertama</span>
                                <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="h-px bg-gray-100 my-2"></div>
                        <div class="flex justify-between items-center text-lg font-extrabold text-gray-900">
                            <span>Total Penjualan (Net)</span>
                            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Stock Summary Card -->
                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm p-10 overflow-hidden relative">
                    <h3 class="text-xl font-extrabold text-gray-900 mb-8">
                        Status Stok Bahan
                    </h3>
                    <div
                        class="flex items-center gap-4 p-6 {{ $stockStatus == 'Tersedia' ? 'bg-green-50 border-green-100' : ($stockStatus == 'Terbatas' ? 'bg-yellow-50 border-yellow-100' : 'bg-red-50 border-red-100') }} rounded-3xl border mb-8">
                        <div
                            class="w-12 h-12 {{ $stockStatus == 'Tersedia' ? 'bg-green-500' : ($stockStatus == 'Terbatas' ? 'bg-yellow-500' : 'bg-red-500') }} rounded-2xl flex items-center justify-center text-white shadow-lg">
                            @if ($stockStatus == 'Tersedia')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            @elseif($stockStatus == 'Terbatas')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-lg font-extrabold text-gray-900">Stok {{ $stockStatus }}</p>
                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Analisis
                                Ketersediaan Material</p>
                        </div>
                    </div>

                    <div class="space-y-4 max-h-[200px] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach ($stockSummary as $item)
                            <div
                                class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-50">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 flex items-center justify-center">
                                        @if ($item['image'])
                                            <img src="{{ asset($item['image']) }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-[10px] font-bold text-gray-400 uppercase">
                                                {{ substr($item['name'], 0, 1) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <p
                                            class="text-[9px] text-gray-400 font-bold uppercase tracking-widest leading-none mb-1">
                                            {{ $item['type'] }}</p>
                                        <p class="text-xs font-extrabold text-gray-900">{{ $item['name'] }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] font-extrabold text-gray-900">{{ $item['stock'] ?? 0 }} Unit</p>
                                    <div class="flex items-center gap-1.5 justify-end">
                                        <div
                                            class="w-1.5 h-1.5 rounded-full {{ $item['status'] == 'Tersedia' ? 'bg-green-500' : ($item['status'] == 'Terbatas' ? 'bg-yellow-500' : 'bg-red-500') }}">
                                        </div>
                                        <span
                                            class="text-[9px] font-bold uppercase tracking-tighter {{ $item['status'] == 'Tersedia' ? 'text-green-500' : ($item['status'] == 'Terbatas' ? 'text-yellow-600' : 'text-red-500') }}">
                                            {{ $item['status'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Side Info Column -->
            <div class="lg:col-span-1 space-y-10">
                <!-- Customer Info Card -->
                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm p-10">
                    <h3 class="text-xl font-extrabold text-gray-900 mb-8">Pelanggan</h3>

                    <div class="space-y-8">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-14 h-14 bg-gray-100 rounded-2xl flex items-center justify-center font-bold text-gray-400 text-xl uppercase italic">
                                {{ substr($order->user->name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-sm font-extrabold text-gray-900 leading-none">{{ $order->user->name }}
                                </h4>
                                <p class="text-[11px] text-gray-400 font-bold mt-1 uppercase tracking-widest">Customer ID:
                                    #CUST-{{ $order->user->id }}</p>
                            </div>
                        </div>

                        <div class="h-px bg-gray-50"></div>

                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 00-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-0.5">Email:
                                    </p>
                                    <p class="text-xs font-bold text-gray-900">{{ $order->user->email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-0.5">
                                        Telepon:</p>
                                    <p class="text-xs font-bold text-gray-900">{{ $order->user->phone ?: '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="h-px bg-gray-50"></div>

                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->user->phone) }}" target="_blank"
                            class="w-full flex items-center justify-center gap-3 bg-green-500 text-white font-bold py-4 rounded-2xl hover:bg-green-600 transition-all shadow-md">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.67-1.612-.916-2.207-.242-.579-.487-.5-.67-.509-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>

                <!-- Schedule Card -->
                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm p-10 overflow-hidden relative">
                    <div class="absolute top-0 right-0 p-8 text-gray-50 opacity-10">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-extrabold text-gray-900 mb-8 relative z-10">Jadwal Pickup</h3>

                    <div class="space-y-8 relative z-10">
                        <div class="p-6 bg-gray-50 rounded-3xl border border-gray-50">
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Target Tanggal:
                            </p>
                            <p class="text-xl font-extrabold text-gray-900">
                                {{ $order->pickup_date ? $order->pickup_date->format('d M Y') : 'Segera' }}</p>

                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-6 mb-1">Estimasi
                                Jam:</p>
                            <p class="text-xl font-extrabold text-gray-900">{{ $order->created_at->format('H:i') }} WIB
                            </p>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-yellow-50 rounded-2xl border border-yellow-100/50">
                            <svg class="w-5 h-5 text-yellow-500 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <p class="text-[11px] font-bold text-yellow-700 leading-normal">Harap selesaikan pembuatan
                                buket minimal 2 jam sebelum waktu pickup.</p>
                        </div>
                    </div>
                </div>

                <!-- Notes & Message Card -->
                <div
                    class="bg-gray-900 rounded-[40px] p-10 text-white shadow-xl min-h-[420px] flex flex-col justify-between">
                    <div class="space-y-10">
                        <div>
                            <h5 class="text-[10px] text-white/40 font-bold uppercase tracking-widest mb-4">Catatan Pesanan:
                            </h5>
                            <p class="text-sm font-bold leading-relaxed text-white/80">
                                {{ $order->notes ?: 'Tidak ada catatan khusus untuk pesanan ini.' }}
                            </p>
                        </div>
                        <div class="relative">
                            <h5 class="text-[10px] text-white/40 font-bold uppercase tracking-widest mb-4">Isi Ucapan
                                Kartu:</h5>
                            <p class="text-lg font-extrabold italic leading-relaxed">
                                {{ $order->card_message ?: 'Tanpa pesan ucapan.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }
    </style>
@endsection
