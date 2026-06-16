@extends('layouts.owner')

@section('content')
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-2xl font-black text-moss-900">Laporan Penjualan</h1>
                <p class="text-moss-500 mt-1 text-xs font-bold uppercase tracking-widest">Analisis komprehensif performa
                    penjualan Anda</p>
            </div>
            <div class="flex items-center gap-4">
                <button onclick="downloadPDF()"
                    class="bg-baby-pink-600 text-white px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:bg-baby-pink-700 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                </button>
                <a href="{{ route('owner.reports.excel', request()->query()) }}"
                    class="bg-moss-700 text-white px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:bg-moss-800 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-moss-100">
            <form action="{{ route('owner.reports') }}" method="GET" id="filterForm">
                <div class="flex flex-wrap items-end gap-6">
                    <div class="flex-1 min-w-[200px] space-y-2">
                        <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Periode
                            Laporan</label>
                        <div class="relative">
                            <select name="period" onchange="this.form.submit()"
                                class="w-full bg-moss-50 border-none rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                                <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                                <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulanan</option>
                                <option value="yearly" {{ $period === 'yearly' ? 'selected' : '' }}>Tahunan</option>
                                <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Rentang Tanggal</option>
                            </select>
                        </div>
                    </div>

                    @if ($period === 'custom')
                        <div class="flex gap-6 flex-[2]">
                            <div class="flex-1 space-y-2">
                                <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Tanggal
                                    Mulai</label>
                                <input type="date" name="start_date" value="{{ $startDate }}"
                                    onchange="this.form.submit()"
                                    class="w-full bg-moss-50 border-none rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                            </div>
                            <div class="flex-1 space-y-2">
                                <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Tanggal
                                    Akhir</label>
                                <input type="date" name="end_date" value="{{ $endDate }}"
                                    onchange="this.form.submit()"
                                    class="w-full bg-moss-50 border-none rounded-2xl px-5 py-3.5 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center gap-3">
                        @if ($period !== 'monthly')
                            <a href="{{ route('owner.reports') }}"
                                class="bg-gray-100 text-gray-400 px-6 py-3.5 rounded-2xl text-xs font-bold hover:bg-gray-200 transition-all">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Summary Statistics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Revenue -->
            <div
                class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 group hover:shadow-xl hover:shadow-black/5 transition-all duration-500 relative overflow-hidden">
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Pendapatan</p>
                        <h3 class="text-lg font-black text-gray-900">Rp
                            <span>{{ number_format($stats['total_revenue'], 0, ',', '.') }}</span>
                        </h3>
                    </div>
                    <div
                        class="w-14 h-14 bg-emerald-50 rounded-[1.25rem] flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 8c-1.657 0-3 1.343-3 3 0 1.315 1.059 2.394 2.385 2.493L12 13.5l.615-.007C13.941 13.394 15 12.315 15 11c0-1.657-1.343-3-3-3zM12 3v1m0 16v1m9-9h-1M4 11H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Transactions -->
            <div
                class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 group hover:shadow-xl hover:shadow-black/5 transition-all duration-500 relative overflow-hidden">
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Transaksi</p>
                        <h3 class="text-lg font-black text-gray-900">
                            {{ number_format($stats['total_transactions'], 0, ',', '.') }}</h3>
                    </div>
                    <div
                        class="w-14 h-14 bg-blue-50 rounded-[1.25rem] flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Custom Orders -->
            <div
                class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 group hover:shadow-xl hover:shadow-black/5 transition-all duration-500 relative overflow-hidden">
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Pesanan Custom</p>
                        <h3 class="text-lg font-black text-gray-900">
                            {{ number_format($stats['custom_orders'], 0, ',', '.') }}</h3>
                    </div>
                    <div
                        class="w-14 h-14 bg-indigo-50 rounded-[1.25rem] flex items-center justify-center text-indigo-500 group-hover:bg-indigo-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Ready Made -->
            <div
                class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 group hover:shadow-xl hover:shadow-black/5 transition-all duration-500 relative overflow-hidden">
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Pesanan Ready-Made
                        </p>
                        <h3 class="text-lg font-black text-gray-900">
                            {{ number_format($stats['ready_made_orders'], 0, ',', '.') }}</h3>
                    </div>
                    <div
                        class="w-14 h-14 bg-rose-50 rounded-[1.25rem] flex items-center justify-center text-rose-500 group-hover:bg-rose-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline & Payment Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Sales Timeline -->
            <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest">Timeline Penjualan</h4>
                        <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-tighter">Tren Penjualan
                            Periode
                            Ini
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total di Periode Ini
                        </p>
                        <p class="text-lg font-black text-black">Rp
                            {{ number_format(array_sum(array_column($timelineData, 'revenue')), 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="h-[300px]">
                    <canvas id="salesTimelineCharts"></canvas>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <h3 class="text-lg font-black text-gray-900 mb-2">Metode Pembayaran</h3>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-8">Distribusi metode pembayaran
                </p>
                <div class="flex flex-col items-center">
                    <div class="w-48 h-48 relative mb-8">
                        <canvas id="paymentMethodCharts"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span
                                class="text-2xl font-black text-gray-900">{{ number_format($stats['total_transactions']) }}</span>
                            <span class="text-[10px] font-bold text-gray-400 tracking-widest uppercase">Total</span>
                        </div>
                    </div>
                    <div class="w-full space-y-4">
                        @foreach ($paymentMethods as $index => $m)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-3 h-3 rounded-full {{ $index == 0 ? 'bg-black' : ($index == 1 ? 'bg-gray-400' : 'bg-gray-200') }}">
                                    </div>
                                    <span class="text-xs font-bold text-gray-600 italic">
                                        {{ $m->label }}
                                    </span>
                                </div>
                                <span class="text-xs font-black text-gray-900">
                                    {{ $m->count }} Transaksi
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Type Comparison -->
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
            <h3 class="text-lg font-black text-gray-900 mb-2">Perbandingan Jenis Pesanan</h3>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-8">Custom vs Ready-Made dalam
                periode terpilih</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Custom -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Pesanan Custom
                                </p>
                                <p class="text-2xl font-black text-gray-900">{{ $stats['custom_orders'] }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-black text-gray-400 italic">
                            {{ round(($stats['custom_orders'] / max(1, $stats['total_transactions'])) * 100, 1) }}%
                        </span>
                    </div>
                    <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500 rounded-full"
                            style="width: {{ ($stats['custom_orders'] / max(1, $stats['total_transactions'])) * 100 }}%">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Nilai Rata-rata</p>
                            <p class="text-sm font-black italic">Rp
                                <span>{{ number_format($stats['avg_transaction'] * 0.6, 0, ',', '.') }}</span>
                            </p>
                        </div>
                        <div class="space-y-1 text-right">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Total Pendapatan</p>
                            <p class="text-sm font-black italic">Rp
                                <span>{{ number_format($stats['total_revenue'] * 0.6, 0, ',', '.') }}</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Ready Made -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center text-rose-500">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Pesanan
                                    Ready-Made</p>
                                <p class="text-2xl font-black text-gray-900">{{ $stats['ready_made_orders'] }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-black text-gray-400 italic">
                            {{ round(($stats['ready_made_orders'] / max(1, $stats['total_transactions'])) * 100, 1) }}%
                        </span>
                    </div>
                    <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-rose-500 rounded-full"
                            style="width: {{ ($stats['ready_made_orders'] / max(1, $stats['total_transactions'])) * 100 }}%">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Nilai Rata-rata</p>
                            <p class="text-sm font-black italic">Rp
                                <span>{{ number_format($stats['avg_transaction'] * 0.4, 0, ',', '.') }}</span>
                            </p>
                        </div>
                        <div class="space-y-1 text-right">
                            <p class="text-[10px] text-gray-400 font-bold uppercase">Total Pendapatan</p>
                            <p class="text-sm font-black italic">Rp
                                <span>{{ number_format($stats['total_revenue'] * 0.4, 0, ',', '.') }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparison Tool (Bandingkan Keuntungan) -->
        <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-moss-100 space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-black text-moss-900">Bandingkan Keuntungan</h3>
                    <p class="text-[10px] text-moss-500 font-bold uppercase tracking-widest">Analisis perbandingan dua
                        periode waktu</p>
                </div>
            </div>

            <form action="{{ route('owner.reports') }}" method="GET" class="space-y-8">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Periode 1 -->
                    <div class="bg-moss-50 p-6 rounded-[2rem] space-y-4">
                        <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Periode
                            1</label>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="date" name="comp1_start" value="{{ $comparison['p1_dates']['start'] }}"
                                class="w-full bg-white border-none rounded-xl px-4 py-3 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                            <input type="date" name="comp1_end" value="{{ $comparison['p1_dates']['end'] }}"
                                class="w-full bg-white border-none rounded-xl px-4 py-3 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                        </div>
                    </div>

                    <!-- Periode 2 -->
                    <div class="bg-moss-50 p-6 rounded-[2rem] space-y-4">
                        <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Periode
                            2</label>
                        <div class="grid grid-cols-2 gap-4">
                            <input type="date" name="comp2_start" value="{{ $comparison['p2_dates']['start'] }}"
                                class="w-full bg-white border-none rounded-xl px-4 py-3 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                            <input type="date" name="comp2_end" value="{{ $comparison['p2_dates']['end'] }}"
                                class="w-full bg-white border-none rounded-xl px-4 py-3 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-moss-700 text-white px-8 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:bg-moss-800 transition-all shadow-lg shadow-moss-900/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        Bandingkan Periode
                    </button>
                </div>
            </form>

            <!-- Results -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Result 1 -->
                <div class="bg-gray-50/50 p-8 rounded-[2.5rem] border border-gray-100/50 text-center space-y-4">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                        {{ \Carbon\Carbon::parse($comparison['p1_dates']['start'])->translatedFormat('d M') }} -
                        {{ \Carbon\Carbon::parse($comparison['p1_dates']['end'])->translatedFormat('d M Y') }}
                    </p>
                    <h4 class="text-4xl font-black text-gray-900">Rp
                        <span>{{ number_format($comparison['p1']['total_revenue'], 0, ',', '.') }}</span>
                    </h4>
                    <p class="text-xs font-bold text-gray-400 italic">
                        {{ number_format($comparison['p1']['total_transactions'], 0, ',', '.') }} Transaksi
                    </p>

                    <div class="pt-6 space-y-3">
                        <div class="flex justify-between text-[11px] font-bold">
                            <span class="text-gray-400 uppercase">Pesanan Custom</span>
                            <span class="text-gray-900">{{ $comparison['p1']['custom_orders'] }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] font-bold">
                            <span class="text-gray-400 uppercase">Pesanan Ready-Made</span>
                            <span class="text-gray-900">{{ $comparison['p1']['ready_made_orders'] }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] font-bold">
                            <span class="text-gray-400 uppercase">Rata-rata/Transaksi</span>
                            <span class="text-gray-900 italic">Rp
                                <span>{{ number_format($comparison['p1']['avg_transaction'], 0, ',', '.') }}</span></span>
                        </div>
                    </div>
                </div>

                <!-- Result 2 -->
                <div class="bg-gray-50/50 p-8 rounded-[2.5rem] border border-gray-100/50 text-center space-y-4">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                        {{ \Carbon\Carbon::parse($comparison['p2_dates']['start'])->translatedFormat('d M') }} -
                        {{ \Carbon\Carbon::parse($comparison['p2_dates']['end'])->translatedFormat('d M Y') }}
                    </p>
                    <h4 class="text-4xl font-black text-gray-900">Rp
                        <span>{{ number_format($comparison['p2']['total_revenue'], 0, ',', '.') }}</span>
                    </h4>
                    <p class="text-xs font-bold text-gray-400 italic">
                        {{ number_format($comparison['p2']['total_transactions'], 0, ',', '.') }} Transaksi
                    </p>

                    <div class="pt-6 space-y-3">
                        <div class="flex justify-between text-[11px] font-bold">
                            <span class="text-gray-400 uppercase">Pesanan Custom</span>
                            <span class="text-gray-900">{{ $comparison['p2']['custom_orders'] }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] font-bold">
                            <span class="text-gray-400 uppercase">Pesanan Ready-Made</span>
                            <span class="text-gray-900">{{ $comparison['p2']['ready_made_orders'] }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] font-bold">
                            <span class="text-gray-400 uppercase">Rata-rata/Transaksi</span>
                            <span class="text-gray-900 italic">Rp
                                <span>{{ number_format($comparison['p2']['avg_transaction'], 0, ',', '.') }}</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- Hidden Template for PDF Export -->
    <div style="display: none;">
        <div id="pdf-template-wrapper">
            @include('owner.partials.reports_pdf_template')
        </div>
    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('report-printable-area');
            const wrapper = document.getElementById('pdf-template-wrapper');

            // Show wrapper temporarily for capturing
            wrapper.parentElement.style.display = 'block';

            const opt = {
                margin: [10, 10],
                filename: 'Laporan_Penjualan_{{ date('Y-m-d') }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true,
                    letterRendering: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'portrait'
                }
            };

            const btn = event.currentTarget;
            const originalContent = btn.innerHTML;
            btn.innerHTML =
                '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Generating...';
            btn.disabled = true;

            html2pdf().set(opt).from(element).save().then(() => {
                btn.innerHTML = originalContent;
                btn.disabled = false;
                wrapper.parentElement.style.display = 'none';
            }).catch(err => {
                console.error('PDF Generation Error:', err);
                btn.innerHTML = originalContent;
                btn.disabled = false;
                wrapper.parentElement.style.display = 'none';
            });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Timeline
            const timelineCtx = document.getElementById('salesTimelineCharts').getContext('2d');

            // Create Premium Gradient (Moss Green)
            const gradient = timelineCtx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(74, 93, 63, 0.1)'); // Moss Green base
            gradient.addColorStop(1, 'rgba(74, 93, 63, 0)');

            new Chart(timelineCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode(array_column($timelineData, 'label')) !!},
                    datasets: [{
                        label: 'Revenue',
                        data: {!! json_encode(array_column($timelineData, 'revenue')) !!},
                        borderColor: '#4A5D3F', // Moss Green
                        borderWidth: 5,
                        fill: true,
                        backgroundColor: gradient,
                        tension: 0.45,
                        pointRadius: 0,
                        pointHitRadius: 20,
                        pointHoverRadius: 7,
                        pointHoverBackgroundColor: '#4A5D3F',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 3,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.9)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            padding: 16,
                            cornerRadius: 12,
                            titleFont: {
                                size: 11,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 15,
                                weight: 'black'
                            },
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    let val = context.parsed.y;
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    weight: 'bold',
                                    size: 10
                                },
                                color: '#9ca3af',
                                maxRotation: 0,
                                autoSkip: true,
                                maxTicksLimit: 12 // Good for months or spaced-out days
                            }
                        },
                        y: {
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false,
                                borderDash: [5, 5]
                            },
                            ticks: {
                                font: {
                                    weight: 'bold',
                                    size: 10
                                },
                                color: '#9ca3af',
                                callback: function(value) {
                                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'jt';
                                    if (value >= 1000) return (value / 1000) + 'rb';
                                    return value;
                                }
                            }
                        }
                    }
                }
            });

            // Payment
            const paymentCtx = document.getElementById('paymentMethodCharts').getContext('2d');
            new Chart(paymentCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($paymentMethods->map(fn($m) => strtoupper(str_replace('_', ' ', $m->payment_method)))) !!},
                    datasets: [{
                        data: {!! json_encode($paymentMethods->pluck('count')) !!},
                        backgroundColor: ['#000000', '#9ca3af', '#e5e7eb'],
                        borderWidth: 0,
                        cutout: '85%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
@endpush
