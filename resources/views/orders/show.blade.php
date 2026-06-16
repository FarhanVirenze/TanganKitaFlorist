@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back Button -->
            <a href="{{ route('orders.status', $order) }}"
                class="flex items-center text-sm text-gray-500 hover:text-gray-900 mb-6">
                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>

            <!-- Header -->
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Detail Pemesanan</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $order->order_number }}</p>
                </div>
                <a href="{{ route('orders.invoice', $order) }}"
                    class="flex items-center gap-2 bg-pink-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-pink-700 transition-colors shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Lihat Invoice
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Main Detail -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- User Info -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Pemesanan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 text-sm">
                            <div>
                                <p class="text-gray-500">Nama</p>
                                <p class="font-medium text-gray-900">{{ $order->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Email</p>
                                <p class="font-medium text-gray-900">{{ $order->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">No. Telepon</p>
                                <p class="font-medium text-gray-900">{{ $order->user->phone ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Tanggal Pemesanan</p>
                                <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Deadline Pemesanan</p>
                                <p class="font-medium text-pink-600">
                                    @if ($order->type === 'ready_made')
                                        @if ($order->pickup_date && $order->pickup_date->isToday())
                                            Hari Ini ({{ $order->created_at->format('H:i') }} WIB)
                                        @elseif($order->pickup_date)
                                            {{ $order->pickup_date->format('d M Y') }}
                                            ({{ $order->created_at->format('H:i') }} WIB)
                                        @else
                                            Segera
                                        @endif
                                    @else
                                        @if ($order->pickup_date)
                                            {{ $order->pickup_date->subDay()->format('d M Y') }}
                                            ({{ $order->created_at->format('H:i') }} WIB)
                                        @else
                                            -
                                        @endif
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-500">Pickup Pemesanan</p>
                                <p class="font-medium text-gray-900">
                                    @if ($order->pickup_date)
                                        {{ $order->pickup_date->format('d M Y') }}
                                        ({{ $order->created_at->format('H:i') }} WIB)
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Product Detail -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">
                            @if ($order->type == 'ready_made' && $order->orderItems->first()?->product)
                                {{ $order->orderItems->first()->product->name }}
                            @else
                                {{ $order->type == 'ready_made' ? 'Ready-Made Bouquet' : 'Custom Bouquet' }}
                            @endif
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">Informasi lengkap tentang bouquet pesanan Anda</p>

                        <div class="flex flex-col md:flex-row gap-6">
                            <!-- Image -->
                            <div
                                class="w-full md:w-1/3 aspect-w-1 aspect-h-1 bg-gray-200 rounded-lg overflow-hidden relative">
                                <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                                    <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                @if ($order->orderItems->first() && $order->orderItems->first()->product)
                                    <img src="{{ asset($order->orderItems->first()->product->image_path) }}"
                                        class="object-center object-cover w-full h-full" alt="Product Image">
                                @endif
                            </div>

                            <!-- Attributes -->
                            <div class="flex-1">
                                <div class="space-y-3">
                                    <div class="flex justify-between py-2 border-b border-gray-100">
                                        <span class="text-gray-500 text-sm">Tipe Pesanan</span>
                                        <span class="font-medium text-gray-900 text-sm text-right">
                                            {{ $order->type == 'ready_made' ? 'Ready-Made' : 'Custom' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between py-2 border-b border-gray-100">
                                        <span class="text-gray-500 text-sm">Jumlah Pesanan</span>
                                        <span class="font-bold text-gray-900 text-sm text-right">
                                            {{ $order->orderItems->sum('quantity') }} unit
                                        </span>
                                    </div>
                                    @if ($order->type == 'ready_made' && $order->orderItems->first()?->product)
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Nama Produk</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right font-bold">{{ $order->orderItems->first()->product->name }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Bunga Utama</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right">{{ $order->orderItems->first()->product->flower_type }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Warna Utama</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right">{{ $order->orderItems->first()->product->color }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Tema</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right">{{ ucfirst($order->orderItems->first()->product->theme) }}</span>
                                        </div>
                                    @elseif($order->type == 'custom' && $order->orderItems->first()?->custom_details)
                                        @php
                                            $details = json_decode($order->orderItems->first()->custom_details, true);
                                        @endphp
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Bunga Utama</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right">{{ $details['flower'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Warna Utama</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right">{{ $details['color'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Ukuran</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right">{{ $details['size'] ?? '-' }}</span>
                                        </div>
                                        <div class="flex justify-between py-2 border-b border-gray-100">
                                            <span class="text-gray-500 text-sm">Kertas</span>
                                            <span
                                                class="font-medium text-gray-900 text-sm text-right">{{ $details['paper'] ?? '-' }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">Timeline Pemesanan</h3>
                        <div class="flow-root">
                            <ul class="-mb-8">
                                @php
                                    $steps = [
                                        'pending' => ['title' => 'Pending', 'desc' => 'Menunggu konfirmasi pembayaran'],
                                        'processing' => [
                                            'title' => 'Processing',
                                            'desc' => 'Bouquet sedang dibuat oleh tim kami',
                                        ],
                                        'ready_to_pickup' => [
                                            'title' => 'Ready to PickUp',
                                            'desc' => 'Siap untuk diambil atau dikirim',
                                        ],
                                        'completed' => ['title' => 'Completed', 'desc' => 'Pesanan telah selesai'],
                                    ];
                                    $statusOrder = ['pending', 'processing', 'ready_to_pickup', 'completed'];
                                    $customerStatusIndex = array_search($order->status, $statusOrder);
                                @endphp

                                @foreach ($statusOrder as $index => $statusKey)
                                    <li>
                                        <div class="relative pb-8">
                                            @if (!$loop->last)
                                                <span
                                                    class="absolute top-4 left-4 -ml-px h-full w-0.5 {{ $index < $customerStatusIndex ? 'bg-black' : 'bg-gray-200' }}"
                                                    aria-hidden="true"></span>
                                            @endif
                                            <div class="relative flex space-x-3">
                                                <div>
                                                    <span
                                                        class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white {{ $index <= $customerStatusIndex ? 'bg-black' : 'bg-gray-200' }}">
                                                        @if ($index <= $customerStatusIndex)
                                                            <svg class="h-5 w-5 text-white" viewBox="0 0 20 20"
                                                                fill="currentColor">
                                                                <path fill-rule="evenodd"
                                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                                    <div>
                                                        <p class="text-sm font-medium text-gray-900">
                                                            {{ $steps[$statusKey]['title'] }}</p>
                                                        <p class="text-sm text-gray-500">{{ $steps[$statusKey]['desc'] }}
                                                        </p>
                                                    </div>
                                                    <div class="text-right text-sm whitespace-nowrap text-gray-500">
                                                        @if ($index == 0)
                                                            <time>{{ $order->created_at->format('d M, H:i') }}</time>
                                                        @elseif($index <= $customerStatusIndex && $statusKey == $order->status)
                                                            <time>{{ $order->updated_at->format('d M, H:i') }}</time>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>


                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        <button
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none ring-2 ring-offset-2 ring-gray-900">
                            Hubungi Toko
                        </button>
                    </div>
                </div>

                <!-- Right Column: Summary & Payment -->
                <div class="space-y-6">
                    <!-- Payment Status -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Status Pembayaran</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500">Metode Pembayaran</p>
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $order->payment_method ?? 'Transfer Bank BCA' }}</p>
                            </div>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full border border-black text-xs font-medium text-black">
                                Lunas
                            </span>
                        </div>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Rincian Harga</h3>
                        <dl class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-500">Harga
                                    {{ $order->type == 'ready_made' ? 'Ready-Made' : 'Custom' }} Bouquet</dt>
                                <dd class="font-medium text-gray-900">Rp
                                    {{ number_format($order->total_price + $order->discount_amount - 2500, 0, ',', '.') }}
                                </dd>
                            </div>
                            @if ($order->discount_amount > 0)
                                <div class="flex justify-between text-pink-600 font-bold">
                                    <dt>Diskon Pembelian Pertama</dt>
                                    <dd>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between pb-3 border-b border-gray-200">
                                <dt class="text-gray-500">Biaya Admin</dt>
                                <dd class="font-medium text-gray-900">Rp 2.500</dd>
                            </div>
                            <div class="flex justify-between pt-3">
                                <dt class="text-base font-bold text-gray-900">Total Pembayaran</dt>
                                <dd class="text-base font-bold text-gray-900">Rp
                                    {{ number_format($order->total_price, 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Lokasi Toko -->
                    <div class="bg-white shadow-sm rounded-lg p-6 overflow-hidden">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Lokasi Toko</h3>
                        <div class="rounded-xl overflow-hidden h-48 mb-4 border border-gray-100 shadow-inner relative z-0">
                            <div id="leaflet-map" class="w-full h-full"></div>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-pink-500 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <div class="text-sm">
                                <p class="font-bold text-gray-900">TanganKita Florist</p>
                                <p class="text-gray-500 leading-relaxed">Area Universitas Muhammadiyah
                                    Yogyakarta<br>Kasihan, Bantul, DIY</p>
                            </div>
                        </div>
                    </div>


                    <!-- Notes -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Catatan</h3>
                        <p class="text-sm text-gray-500">{{ $order->notes ?? 'Tidak ada catatan.' }}</p>
                    </div>

                    <!-- Card Message -->
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Isi Ucapan Kartu</h3>
                        <p class="text-sm text-gray-500 italic">"{{ $order->card_message ?? '-' }}"</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('styles')
        <!-- Leaflet CSS -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    @endpush

    @push('scripts')
        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const lat = -7.8115;
                const lng = 110.3235;

                const map = L.map('leaflet-map').setView([lat, lng], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);

                const pinkIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: `<div style="background: linear-gradient(135deg, #F7D1D1, #4A5D3F); width: 24px; height: 24px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 2px solid white; box-shadow: 0 2px 10px rgba(74, 93, 63, 0.4);"></div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 24],
                    popupAnchor: [0, -24]
                });

                L.marker([lat, lng], {
                    icon: pinkIcon
                }).addTo(map).bindPopup(`
                <div style="text-align: center; padding: 2px;">
                    <strong style="font-size: 12px; color: #4A5D3F;">🌸 TanganKita Florist</strong>
                </div>
            `);
            });
        </script>
    @endpush
@endsection
