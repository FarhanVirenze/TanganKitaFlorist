<div id="report-printable-area" class="bg-white p-12 report-font" style="width: 800px; color: #111827;">
    <!-- Page Header -->
    <div
        style="display: flex; justify-content: space-between; align-items: start; border-bottom: 2px solid #f3f4f6; padding-bottom: 30px; margin-bottom: 30px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                <span style="font-size: 32px;">🌸</span>
                <h1 style="font-size: 24px; font-weight: 900; margin: 0;">TanganKita Florist</h1>
            </div>
            <p
                style="font-size: 10px; font-weight: 800; color: #6b7280; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">
                Laporan Analisis Penjualan Resmi</p>
            <div style="margin-top: 15px; font-size: 11px; color: #9ca3af; line-height: 1.5;">
                <p style="margin: 0;">Area UMY, Kasihan, Bantul, DIY</p>
                <p style="margin: 0;">WA: 0878-1718-4079 | tangankitaflorist.com</p>
            </div>
        </div>
        <div style="text-align: right;">
            <div
                style="background-color: #fce7f3; padding: 6px 12px; border-radius: 8px; display: inline-block; margin-bottom: 15px;">
                <span style="font-size: 10px; font-weight: 900; color: #db2777; text-transform: uppercase;">Periode:
                    {{ ucfirst($period) }}</span>
            </div>
            <p style="font-size: 16px; font-weight: 900; margin: 0;">
                {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} -
                {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
            </p>
            <p style="font-size: 10px; color: #9ca3af; margin-top: 5px;">Dicetak pada:
                {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>
    </div>

    <!-- Active Filter Section -->
    <div
        style="background-color: #f9fafb; border-radius: 16px; padding: 20px; border: 1px solid #f3f4f6; margin-bottom: 40px;">
        <h4
            style="font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 10px 0;">
            Detail Filter Laporan</h4>
        <table style="width: 100%; font-size: 12px; border-collapse: collapse;">
            <tr>
                <td style="padding: 4px 0; color: #6b7280; font-weight: bold; font-style: italic; width: 120px;">Tipe
                    Laporan:</td>
                <td style="padding: 4px 0; color: #111827; font-weight: 900;">Laporan Penjualan (Sales Analysis)</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #6b7280; font-weight: bold; font-style: italic;">Metode Filter:</td>
                <td style="padding: 4px 0; color: #111827; font-weight: 900;">{{ ucfirst($period) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #6b7280; font-weight: bold; font-style: italic;">Rentang Eksak:</td>
                <td style="padding: 4px 0; color: #111827; font-weight: 900;">
                    {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} sampai
                    {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</td>
            </tr>
        </table>
    </div>

    <!-- Summary Section (Tabular) -->
    <div style="margin-bottom: 40px;">
        <h4
            style="font-size: 12px; font-weight: 900; color: #111827; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 15px;">
            1. Ringkasan Kinerja Penjualan</h4>
        <table
            style="width: 100%; border-collapse: collapse; border: 1px solid #f3f4f6; border-radius: 16px; overflow: hidden;">
            <tr style="background-color: #f9fafb;">
                <th
                    style="padding: 15px; text-align: left; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                    Indikator Performa</th>
                <th
                    style="padding: 15px; text-align: right; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                    Nilai Akumulasi</th>
            </tr>
            <tr>
                <td style="padding: 15px; font-size: 12px; font-weight: bold; border-bottom: 1px solid #f3f4f6;">Total
                    Pendapatan Kotor</td>
                <td
                    style="padding: 15px; text-align: right; font-size: 16px; font-weight: 900; color: #059669; border-bottom: 1px solid #f3f4f6;">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="padding: 15px; font-size: 12px; font-weight: bold; border-bottom: 1px solid #f3f4f6;">Jumlah
                    Pesanan Berhasil</td>
                <td
                    style="padding: 15px; text-align: right; font-size: 16px; font-weight: 900; color: #111827; border-bottom: 1px solid #f3f4f6;">
                    {{ number_format($stats['total_transactions']) }} Pesanan</td>
            </tr>
            <tr>
                <td style="padding: 15px; font-size: 12px; font-weight: bold; border-bottom: 1px solid #f3f4f6;">Pesanan
                    Custom (Buketan Sendiri)</td>
                <td
                    style="padding: 15px; text-align: right; font-size: 14px; font-weight: 800; color: #4f46e5; border-bottom: 1px solid #f3f4f6;">
                    {{ number_format($stats['custom_orders']) }} <span
                        style="font-size: 10px; font-style: italic; color: #9ca3af; margin-left: 5px;">({{ round(($stats['custom_orders'] / max(1, $stats['total_transactions'])) * 100, 1) }}%)</span>
                </td>
            </tr>
            <tr>
                <td style="padding: 15px; font-size: 12px; font-weight: bold;">Pesanan Ready-Made (Produk Jadi)</td>
                <td style="padding: 15px; text-align: right; font-size: 14px; font-weight: 800; color: #db2777;">
                    {{ number_format($stats['ready_made_orders']) }} <span
                        style="font-size: 10px; font-style: italic; color: #9ca3af; margin-left: 5px;">({{ round(($stats['ready_made_orders'] / max(1, $stats['total_transactions'])) * 100, 1) }}%)</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Payment Section -->
    <div style="margin-bottom: 40px;">
        <h4
            style="font-size: 12px; font-weight: 900; color: #111827; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 15px;">
            2. Distribusi Metode Pembayaran</h4>
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #f3f4f6;">
            <thead>
                <tr style="background-color: #f9fafb;">
                    <th
                        style="padding: 15px; text-align: left; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                        Metode</th>
                    <th
                        style="padding: 15px; text-align: center; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                        Jumlah Transaksi</th>
                    <th
                        style="padding: 15px; text-align: right; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                        Kontribusi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($paymentMethods as $m)
                    <tr>
                        <td
                            style="padding: 12px 15px; font-size: 12px; font-weight: 800; color: #111827; border-bottom: 1px solid #f3f4f6; font-style: italic;">
                            {{ $m->label }}</td>
                        <td
                            style="padding: 12px 15px; text-align: center; font-size: 12px; font-weight: 800; color: #111827; border-bottom: 1px solid #f3f4f6;">
                            {{ $m->count }}</td>
                        <td
                            style="padding: 12px 15px; text-align: right; font-size: 12px; font-weight: 800; color: #059669; border-bottom: 1px solid #f3f4f6; font-style: italic;">
                            {{ round(($m->count / max(1, $stats['total_transactions'])) * 100, 1) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Timeline Section -->
    <div style="margin-bottom: 40px;">
        <h4
            style="font-size: 12px; font-weight: 900; color: #111827; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 15px;">
            3. Tren Penjualan Harian</h4>
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #f3f4f6;">
            <thead>
                <tr style="background-color: #f9fafb;">
                    <th
                        style="padding: 12px 15px; text-align: left; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                        Waktu / Tanggal</th>
                    <th
                        style="padding: 12px 15px; text-align: center; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                        Transaksi</th>
                    <th
                        style="padding: 12px 15px; text-align: right; font-size: 10px; font-weight: 900; color: #9ca3af; text-transform: uppercase; border-bottom: 1px solid #f3f4f6;">
                        Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach (array_slice($timelineData, -15) as $data)
                    <tr>
                        <td
                            style="padding: 10px 15px; font-size: 11px; font-weight: bold; color: #4b5563; border-bottom: 1px solid #f3f4f6;">
                            {{ $data['label'] }}</td>
                        <td
                            style="padding: 10px 15px; text-align: center; font-size: 11px; font-weight: 800; color: #111827; border-bottom: 1px solid #f3f4f6;">
                            {{ $data['count'] }}</td>
                        <td
                            style="padding: 10px 15px; text-align: right; font-size: 11px; font-weight: 800; color: #111827; border-bottom: 1px solid #f3f4f6; font-style: italic;">
                            Rp {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if (count($timelineData) > 15)
            <p style="font-size: 9px; color: #9ca3af; font-style: italic; text-align: center; margin-top: 10px;">*
                Menampilkan 15 data terbaru dari periode yang dipilih</p>
        @endif
    </div>

    <!-- Comparison Section -->
    @if ($comparison)
        <div style="background-color: #111827; border-radius: 20px; padding: 30px; margin-top: 50px; color: white;">
            <h4
                style="font-size: 10px; font-weight: 900; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 25px;">
                4. Hasil Analisis Perbandingan</h4>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <th
                            style="padding-bottom: 12px; text-align: left; font-size: 9px; font-weight: 900; color: rgba(255,255,255,0.4); text-transform: uppercase;">
                            Indikator</th>
                        <th
                            style="padding-bottom: 12px; text-align: center; font-size: 9px; font-weight: 900; color: rgba(255,255,255,0.4); text-transform: uppercase;">
                            Periode Utama</th>
                        <th
                            style="padding-bottom: 12px; text-align: right; font-size: 9px; font-weight: 900; color: rgba(255,255,255,0.4); text-transform: uppercase;">
                            Periode Banding</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="padding: 15px 0; font-size: 11px; font-weight: bold; color: rgba(255,255,255,0.6);">
                            Total Pendapatan</td>
                        <td style="padding: 15px 0; text-align: center; font-size: 14px; font-weight: 900;">Rp
                            {{ number_format($comparison['p1']['total_revenue'], 0, ',', '.') }}</td>
                        <td style="padding: 15px 0; text-align: right; font-size: 14px; font-weight: 900;">Rp
                            {{ number_format($comparison['p2']['total_revenue'], 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 15px 0; font-size: 11px; font-weight: bold; color: rgba(255,255,255,0.6);">
                            Total Transaksi</td>
                        <td style="padding: 15px 0; text-align: center; font-size: 14px; font-weight: 900;">
                            {{ $comparison['p1']['total_transactions'] }} Transaksi</td>
                        <td style="padding: 15px 0; text-align: right; font-size: 14px; font-weight: 900;">
                            {{ $comparison['p2']['total_transactions'] }} Transaksi</td>
                    </tr>
                </tbody>
            </table>
            <div
                style="margin-top: 25px; padding-top: 20px; border-t: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center;">
                @php
                    $diff = $comparison['p1']['total_revenue'] - $comparison['p2']['total_revenue'];
                    $percent =
                        $comparison['p2']['total_revenue'] > 0
                            ? ($diff / $comparison['p2']['total_revenue']) * 100
                            : 100;
                @endphp
                <span
                    style="font-size: 12px; font-weight: bold; color: rgba(255,255,255,0.8); font-style: italic;">Status
                    Pertumbuhan:</span>
                <span style="font-size: 18px; font-weight: 900; color: {{ $diff >= 0 ? '#34d399' : '#f87171' }};">
                    {{ $diff >= 0 ? '+' : '' }}{{ round($percent, 1) }}%
                </span>
            </div>
        </div>
    @endif

    <!-- Report Footer -->
    <div style="margin-top: 60px; padding-top: 25px; border-top: 1px solid #f3f4f6; text-align: center;">
        <p style="font-size: 10px; font-weight: 900; color: #111827; text-transform: uppercase; margin-bottom: 5px;">©
            {{ date('Y') }} TanganKita Florist Management System</p>
        <p
            style="font-size: 9px; color: #9ca3af; font-weight: bold; text-transform: uppercase; letter-spacing: 0.1em; font-style: italic;">
            Laporan Digital - Keaslian Terverifikasi Sistem</p>
    </div>
</div>
