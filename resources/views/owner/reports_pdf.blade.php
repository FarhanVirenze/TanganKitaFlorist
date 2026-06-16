<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan - TanganKita Florist</title>
    <link href="https://fonts.bunny.net/css?family=jetbrains-mono:400,700&family=instrument-sans:400,700,800"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
        }

        .report-font {
            font-family: 'JetBrains Mono', monospace;
        }

        .premium-border {
            border: 1px solid #e5e7eb;
        }
    </style>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-gray-50 antialiased py-10 px-4">
    <!-- Action Buttons -->
    <div class="no-print max-w-4xl mx-auto mb-8 flex justify-between items-center">
        <a href="{{ route('owner.reports', ['period' => $period, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
            class="flex items-center text-gray-600 hover:text-gray-900 font-bold text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Dashboard
        </a>
        <div class="flex gap-4">
            <button onclick="window.print()"
                class="bg-gray-900 text-white px-6 py-3 rounded-2xl font-bold text-sm hover:bg-black transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Laporan
            </button>
            <button onclick="exportPDF()"
                class="bg-baby-pink-500 text-white px-6 py-3 rounded-2xl font-bold text-sm hover:bg-baby-pink-600 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export PDF
            </button>
        </div>
    </div>

    <!-- Main Report Container -->
    <div id="report-content"
        class="max-w-4xl mx-auto bg-white rounded-[3rem] shadow-2xl overflow-hidden premium-border p-12">
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-gray-100 pb-10 mb-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-4xl">🌸</span>
                    <h1 class="text-2xl font-black text-gray-900 tracking-tight">TanganKita Florist</h1>
                </div>
                <p class="text-sm text-gray-500 font-bold uppercase tracking-widest">Laporan Analisis Penjualan</p>
                <div class="mt-4 flex flex-col gap-1 text-xs text-gray-400 font-medium">
                    <p>Area UMY, Kasihan, Bantul, DIY</p>
                    <p>WA: 0878-1718-4079 | tangankitaflorist.com</p>
                </div>
            </div>
            <div class="text-right">
                <div class="inline-block bg-moss-50 px-4 py-2 rounded-xl mb-4">
                    <span class="text-[10px] font-black text-moss-600 uppercase tracking-widest">Periode:
                        {{ ucfirst($period) }}</span>
                </div>
                <p class="text-lg font-black text-gray-900">
                    {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} -
                    {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                </p>
                <p class="text-xs text-gray-400 mt-1 font-medium">Dicetak pada:
                    {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>

        <!-- Active Filter Info -->
        <div class="bg-gray-50 rounded-2xl p-6 mb-10 border border-gray-100">
            <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Filter Aktif</h4>
            <div class="flex flex-wrap gap-6 text-sm">
                <div>
                    <span class="text-gray-400 font-bold italic">Metode Filter:</span>
                    <span class="text-gray-900 font-black ml-1">{{ ucfirst($period) }}</span>
                </div>
                <div>
                    <span class="text-gray-400 font-bold italic">Rentang Waktu:</span>
                    <span class="text-gray-900 font-black ml-1">
                        {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} -
                        {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Summary Statistics Table -->
        <div class="mb-12">
            <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6 px-1">Ringkasan Statistik</h4>
            <div class="bg-white border border-gray-100 rounded-[2.5rem] overflow-hidden shadow-sm">
                <table class="w-full">
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td
                                class="px-8 py-5 bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest w-1/3">
                                Total Pendapatan</td>
                            <td class="px-8 py-5 text-xl font-black text-gray-900">Rp
                                {{ number_format($stats['total_revenue'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td
                                class="px-8 py-5 bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                Total Transaksi</td>
                            <td class="px-8 py-5 text-xl font-black text-gray-900">
                                {{ number_format($stats['total_transactions']) }} Pesanan</td>
                        </tr>
                        <tr>
                            <td
                                class="px-8 py-5 bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                Pesanan Custom</td>
                            <td class="px-8 py-5 text-lg font-black text-indigo-600 italic">
                                {{ number_format($stats['custom_orders']) }}
                                ({{ round(($stats['custom_orders'] / max(1, $stats['total_transactions'])) * 100, 1) }}%)
                            </td>
                        </tr>
                        <tr>
                            <td
                                class="px-8 py-5 bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                                Pesanan Ready-Made</td>
                            <td class="px-8 py-5 text-lg font-black text-rose-600 italic">
                                {{ number_format($stats['ready_made_orders']) }}
                                ({{ round(($stats['ready_made_orders'] / max(1, $stats['total_transactions'])) * 100, 1) }}%)
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment Distribution -->
        <div class="mb-12">
            <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6 px-1">Distribusi Metode
                Pembayaran</h4>
            <div class="bg-white border border-gray-100 rounded-[2.5rem] overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50">
                            <th
                                class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                Metode</th>
                            <th
                                class="px-8 py-5 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                Jumlah Transaksi</th>
                            <th
                                class="px-8 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($paymentMethods as $m)
                            <tr>
                                <td class="px-8 py-5 text-sm font-black text-gray-900 italic">{{ $m->label }}</td>
                                <td class="px-8 py-5 text-center text-sm font-black text-gray-900">{{ $m->count }}
                                </td>
                                <td class="px-8 py-5 text-right text-sm font-black text-moss-600 italic">
                                    {{ round(($m->count / max(1, $stats['total_transactions'])) * 100, 1) }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Timeline Summary -->
        <div class="mb-12">
            <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6 px-1">Tren Penjualan Harian</h4>
            <div class="bg-white border border-gray-100 rounded-[2.5rem] overflow-hidden shadow-sm">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-gray-50">
                            <th
                                class="px-8 py-5 text-left font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                Waktu/Hari</th>
                            <th
                                class="px-8 py-5 text-center font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                Transaksi</th>
                            <th
                                class="px-8 py-5 text-right font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach (array_slice($timelineData, -15) as $data)
                            <tr>
                                <td class="px-8 py-4 font-bold text-gray-600">{{ $data['label'] }}</td>
                                <td class="px-8 py-4 text-center font-black text-gray-900">{{ $data['count'] }}</td>
                                <td class="px-8 py-4 text-right font-black text-gray-900 italic">Rp
                                    {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if (count($timelineData) > 15)
                    <p class="text-[10px] text-gray-400 italic text-center py-4 bg-gray-50 border-t border-gray-100">
                        ...menampilkan 15 data terbaru dari periode ini</p>
                @endif
            </div>
        </div>

        <!-- Comparison Result if available -->
        @if ($comparison)
            <div class="bg-gray-900 rounded-[3rem] p-10 text-white shadow-xl">
                <h4 class="text-xs font-black text-white/50 uppercase tracking-widest mb-8">Hasil Perbandingan Periode
                </h4>
                <table class="w-full text-white">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="pb-4 text-left text-[10px] font-black text-white/40 uppercase tracking-widest">
                                Indikator</th>
                            <th
                                class="pb-4 text-center text-[10px] font-black text-white/40 uppercase tracking-widest">
                                Periode Utama</th>
                            <th class="pb-4 text-right text-[10px] font-black text-white/40 uppercase tracking-widest">
                                Periode Pembanding</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <tr>
                            <td class="py-5 text-xs font-bold text-white/60">Total Pendapatan</td>
                            <td class="py-5 text-center font-black">Rp
                                {{ number_format($comparison['p1']['total_revenue'], 0, ',', '.') }}</td>
                            <td class="py-5 text-right font-black">Rp
                                {{ number_format($comparison['p2']['total_revenue'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="py-5 text-xs font-bold text-white/60">Total Transaksi</td>
                            <td class="py-5 text-center font-black">{{ $comparison['p1']['total_transactions'] }}
                                Transaksi</td>
                            <td class="py-5 text-right font-black">{{ $comparison['p2']['total_transactions'] }}
                                Transaksi</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-8 pt-8 border-t border-white/5 flex justify-between items-center">
                    @php
                        $diff = $comparison['p1']['total_revenue'] - $comparison['p2']['total_revenue'];
                        $percent =
                            $comparison['p2']['total_revenue'] > 0
                                ? ($diff / $comparison['p2']['total_revenue']) * 100
                                : 100;
                    @endphp
                    <p class="text-sm font-bold text-white/80 italic">Analisis Pertumbuhan:</p>
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-black {{ $diff >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            {{ $diff >= 0 ? '+' : '' }}{{ round($percent, 1) }}%
                        </span>
                        <svg class="w-6 h-6 {{ $diff >= 0 ? 'text-emerald-400' : 'text-rose-400' }}" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                d="{{ $diff >= 0 ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6' }}" />
                        </svg>
                    </div>
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="mt-16 pt-10 border-t border-gray-100 text-center">
            <p class="text-xs font-black text-gray-900 tracking-tight mb-2 uppercase">© {{ date('Y') }} TanganKita
                Florist Management System</p>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest italic">Dokumen ini dihasilkan
                secara otomatis oleh sistem</p>
        </div>
    </div>

    <script>
        function exportPDF() {
            const element = document.getElementById('report-content');
            const opt = {
                margin: [10, 10],
                filename: 'Laporan_Penjualan_{{ $startDate }}.pdf',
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

            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML =
                '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Generating...';
            btn.disabled = true;

            html2pdf().set(opt).from(element).save().then(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }
    </script>
</body>

</html>
