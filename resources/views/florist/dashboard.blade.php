@extends('layouts.florist')

@section('title', 'Dashboard Pesanan')

@section('content')
    <div class="space-y-10">
        <!-- Header area with Status Filter -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900">Dashboard Pesanan</h2>
                <p class="text-gray-400 text-sm font-bold mt-1">Kelola pesanan custom dan ready-made</p>
            </div>

            <!-- Status Filters -->
            <div class="flex bg-gray-100 p-1 rounded-xl sm:rounded-2xl w-full lg:w-fit overflow-x-auto no-scrollbar">
                @foreach (['all' => 'Semua', 'pending' => 'Pending', 'processing' => 'Processing', 'ready_to_pickup' => 'Ready-to-pickup', 'completed' => 'Completed'] as $s => $label)
                    <a href="{{ route('florist.dashboard', array_merge(request()->query(), ['status' => $s])) }}"
                        class="whitespace-nowrap px-4 sm:px-5 py-2 sm:py-2.5 rounded-lg sm:rounded-xl text-[9px] sm:text-[11px] font-extrabold transition-all {{ ($status ?? 'all') == $s ? 'bg-white shadow-sm text-gray-900' : 'text-gray-400 hover:text-gray-600' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
            <!-- All -->
            <div
                class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm flex items-center justify-between group hover:border-gray-900 transition-all">
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Semua</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['all'] }}</p>
                    <p class="text-[10px] text-gray-400 font-bold mt-1">Pesanan</p>
                </div>
                <div
                    class="w-12 h-12 bg-gray-50 group-hover:bg-gray-900 group-hover:text-white rounded-2xl flex items-center justify-center text-gray-400 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <!-- Pending -->
            <div
                class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm flex items-center justify-between group hover:border-gray-900 transition-all">
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Pending</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['pending'] }}</p>
                    <p class="text-[10px] text-gray-400 font-bold mt-1">Pesanan menunggu</p>
                </div>
                <div
                    class="w-12 h-12 bg-gray-50 group-hover:bg-amber-100 group-hover:text-amber-600 rounded-2xl flex items-center justify-center text-gray-400 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <!-- Processing -->
            <div
                class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm flex items-center justify-between group hover:border-gray-900 transition-all">
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Processing</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['processing'] }}</p>
                    <p class="text-[10px] text-gray-400 font-bold mt-1">Sedang dikerjakan</p>
                </div>
                <div
                    class="w-12 h-12 bg-gray-50 group-hover:bg-blue-100 group-hover:text-blue-600 rounded-2xl flex items-center justify-center text-gray-400 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
            </div>

            <!-- Ready to Pick Up -->
            <div
                class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm flex items-center justify-between group hover:border-gray-900 transition-all">
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Ready-to-pickup</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['ready'] }}</p>
                    <p class="text-[10px] text-gray-400 font-bold mt-1">Siap diambil</p>
                </div>
                <div
                    class="w-12 h-12 bg-gray-50 group-hover:bg-pink-100 group-hover:text-pink-600 rounded-2xl flex items-center justify-center text-gray-400 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <!-- Completed -->
            <div
                class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm flex items-center justify-between group hover:border-gray-900 transition-all">
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Completed</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['completed'] }}</p>
                    <p class="text-[10px] text-gray-400 font-bold mt-1">Selesai bulan ini</p>
                </div>
                <div
                    class="w-12 h-12 bg-gray-50 group-hover:bg-moss-100 group-hover:text-moss-600 rounded-2xl flex items-center justify-center text-gray-400 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Filter Section (Full Width) -->
        <div class="bg-white p-6 rounded-[32px] border border-gray-100 shadow-sm">

            <!-- Date Filters -->
            <div class="flex flex-col xl:flex-row items-center justify-between w-full gap-8">
                <!-- Left: Preset Periods -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-8 w-full xl:w-auto">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest shrink-0">Filter
                        Pesanan:</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['all' => 'Semua', 'today' => 'Hari Ini', 'this_week' => 'Minggu Ini', 'this_month' => 'Bulan Ini'] as $p => $label)
                            <a href="{{ route('florist.dashboard', array_merge(request()->query(), ['period' => $p, 'start_date' => null, 'end_date' => null])) }}"
                                class="px-3 sm:px-4 py-2 rounded-xl text-[9px] sm:text-[10px] font-bold border transition-all {{ $period == $p && !$startDate ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-500 border-gray-200 hover:border-gray-300' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Custom Range Form -->
                <form action="{{ route('florist.dashboard') }}" method="GET"
                    class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 w-full xl:w-auto">
                    @if (request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <input type="hidden" name="period" value="custom">

                    <div
                        class="flex items-center justify-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 focus-within:ring-2 focus-within:ring-pink-500/20 focus-within:border-pink-500 transition-all">
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="bg-transparent text-[11px] font-bold text-gray-900 border-none focus:ring-0 p-0 w-full sm:w-28 text-center sm:text-left">
                        <span class="text-gray-300 text-xs font-bold shrink-0">-</span>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="bg-transparent text-[11px] font-bold text-gray-900 border-none focus:ring-0 p-0 w-full sm:w-28 text-center sm:text-left">
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 sm:flex-none bg-pink-600 text-white rounded-xl px-6 py-3 text-[10px] font-bold hover:bg-pink-700 transition-all shadow-md shadow-pink-200 whitespace-nowrap uppercase tracking-widest">
                            Terapkan
                        </button>

                        @if ($period !== 'all' || $startDate || ($status ?? 'all') !== 'all')
                            <a href="{{ route('florist.dashboard', ['type' => $type]) }}"
                                class="flex items-center justify-center gap-2 px-4 py-3 text-gray-400 hover:text-red-500 transition-all font-bold text-[10px] uppercase tracking-widest bg-gray-50 rounded-xl"
                                title="Reset Filter">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Latest Orders -->
            <div class="lg:col-span-8 space-y-6">
                <div class="flex flex-col gap-6">
                    <div class="flex items-center gap-6">
                        <h3 class="text-xl font-extrabold text-gray-900">Daftar Pesanan Terbaru</h3>

                        <!-- Type Filters -->
                        <div class="hidden md:flex bg-gray-50 p-1 rounded-xl">
                            <a href="{{ route('florist.dashboard', array_merge(request()->query(), ['type' => 'all'])) }}"
                                class="px-5 py-2 rounded-lg text-[10px] font-bold transition-all {{ $type == 'all' ? 'bg-white shadow-sm text-gray-900 border border-gray-100' : 'text-gray-400 hover:text-gray-600' }}">Semua</a>
                            <a href="{{ route('florist.dashboard', array_merge(request()->query(), ['type' => 'custom'])) }}"
                                class="px-5 py-2 rounded-lg text-[10px] font-bold transition-all {{ $type == 'custom' ? 'bg-white shadow-sm text-gray-900 border border-gray-100' : 'text-gray-400 hover:text-gray-600' }}">Custom</a>
                            <a href="{{ route('florist.dashboard', array_merge(request()->query(), ['type' => 'ready_made'])) }}"
                                class="px-5 py-2 rounded-lg text-[10px] font-bold transition-all {{ $type == 'ready_made' ? 'bg-white shadow-sm text-gray-900 border border-gray-100' : 'text-gray-400 hover:text-gray-600' }}">Ready-Made</a>
                        </div>
                    </div>

                </div>

                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm">
                    <div class="divide-y divide-gray-50">
                        @foreach ($latestOrders as $order)
                            <div
                                class="p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between hover:bg-gray-50 transition-all group gap-6">
                                <div class="flex items-start sm:items-center gap-4 sm:gap-6">
                                    <div class="space-y-2 w-full">
                                        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                            <span
                                                class="text-base sm:text-sm font-extrabold text-gray-900">{{ $order->order_number }}</span>
                                            <span
                                                class="text-[9px] sm:text-[10px] text-gray-400 font-bold">{{ $order->created_at->format('d M Y, H:i') }}
                                                WIB</span>

                                            @php
                                                $statusConfig = [
                                                    'pending' => [
                                                        'class' => 'bg-amber-100 text-amber-700',
                                                        'label' => 'Pending',
                                                    ],
                                                    'processing' => [
                                                        'class' => 'bg-blue-100 text-blue-700',
                                                        'label' => 'Processing',
                                                    ],
                                                    'ready_to_pickup' => [
                                                        'class' => 'bg-baby-pink-100 text-baby-pink-700',
                                                        'label' => 'Ready to Pick Up',
                                                    ],
                                                    'completed' => [
                                                        'class' => 'bg-moss-100 text-moss-700',
                                                        'label' => 'Completed',
                                                    ],
                                                ];
                                                $config = $statusConfig[$order->status] ?? [
                                                    'class' => 'bg-gray-100 text-gray-400',
                                                    'label' => strtoupper($order->status),
                                                ];
                                            @endphp
                                            <span
                                                class="{{ $config['class'] }} text-[8px] sm:text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter">
                                                {{ $config['label'] }}
                                            </span>

                                            <div class="flex flex-wrap gap-1">
                                                @if ($order->stock_status == 'Tersedia')
                                                    <span
                                                        class="bg-green-50 text-green-500 text-[8px] sm:text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter border border-green-100 italic">STOCK:
                                                        {{ $order->stock_status }} ({{ $order->stock_quantity }})</span>
                                                @elseif ($order->stock_status == 'Terbatas')
                                                    <span
                                                        class="bg-yellow-50 text-yellow-600 text-[8px] sm:text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter border border-yellow-100 italic">STOCK:
                                                        {{ $order->stock_status }} ({{ $order->stock_quantity }})</span>
                                                @else
                                                    <span
                                                        class="bg-red-50 text-red-500 text-[8px] sm:text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-tighter border border-red-100 italic">STOCK:
                                                        {{ $order->stock_status }} ({{ $order->stock_quantity }})</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <p class="text-xs font-bold text-gray-900">
                                                {{ $order->type == 'custom' ? 'Custom Bouquet' : 'Ready-Made Bouquet' }}
                                                <span class="text-[10px] text-gray-400 font-normal">
                                                    @if ($order->type == 'custom')
                                                        ({{ $order->orderItems->first()->custom_details['flower'] ?? '-' }}
                                                        -
                                                        {{ $order->orderItems->first()->custom_details['color'] ?? '-' }})
                                                    @else
                                                        ({{ $order->orderItems->first()->product->name ?? '-' }})
                                                    @endif
                                                </span>
                                            </p>
                                            <div
                                                class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] sm:text-[11px] text-gray-400 font-bold">
                                                <span>Customer: <span
                                                        class="text-gray-900">{{ $order->user->name }}</span></span>
                                                <span class="hidden sm:inline">|</span>
                                                <span>Deadline: <span
                                                        class="text-gray-900">{{ $order->pickup_date ? $order->pickup_date->format('d M Y') : '-' }}</span></span>
                                                <span class="hidden sm:inline">|</span>
                                                <span class="text-gray-900">Total: Rp
                                                    {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between sm:justify-end gap-3 w-full md:w-auto mt-2 md:mt-0">
                                    <div x-data="{ open: false }" class="relative flex-1 sm:flex-none">
                                        <button @click="open = !open"
                                            class="w-full sm:w-auto px-6 py-3 bg-gray-50 text-gray-900 text-[11px] font-bold rounded-xl border border-gray-100 flex items-center justify-center gap-2 hover:bg-white hover:shadow-sm transition-all">
                                            Ubah Status
                                            <svg class="w-3 h-3 transition-transform" :class="open ? 'rotate-180' : ''"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>

                                        <div x-show="open" @click.away="open = false"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 translate-y-2"
                                            x-transition:enter-end="opacity-100 translate-y-0"
                                            class="absolute right-0 bottom-full sm:bottom-auto sm:mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 z-20 py-2 overflow-hidden mb-2 sm:mb-0">
                                            <form action="{{ route('florist.orders.update-status', $order) }}"
                                                method="POST">
                                                @csrf
                                                <button name="status" value="processing"
                                                    class="w-full text-left px-4 py-2.5 text-[11px] font-bold text-gray-600 hover:bg-gray-50 border-b border-gray-50">Processing</button>
                                                <button name="status" value="ready_to_pickup"
                                                    class="w-full text-left px-4 py-2.5 text-[11px] font-bold text-gray-600 hover:bg-gray-50 border-b border-gray-50">Ready
                                                    to Pick Up</button>
                                                <button name="status" value="completed"
                                                    class="w-full text-left px-4 py-2.5 text-[11px] font-bold text-gray-600 hover:bg-gray-50">Completed</button>
                                            </form>
                                        </div>
                                    </div>

                                    <a href="{{ route('florist.orders.show', $order) }}"
                                        class="p-3 text-gray-300 hover:text-gray-900 transition-all bg-gray-50 rounded-xl md:bg-transparent">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Notifications / Feed -->
            <div class="lg:col-span-4 space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-extrabold text-gray-900">Notifikasi Terbaru</h3>
                    <a href="{{ route('florist.notifications.index') }}"
                        class="text-[10px] text-gray-400 font-bold uppercase tracking-widest hover:text-gray-900 transition-all">Lihat
                        Semua</a>
                </div>

                <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm p-4 space-y-4">
                    @forelse ($recentNotifications as $notif)
                        <div
                            class="p-6 rounded-[32px] {{ $notif->read_at ? 'bg-white' : 'bg-gray-100' }} border border-gray-50 flex gap-6 items-start relative transition-all">
                            <div
                                class="w-12 h-12 bg-white rounded-2xl shadow-sm flex items-center justify-center shrink-0">
                                @if ($notif->type == 'payment_received')
                                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @elseif ($notif->type == 'status_changed')
                                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                @elseif ($notif->type == 'stock_low')
                                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                @elseif ($notif->type == 'new_order')
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                @else
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                @endif
                            </div>
                            <div class="space-y-1 pr-4">
                                <h4 class="font-bold text-gray-900 text-sm leading-tight">{{ $notif->title }}</h4>
                                <p class="text-[11px] text-gray-500 font-bold leading-normal">{{ $notif->message }}</p>
                                <p class="text-[9px] text-gray-500 font-bold uppercase tracking-widest pt-1">
                                    {{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-xs text-gray-400 font-bold">Belum ada notifikasi baru</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
