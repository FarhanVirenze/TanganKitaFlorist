<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns="http://www.w3.org/TR/REC-html40">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <style>
        .title {
            font-size: 16pt;
            font-weight: bold;
            color: #111827;
        }

        .header {
            background-color: #f3f4f6;
            font-weight: bold;
            color: #4b5563;
        }

        .currency {
            mso-number-format: "\#\,\#\#0";
        }

        .number {
            mso-number-format: "0";
        }

        .border {
            border: 0.5pt solid #e5e7eb;
        }

        .pink {
            color: #db2777;
        }

        .moss {
            color: #365314;
        }

        .label {
            font-size: 9pt;
            color: #6b7280;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td colspan="4" class="title">TANGAN KITA FLORIST - LAPORAN ANALISIS PENJUALAN</td>
        </tr>
        <tr>
            <td colspan="4">Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td></td>
        </tr>

        <!-- Filter Info -->
        <tr class="header">
            <td colspan="4">INFORMASI LAPORAN & FILTER</td>
        </tr>
        <tr>
            <td class="label">Metode Filter</td>
            <td colspan="3">: {{ ucfirst($period) }}</td>
        </tr>
        <tr>
            <td class="label">Rentang Waktu</td>
            <td colspan="3">: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} -
                {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td></td>
        </tr>

        <!-- Ringkasan Statistik -->
        <tr class="header">
            <td colspan="4">1. RINGKASAN KINERJA (TABULAR)</td>
        </tr>
        <tr class="header">
            <td colspan="2">Indikator</td>
            <td colspan="2">Nilai</td>
        </tr>
        <tr>
            <td colspan="2">Total Pendapatan Kotor</td>
            <td colspan="2" class="currency">{{ $stats['total_revenue'] }}</td>
        </tr>
        <tr>
            <td colspan="2">Total Transaksi Berhasil</td>
            <td colspan="2" class="number">{{ $stats['total_transactions'] }}</td>
        </tr>
        <tr>
            <td colspan="2">Pesanan Custom (Buket Sendiri)</td>
            <td colspan="2" class="number">{{ $stats['custom_orders'] }}</td>
        </tr>
        <tr>
            <td colspan="2">Pesanan Ready-Made (Produk Jadi)</td>
            <td colspan="2" class="number">{{ $stats['ready_made_orders'] }}</td>
        </tr>
        <tr>
            <td></td>
        </tr>

        <!-- Distribusi Pembayaran -->
        <tr class="header">
            <td colspan="4">2. DISTRIBUSI METODE PEMBAYARAN</td>
        </tr>
        <tr class="header">
            <td>Metode Pembayaran</td>
            <td>Jumlah Transaksi</td>
            <td colspan="2">Kontribusi (%)</td>
        </tr>
        @foreach ($paymentMethods as $m)
            <tr>
                <td>{{ $m->label }}</td>
                <td class="number">{{ $m->count }}</td>
                <td colspan="2">{{ round(($m->count / max(1, $stats['total_transactions'])) * 100, 1) }}%</td>
            </tr>
        @endforeach
        <tr>
            <td></td>
        </tr>

        <!-- Tren Penjualan -->
        <tr class="header">
            <td colspan="4">3. TREN PENJUALAN HARIAN (15 DATA TERAKHIR)</td>
        </tr>
        <tr class="header">
            <td>Waktu / Label</td>
            <td>Transaksi</td>
            <td colspan="2">Pendapatan</td>
        </tr>
        @foreach (array_slice($timelineData, -15) as $data)
            <tr>
                <td>{{ $data['label'] }}</td>
                <td class="number">{{ $data['count'] }}</td>
                <td colspan="2" class="currency">{{ $data['revenue'] }}</td>
            </tr>
        @endforeach
        <tr>
            <td></td>
        </tr>

        <!-- Perbandingan -->
        @if ($comparison)
            <tr class="header">
                <td colspan="4">4. ANALISIS PERBANDINGAN PERIODE</td>
            </tr>
            <tr class="header">
                <td>Indikator</td>
                <td>Periode Utama</td>
                <td>Periode Pembanding</td>
                <td>Pertumbuhan</td>
            </tr>
            <tr>
                <td>Total Pendapatan</td>
                <td class="currency">{{ $comparison['p1']['total_revenue'] }}</td>
                <td class="currency">{{ $comparison['p2']['total_revenue'] }}</td>
                @php
                    $diff = $comparison['p1']['total_revenue'] - $comparison['p2']['total_revenue'];
                    $percent =
                        $comparison['p2']['total_revenue'] > 0
                            ? ($diff / $comparison['p2']['total_revenue']) * 100
                            : 100;
                @endphp
                <td class="number">{{ round($percent, 1) }}%</td>
            </tr>
            <tr>
                <td>Total Transaksi</td>
                <td class="number">{{ $comparison['p1']['total_transactions'] }}</td>
                <td class="number">{{ $comparison['p2']['total_transactions'] }}</td>
                <td>-</td>
            </tr>
        @endif

        <tr>
            <td></td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: center; font-size: 8pt; color: #9ca3af; font-style: italic;">
                © {{ date('Y') }} TanganKita Florist - Laporan Digital Terverifikasi
            </td>
        </tr>
    </table>
</body>

</html>
