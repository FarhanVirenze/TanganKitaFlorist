@extends('layouts.owner')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-moss-900">Analisis Produk</h1>
            <p class="text-moss-500 mt-1 text-xs font-bold uppercase tracking-widest">Identifikasi produk terlaris dan
                evaluasi performa katalog Anda</p>
        </div>
        <div class="flex items-center gap-3">
            <button
                class="bg-moss-700 text-white px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:bg-moss-800 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z" />
                </svg>
                Export Report
            </button>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

        <!-- Filter Section -->
        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-moss-100">
            <form action="{{ route('owner.product-analysis') }}" method="GET" id="filterForm">
                <div class="flex flex-wrap items-end gap-6">
                    <div class="flex-1 min-w-[200px] space-y-2">
                        <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Periode
                            Analisis</label>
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
                            <a href="{{ route('owner.product-analysis') }}"
                                class="bg-gray-100 text-gray-400 px-6 py-3.5 rounded-2xl text-xs font-bold hover:bg-gray-200 transition-all">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Product Performance Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Best Sellers -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 h-full">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest">Produk Terlaris (Best Seller)
                        </h4>
                        <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-tighter">Produk yang paling
                            diminati pelanggan</p>
                    </div>
                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($bestSellers as $item)
                        <div
                            class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-all group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-black text-white rounded-lg flex items-center justify-center text-[10px] font-black group-hover:scale-110 transition-transform">
                                    #{{ $loop->iteration }}
                                </div>
                                <div>
                                    <p class="text-[11px] font-black text-black uppercase tracking-tight">
                                        {{ $item->product->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">{{ $item->total_qty }} Unit
                                        Terjual</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] font-black text-black">Rp
                                    {{ number_format($item->total_revenue, 0, ',', '.') }}</p>
                                <p class="text-[10px] font-black text-emerald-500 uppercase tracking-tighter">
                                    {{ $item->total_qty > 0 ? 'Excellent' : 'No Sales' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-xs font-bold text-gray-400 uppercase italic tracking-widest">Belum ada data
                                penjualan</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Least Selling -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 h-full">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest">Produk Kurang Laris</h4>
                        <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-tighter">Produk dengan tingkat
                            pemesanan rendah</p>
                    </div>
                    <div class="w-10 h-10 bg-rose-50 rounded-xl flex items-center justify-center text-rose-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                        </svg>
                    </div>
                </div>

                <div class="space-y-4">
                    @forelse($leastSelling as $item)
                        <div
                            class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-all group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-gray-200 text-gray-500 rounded-lg flex items-center justify-center text-[10px] font-black group-hover:text-rose-500 transition-colors">
                                    {{ $item->total_qty }}
                                </div>
                                <div>
                                    <p class="text-[11px] font-black text-black uppercase tracking-tight">
                                        {{ $item->product->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase">Unit Terjual</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] font-black text-black">Rp
                                    {{ number_format($item->total_revenue, 0, ',', '.') }}</p>
                                <p class="text-[10px] font-black text-rose-500 uppercase tracking-tighter">
                                    {{ $item->total_qty == 0 ? 'Zero Sales' : 'Low Perform' }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-xs font-bold text-gray-400 uppercase italic tracking-widest">Belum ada data
                                penjualan</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Product Comparison Section -->
        <div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h4 class="text-xl font-black text-gray-900 uppercase tracking-widest">Bandingkan Produk</h4>
                    <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">Analisis performa dua produk
                        buket secara berdampingan</p>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>

            <form action="{{ route('owner.product-analysis') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Produk
                        Pertama</label>
                    <select name="product_a"
                        class="w-full bg-moss-50 border-none rounded-2xl px-5 py-4 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                        <option value="">Pilih Produk A</option>
                        @foreach ($allProducts as $p)
                            <option value="{{ $p->id }}" {{ $productAId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-moss-500 uppercase tracking-widest ml-1">Produk Kedua</label>
                    <select name="product_b"
                        class="w-full bg-moss-50 border-none rounded-2xl px-5 py-4 text-xs font-bold focus:ring-2 focus:ring-moss-400 text-moss-900">
                        <option value="">Pilih Produk B</option>
                        @foreach ($allProducts as $p)
                            <option value="{{ $p->id }}" {{ $productBId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit"
                        class="w-full bg-moss-700 text-white font-black py-4 rounded-2xl text-xs uppercase tracking-widest hover:bg-moss-800 transition-all shadow-lg shadow-moss-900/10">
                        Bandingkan Sekarang
                    </button>
                </div>
            </form>

            @if ($comparisonData)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                    <!-- Product A Card -->
                    <div class="bg-moss-800 p-8 rounded-[2.5rem] text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                            <span class="text-6-xl font-black">A</span>
                        </div>
                        <div class="relative z-10">
                            <span class="text-[10px] font-black text-moss-300 uppercase tracking-widest mb-2 block">Produk
                                A</span>
                            <h3 class="text-xl font-black mb-6">{{ $comparisonData['product_a']->product->name }}</h3>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-moss-300 text-[10px] font-black uppercase tracking-widest mb-1">Total
                                        terjual</p>
                                    <p class="text-2xl font-black">{{ $comparisonData['product_a']->total_qty }} <span
                                            class="text-xs text-moss-300">Unit</span></p>
                                </div>
                                <div>
                                    <p class="text-moss-300 text-[10px] font-black uppercase tracking-widest mb-1">Total
                                        Omzet</p>
                                    <p class="text-2xl font-black">Rp
                                        {{ number_format($comparisonData['product_a']->total_revenue, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product B Card -->
                    <div class="bg-baby-pink-200 p-8 rounded-[2.5rem] text-moss-900 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                            <span class="text-6-xl font-black text-moss-900">B</span>
                        </div>
                        <div class="relative z-10">
                            <span class="text-[10px] font-black text-moss-600 uppercase tracking-widest mb-2 block">Produk
                                B</span>
                            <h3 class="text-xl font-black mb-6">{{ $comparisonData['product_b']->product->name }}</h3>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <p class="text-moss-600 text-[10px] font-black uppercase tracking-widest mb-1">Total
                                        terjual</p>
                                    <p class="text-2xl font-black">{{ $comparisonData['product_b']->total_qty }} <span
                                            class="text-xs text-moss-600">Unit</span></p>
                                </div>
                                <div>
                                    <p class="text-moss-600 text-[10px] font-black uppercase tracking-widest mb-1">Total
                                        Omzet</p>
                                    <p class="text-2xl font-black">Rp
                                        {{ number_format($comparisonData['product_b']->total_revenue, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Comparison Chart -->
                <div class="h-[400px] w-full mt-10">
                    <canvas id="comparisonChart"></canvas>
                </div>
            @else
                <div class="bg-gray-50 p-12 rounded-[2.5rem] border-2 border-dashed border-gray-100 text-center">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Pilih dua produk di atas untuk
                        melihat perbandingan tren penjualan</p>
                </div>
            @endif
        </div>

    </div>

    @if ($comparisonData)
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('comparisonChart').getContext('2d');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(array_column($comparisonData['timeline'], 'label')) !!},
                        datasets: [{
                                label: '{{ $comparisonData['product_a']->product->name }}',
                                data: {!! json_encode(array_column($comparisonData['timeline'], 'a_qty')) !!},
                                borderColor: '#000000',
                                backgroundColor: 'rgba(0, 0, 0, 0.05)',
                                borderWidth: 4,
                                pointBackgroundColor: '#000000',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                tension: 0.4,
                                fill: true
                            },
                            {
                                label: '{{ $comparisonData['product_b']->product->name }}',
                                data: {!! json_encode(array_column($comparisonData['timeline'], 'b_qty')) !!},
                                borderColor: '#F7D1D1',
                                backgroundColor: 'rgba(247, 209, 209, 0.4)',
                                borderWidth: 4,
                                pointBackgroundColor: '#F7D1D1',
                                pointBorderColor: '#000',
                                pointBorderWidth: 2,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                tension: 0.4,
                                fill: true
                            }
                        ]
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
                                position: 'top',
                                align: 'end',
                                labels: {
                                    usePointStyle: true,
                                    padding: 25,
                                    font: {
                                        size: 11,
                                        weight: 'bold',
                                        family: "'Inter', sans-serif"
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#ffffff',
                                titleColor: '#000000',
                                bodyColor: '#6b7280',
                                borderColor: '#f3f4f6',
                                borderWidth: 1,
                                padding: 15,
                                displayColors: true,
                                usePointStyle: true,
                                titleFont: {
                                    size: 13,
                                    weight: '900'
                                },
                                bodyFont: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    borderDash: [5, 5],
                                    color: '#f3f4f6'
                                },
                                ticks: {
                                    stepSize: 1,
                                    font: {
                                        size: 11,
                                        weight: 'bold'
                                    },
                                    color: '#9ca3af'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        size: 10,
                                        weight: 'bold'
                                    },
                                    color: '#9ca3af'
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
@endsection
