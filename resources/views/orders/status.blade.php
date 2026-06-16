@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Back Button -->
            <a href="{{ route('orders.index') }}" class="flex items-center text-sm text-gray-500 hover:text-gray-900 mb-6">
                <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>

            <!-- Header -->
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        @if ($order->type === 'ready_made')
                            {{ $order->orderItems->first()->product->name ?? 'Status Pemesanan' }}
                        @else
                            Status Pemesanan Custom
                        @endif
                    </h1>
                    <div class="flex items-center mt-1 space-x-2">
                        <span class="text-sm text-gray-500">{{ $order->order_number }}</span>
                        @php
                            $statusColors = [
                                'pending' => 'bg-amber-100 text-amber-700',
                                'processing' => 'bg-blue-100 text-blue-700',
                                'ready_to_pickup' => 'bg-baby-pink-100 text-baby-pink-700',
                                'completed' => 'bg-moss-100 text-moss-700',
                            ];
                            $colorClass = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">Total Pesanan
                        ({{ $order->orderItems->sum('quantity') }} unit)</p>
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Informasi Pemesan Card -->
            <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
                <h2 class="text-base font-bold text-gray-900 mb-4">Informasi Pemesan</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-500 text-xs">Nama Pemesan</p>
                        <p class="font-medium text-gray-900">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs">Email</p>
                        <p class="font-medium text-gray-900">{{ $order->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs">No Telepon</p>
                        <p class="font-medium text-gray-900">{{ $order->user->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs">Tanggal Pemesanan</p>
                        <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs">Deadline Pemesanan</p>
                        <p class="font-medium text-pink-600">
                            @if ($order->type === 'ready_made')
                                @if ($order->pickup_date && $order->pickup_date->isToday())
                                    Hari Ini ({{ $order->created_at->format('H:i') }} WIB)
                                @elseif($order->pickup_date)
                                    {{ $order->pickup_date->format('d M Y') }} ({{ $order->created_at->format('H:i') }}
                                    WIB)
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
                        <p class="text-gray-500 text-xs">Pickup Pemesanan</p>
                        <p class="font-medium text-gray-900">
                            @if ($order->pickup_date)
                                {{ $order->pickup_date->format('d M Y') }} ({{ $order->created_at->format('H:i') }} WIB)
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Timeline Pemesanan Card -->
            <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
                <h2 class="text-base font-bold text-gray-900 mb-4">Timeline Pemesanan</h2>
                <div class="flow-root">
                    <ul class="-mb-8">
                        @php
                            $steps = [
                                'pending' => ['title' => 'Pending', 'desc' => 'Menunggu konfirmasi pembayaran'],
                                'processing' => [
                                    'title' => 'Processing',
                                    'desc' => 'Bouquet sedang dibuat oleh tim kami',
                                ],
                                'ready_to_pickup' => ['title' => 'Ready', 'desc' => 'Siap untuk diambil atau dikirim'],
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
                                                    <svg class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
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
                                                <p class="text-xs text-gray-500">{{ $steps[$statusKey]['desc'] }}</p>
                                            </div>
                                            <div class="text-right text-xs whitespace-nowrap text-gray-500">
                                                @if ($index == 0)
                                                    <time>{{ $order->created_at->format('d M Y, H:i') }} WIB</time>
                                                @elseif($index <= $customerStatusIndex && $statusKey == $order->status)
                                                    <time>{{ $order->updated_at->format('d M Y, H:i') }} WIB</time>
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

            <!-- Lokasi Toko Card -->
            <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6 overflow-hidden">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-base font-bold text-gray-900">Lokasi Toko</h2>
                    <svg class="h-5 w-5 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="rounded-xl overflow-hidden h-40 mb-4 border border-gray-100 shadow-inner relative z-0">
                    <div id="leaflet-map" class="w-full h-full"></div>
                </div>
                <p class="text-sm font-bold text-gray-900">TanganKita Florist</p>
                <p class="text-sm text-gray-500">Area Universitas Muhammadiyah Yogyakarta<br>Kasihan, Bantul, DIY</p>
            </div>

            <!-- Hubungi Kami Card -->
            <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">
                <h2 class="text-base font-bold text-gray-900 mb-4">Hubungi Kami</h2>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-full bg-pink-50 flex items-center justify-center mr-3">
                            <svg class="h-5 w-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">WhatsApp</p>
                            <p class="text-sm font-bold text-gray-900">0878-1718-4079</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3 sticky bottom-4">
                <a href="https://wa.me/6287817184079" target="_blank"
                    class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-black hover:bg-gray-800 focus:outline-none">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Hubungi Toko
                </a>
                <a href="{{ route('orders.show', $order) }}"
                    class="w-full flex justify-center items-center py-3.5 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                    <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Detail Pemesanan
                </a>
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
                    html: `<div style="background: linear-gradient(135deg, #F7D1D1, #4A5D3F); width: 20px; height: 20px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 2px solid white; box-shadow: 0 2px 10px rgba(74, 93, 63, 0.4);"></div>`,
                    iconSize: [20, 20],
                    iconAnchor: [10, 20],
                    popupAnchor: [0, -20]
                });

                L.marker([lat, lng], {
                    icon: pinkIcon
                }).addTo(map);
            });
        </script>
    @endpush
@endsection
