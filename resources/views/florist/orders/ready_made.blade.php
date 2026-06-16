@extends('layouts.florist')

@section('title', 'Daftar Pesanan Ready-Made')

@section('content')
    <div class="space-y-10">
        <!-- Header area -->
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900">Daftar Pesanan Ready-Made</h2>
            <p class="text-gray-400 text-sm font-bold mt-1">Kelola dan proses pesanan buket ready-made (katalog) dari
                pelanggan</p>
        </div>

        <!-- Filter & Search -->
        <div class="space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex bg-gray-100 p-1 rounded-xl sm:rounded-2xl w-full lg:w-fit overflow-x-auto no-scrollbar">
                    @foreach (['all' => 'Semua', 'pending' => 'Pending', 'processing' => 'Processing', 'ready_to_pickup' => 'Ready-to-pickup', 'completed' => 'Completed'] as $s => $label)
                        <a href="{{ route('florist.orders.ready_made', array_merge(request()->query(), ['status' => $s])) }}"
                            class="whitespace-nowrap px-4 sm:px-6 lg:px-8 py-2.5 sm:py-3 rounded-lg sm:rounded-xl text-[9px] sm:text-[10px] lg:text-[11px] font-extrabold transition-all {{ $status == $s ? 'bg-white shadow-sm text-gray-900' : 'text-gray-400 hover:text-gray-600' }}">
                            {{ $label }} ({{ $statusCounts[$s] ?? 0 }})
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('florist.orders.ready_made') }}" method="GET" class="relative group">
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    @if (request('period'))
                        <input type="hidden" name="period" value="{{ request('period') }}">
                    @endif
                    @if (request('start_date'))
                        <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                    @endif
                    @if (request('end_date'))
                        <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                    @endif

                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari pesanan atau nama..."
                        class="w-full lg:w-80 bg-white border border-gray-100 rounded-2xl px-12 py-4 text-xs font-bold text-gray-900 focus:outline-none focus:ring-4 focus:ring-gray-100 transition-all">
                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-gray-900 transition-colors"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>
            </div>

            <!-- Date Filters -->
            <div
                class="flex flex-col lg:flex-row lg:items-center gap-6 bg-white p-6 rounded-[32px] border border-gray-50 shadow-sm">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full lg:w-auto">
                    <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest shrink-0">Filter
                        Pesanan:</span>
                    <div class="flex flex-wrap bg-gray-50 p-1 rounded-xl">
                        @foreach (['all' => 'Semua', 'today' => 'Hari Ini', 'this_week' => 'Minggu Ini', 'this_month' => 'Bulan Ini'] as $p => $label)
                            <a href="{{ route('florist.orders.ready_made', array_merge(request()->query(), ['period' => $p, 'start_date' => null, 'end_date' => null])) }}"
                                class="px-3 sm:px-4 py-2 rounded-lg text-[9px] sm:text-[10px] font-bold transition-all {{ $period == $p && !$startDate ? 'bg-white shadow-sm text-gray-900 border border-gray-100' : 'text-gray-400 hover:text-gray-600' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="h-8 w-px bg-gray-100 hidden lg:block"></div>

                <form action="{{ route('florist.orders.ready_made') }}" method="GET"
                    class="flex flex-wrap items-center gap-4">
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    @if (request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <input type="hidden" name="period" value="custom">

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 w-full lg:w-auto">
                        <span
                            class="text-[10px] font-black text-gray-300 uppercase tracking-widest shrink-0">Rentang:</span>
                        <div
                            class="flex items-center justify-center gap-2 bg-gray-50 border border-gray-100 rounded-xl px-4 py-2.5 overflow-hidden">
                            <input type="date" name="start_date" value="{{ $startDate }}"
                                class="bg-transparent text-[10px] font-bold text-gray-900 border-none focus:ring-0 p-0 w-full sm:w-24 text-center sm:text-left">
                            <span class="text-gray-300 text-[10px] font-bold uppercase shrink-0">-</span>
                            <input type="date" name="end_date" value="{{ $endDate }}"
                                class="bg-transparent text-[10px] font-bold text-gray-900 border-none focus:ring-0 p-0 w-full sm:w-24 text-center sm:text-left">
                        </div>
                        <button type="submit"
                            class="bg-gray-900 text-white rounded-xl px-6 py-3 text-[10px] font-bold hover:bg-black transition-all shadow-lg shadow-gray-100 uppercase tracking-widest shrink-0">
                            Terapkan Filter
                        </button>
                    </div>

                    @if ($period !== 'all' || $startDate || $search)
                        <a href="{{ route('florist.orders.ready_made', ['status' => $status]) }}"
                            class="text-[10px] font-extrabold text-pink-500 hover:text-pink-600 underline uppercase tracking-widest">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Orders Table/List -->
        <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden min-h-[400px]">
            @forelse ($orders as $order)
                <div class="p-10 flex flex-col gap-8 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition-all">
                    <!-- Top Info -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="flex items-center gap-6">
                            <div class="space-y-1">
                                <div class="flex items-center gap-4">
                                    <h4 class="text-xl font-extrabold text-gray-900">{{ $order->order_number }}</h4>
                                    <span
                                        class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $order->created_at->format('d M Y, H:i') }}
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
                                        class="{{ $config['class'] }} text-[9px] font-bold px-3 py-1 rounded-full uppercase tracking-tighter shadow-sm">
                                        {{ $config['label'] }}
                                    </span>
                                </div>
                                <p
                                    class="text-[10px] lg:text-[11px] text-gray-400 font-bold uppercase tracking-widest leading-relaxed mt-2 flex flex-wrap gap-x-2 gap-y-1">
                                    <span>Ready-Made Bouquet (Qty: {{ $order->orderItems->sum('quantity') }})</span>
                                    <span class="hidden md:inline">—</span>
                                    <span class="text-gray-900">Customer: {{ $order->user->name }}</span>
                                    <span class="hidden md:inline">—</span>
                                    <span class="text-pink-500 font-extrabold italic">Deadline:
                                        @if ($order->pickup_date && $order->pickup_date->isToday())
                                            Hari Ini ({{ $order->created_at->format('H:i') }} WIB)
                                        @elseif($order->pickup_date)
                                            {{ $order->pickup_date->format('d M Y') }}
                                            ({{ $order->created_at->format('H:i') }} WIB)
                                        @else
                                            Segera
                                        @endif
                                    </span>
                                    <span class="hidden md:inline">—</span>
                                    <span class="text-gray-600">Pickup:
                                        {{ $order->pickup_date ? $order->pickup_date->format('d M Y') : 'Segera' }}
                                        ({{ $order->created_at->format('H:i') }} WIB)
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open"
                                    class="px-8 py-4 bg-white text-gray-900 text-[11px] font-bold rounded-2xl border border-gray-100 flex items-center gap-3 hover:shadow-xl transition-all">
                                    Ubah Status
                                    <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open" @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 translate-y-2"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="absolute right-0 mt-3 w-56 bg-white rounded-3xl shadow-2xl border border-gray-50 z-20 p-2 overflow-hidden">
                                    <form action="{{ route('florist.orders.update-status', $order) }}" method="POST">
                                        @csrf
                                        <button name="status" value="processing"
                                            class="w-full text-left px-5 py-3.5 text-[11px] font-bold text-gray-500 hover:text-gray-900 hover:bg-gray-50 rounded-xl transition-all border-b border-gray-50">Processing</button>
                                        <button name="status" value="ready_to_pickup"
                                            class="w-full text-left px-5 py-3.5 text-[11px] font-bold text-gray-500 hover:text-gray-900 hover:bg-gray-50 rounded-xl transition-all">Ready
                                            to Pick Up</button>
                                        <button name="status" value="completed"
                                            class="w-full text-left px-5 py-3.5 text-[11px] font-bold text-gray-500 hover:text-gray-900 hover:bg-gray-50 rounded-xl transition-all">Completed</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Area -->
                    <div class="bg-gray-50 rounded-3xl p-8 mt-2">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-10">
                            <div class="flex items-center gap-8">
                                <div
                                    class="w-24 h-24 bg-white rounded-2xl border border-gray-100 flex items-center justify-center p-2">
                                    @if ($order->orderItems->first()->product->image_path)
                                        <img src="{{ asset($order->orderItems->first()->product->image_path) }}"
                                            class="w-full h-full object-cover rounded-xl">
                                    @else
                                        <svg class="w-10 h-10 text-gray-100" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="space-y-4">
                                    <div>
                                        <h5 class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Nama
                                            Produk:</h5>
                                        <div class="flex items-center gap-3">
                                            <p class="text-sm font-extrabold text-gray-900 leading-none">
                                                {{ $order->orderItems->first()->product->name ?? 'Ready-Made Bouquet' }}
                                            </p>
                                            <span
                                                class="text-[10px] bg-pink-50 text-pink-500 px-2 py-0.5 rounded-full font-bold uppercase">{{ $order->orderItems->first()->product->theme ?? 'General' }}</span>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">
                                                Stock:</p>
                                            <div class="flex items-center gap-2">
                                                @if ($order->stock_status == 'Tersedia')
                                                    <div class="w-1.5 h-1.5 bg-green-500 rounded-full"></div>
                                                    <span class="text-xs font-bold text-gray-900">Tersedia
                                                        ({{ $order->orderItems->first()->product->stock_quantity ?? '0' }}
                                                        sisa)
                                                    </span>
                                                @elseif ($order->stock_status == 'Terbatas')
                                                    <div class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></div>
                                                    <span class="text-xs font-bold text-gray-900">Terbatas
                                                        ({{ $order->orderItems->first()->product->stock_quantity ?? '0' }}
                                                        sisa)</span>
                                                @else
                                                    <div class="w-1.5 h-1.5 bg-red-500 rounded-full"></div>
                                                    <span class="text-xs font-bold text-red-600">Habis
                                                        ({{ $order->orderItems->first()->product->stock_quantity ?? '0' }}
                                                        sisa)</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">
                                                Sifat Buket:</p>
                                            <p class="text-xs font-bold text-gray-900">
                                                {{ $order->orderItems->first()->product->flower_type ?? '-' }},
                                                {{ $order->orderItems->first()->product->color ?? '-' }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">
                                                Ukuran:</p>
                                            <p class="text-xs font-bold text-gray-900">
                                                {{ $order->orderItems->first()->product->size ?? 'Medium' }}
                                            </p>
                                        </div>
                                        <div class="col-span-2 lg:col-span-1">
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">
                                                Pricing Detail:</p>
                                            <p class="text-xs font-extrabold text-gray-900">
                                                @php $item = $order->orderItems->first(); @endphp
                                                Rp {{ number_format($item->price / $item->quantity, 0, ',', '.') }} x
                                                {{ $item->quantity }}
                                                = Rp {{ number_format($item->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <div class="col-span-2 lg:col-span-1">
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">
                                                Jadwal Pickup:</p>
                                            <p class="text-xs font-extrabold text-gray-900">
                                                {{ $order->pickup_date ? $order->pickup_date->format('d M Y') : '-' }} —
                                                {{ $order->created_at->format('H:i') }} WIB</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="shrink-0 flex gap-2">
                                <a href="{{ route('florist.orders.show', $order) }}"
                                    class="px-6 py-3 bg-gray-900 text-white text-[10px] font-bold rounded-xl hover:bg-gray-800 transition-all flex items-center gap-2">
                                    Detail Pesanan
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-gray-400">Belum ada pesanan ready-made yang ditemukan</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
