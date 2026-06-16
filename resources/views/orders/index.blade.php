@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Riwayat Pemesanan</h1>
                <p class="mt-2 text-sm text-gray-500">Kelola dan pantau semua pesanan Anda</p>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-8 border border-gray-200">
                <form action="{{ route('orders.index') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                        <!-- Status Filter Scroller -->
                        <div class="md:col-span-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                            <div class="flex space-x-2 overflow-x-auto pb-2 no-scrollbar">
                                @php
                                    $statuses = [
                                        '' => 'Semua Status',
                                        'pending' => 'Pending',
                                        'processing' => 'Processing',
                                        'ready_to_pickup' => 'Ready to Pickup',
                                        'completed' => 'Completed',
                                    ];
                                @endphp
                                @foreach ($statuses as $key => $label)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="status" value="{{ $key }}"
                                            class="peer sr-only" {{ request('status') == $key ? 'checked' : '' }}
                                            onchange="this.form.submit()">
                                        <div
                                            class="px-4 py-2 rounded-2xl border border-gray-300 text-sm font-medium text-gray-700 peer-checked:bg-black peer-checked:text-white peer-checked:border-black whitespace-nowrap hover:bg-gray-50 transition-colors">
                                            {{ $label }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Date Range -->
                        <div class="md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Tanggal</label>
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                                        class="block w-full rounded-2xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 sm:text-sm p-2.5 border" />
                                </div>
                                <span class="text-gray-400 font-bold">-</span>
                                <div class="relative flex-1">
                                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                                        class="block w-full rounded-2xl border-gray-300 shadow-sm focus:border-pink-500 focus:ring-pink-500 sm:text-sm p-2.5 border" />
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="md:col-span-2 flex space-x-3 justify-end h-[42px] items-center">
                            @if (request('start_date') || request('end_date') || (request('status') && request('status') !== ''))
                                <a href="{{ route('orders.index', request()->only('type')) }}"
                                    class="px-4 py-2 border border-gray-300 rounded-2xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition-all">
                                    Reset
                                </a>
                            @endif
                            <button type="submit"
                                class="px-6 py-2 border border-transparent rounded-2xl shadow-sm text-sm font-bold text-white bg-pink-600 hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition-all">
                                Terapkan
                            </button>
                        </div>
                    </div>

                    <!-- Hidden Type Input to preserve tab state -->
                    @if (request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                </form>
            </div>

            <!-- Summary Cards -->
            <h2 class="text-xl font-bold text-gray-900 mb-4">Ringkasan Pemesanan</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="bg-gray-100 rounded-xl p-4 text-center">
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['all'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Semua</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['pending'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Pending</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['processing'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Processing</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['ready'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Ready to Pickup</div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['completed'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Completed</div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="border-b border-gray-200 mb-6">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <a href="{{ route('orders.index', array_merge(request()->except('type'), ['type' => null])) }}"
                        class="{{ !request('type') ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Semua Pesanan
                    </a>
                    <a href="{{ route('orders.index', array_merge(request()->except('type'), ['type' => 'ready_made'])) }}"
                        class="{{ request('type') == 'ready_made' ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Ready-Made
                    </a>
                    <a href="{{ route('orders.index', array_merge(request()->except('type'), ['type' => 'custom'])) }}"
                        class="{{ request('type') == 'custom' ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Custom Bouquet
                    </a>
                </nav>
            </div>

            <!-- Order List -->
            <div class="space-y-4">
                @forelse($orders as $order)
                    <div
                        class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col md:flex-row md:items-center justify-between hover:shadow-sm transition-shadow gap-6 md:gap-0">
                        <!-- Left: ID & Date -->
                        <div class="md:w-1/4">
                            <div class="text-lg font-bold text-gray-900">{{ $order->order_number }}</div>
                            <div class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">
                                {{ $order->created_at->format('d M Y, H:i') }} WIB
                            </div>
                        </div>

                        <!-- Middle: Type -->
                        <div class="md:w-1/4">
                            <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Produk</div>
                            <div class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                <span class="truncate max-w-[150px]">
                                    @if ($order->type === 'ready_made')
                                        {{ $order->orderItems->first()->product->name ?? 'Ready-Made' }}
                                    @else
                                        Custom Bouquet
                                    @endif
                                </span>
                                <span
                                    class="bg-gray-100 px-2 py-0.5 rounded-full text-[10px] font-bold text-gray-600">x{{ $order->orderItems->sum('quantity') }}</span>
                            </div>
                        </div>

                        <!-- Middle: Status Badge -->
                        <div class="md:w-1/4">
                            @php
                                $statusConfig = [
                                    'pending' => ['class' => 'bg-amber-100 text-amber-700', 'label' => 'Pending'],
                                    'processing' => ['class' => 'bg-blue-100 text-blue-700', 'label' => 'Processing'],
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
                                    'class' => 'bg-gray-100 text-gray-700',
                                    'label' => ucfirst(str_replace('_', ' ', $order->status)),
                                ];
                            @endphp
                            <div
                                class="inline-flex items-center px-4 py-1.5 rounded-full {{ $config['class'] }} text-xs font-bold uppercase tracking-tighter">
                                {{ $config['label'] }}
                            </div>
                        </div>

                        <!-- Right: Price & Action -->
                        <div
                            class="md:w-1/4 text-left md:text-right flex items-center justify-between md:justify-end space-x-6">
                            <div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Total
                                    Pembayaran</div>
                                <div class="text-lg font-bold text-gray-900">Rp
                                    {{ number_format($order->total_price, 0, ',', '.') }}</div>
                            </div>
                            <a href="{{ route('orders.status', $order) }}"
                                class="p-3 bg-gray-900 rounded-xl text-white hover:bg-black transition-all shadow-lg shadow-gray-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-lg border border-dashed border-gray-300">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pesanan</h3>
                        <p class="mt-1 text-sm text-gray-500">Mulai belanja untuk membuat pesanan baru.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
