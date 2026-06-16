<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $order->order_number }} - TanganKita Florist</title>
    <link href="https://fonts.bunny.net/css?family=jetbrains-mono:400,500,600,700&family=instrument-sans:400,500,600,700"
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

            .receipt-container {
                box-shadow: none !important;
                border: none !important;
                margin: 0 auto !important;
            }
        }

        @page {
            size: 80mm auto;
            margin: 5mm;
        }

        .receipt-font {
            font-family: 'JetBrains Mono', 'Courier New', monospace;
        }

        .dashed-line {
            border-top: 1px dashed #9ca3af;
        }

        .dotted-line {
            border-top: 2px dotted #d1d5db;
        }
    </style>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-gray-200 font-sans antialiased min-h-screen py-8">
    <!-- Action Buttons -->
    <div class="no-print max-w-sm mx-auto px-4 mb-6">
        <a href="{{ Auth::user()->hasAnyRole(['owner', 'florist']) ? route('florist.orders.show', $order) : route('orders.index') }}"
            class="flex items-center text-gray-600 hover:text-gray-900 font-medium mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
        <div class="flex gap-3">
            <button onclick="window.print()"
                class="flex-1 flex items-center justify-center gap-2 bg-gray-900 text-white px-4 py-3 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak
            </button>
            <button onclick="exportPDF()"
                class="flex-1 flex items-center justify-center gap-2 bg-pink-600 text-white px-4 py-3 rounded-lg font-medium hover:bg-pink-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export PDF
            </button>
        </div>
    </div>

    <!-- Receipt Container -->
    <div id="receipt"
        class="receipt-container max-w-sm mx-auto bg-white rounded-lg shadow-xl border border-gray-300 overflow-hidden">
        <!-- Header -->
        <div class="px-6 pt-6 pb-4 text-center border-b-2 border-dashed border-gray-300">
            <div class="text-3xl mb-1">🌸</div>
            <h1 class="text-xl font-bold text-gray-900 receipt-font">TanganKita Florist</h1>
            <p class="text-xs text-gray-500 mt-1">Area UMY, Kasihan, Bantul</p>
            <p class="text-xs text-gray-500">WA: 0878-1718-4079</p>
        </div>

        <!-- Success Badge -->
        @if (session('success'))
            <div class="bg-green-50 px-6 py-3 text-center">
                <span class="inline-flex items-center text-green-700 text-sm font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Pembayaran Dikonfirmasi!
                </span>
            </div>
        @endif

        <!-- Invoice Info -->
        <div class="px-6 py-4 receipt-font text-xs">
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">No. Invoice</span>
                <span class="font-bold text-gray-900">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">Tanggal</span>
                <span class="text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">Kasir</span>
                <span class="text-gray-900">System</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Pelanggan</span>
                <span class="text-gray-900">{{ $order->user->name }}</span>
            </div>
        </div>

        <div class="dashed-line mx-6"></div>

        <!-- Order Items -->
        <div class="px-6 py-4 receipt-font text-xs">
            @foreach ($order->orderItems as $item)
                <div class="mb-3">
                    <div class="font-bold text-gray-900 mb-1">
                        @if ($order->type == 'ready_made' && $item->product)
                            {{ $item->product->name }}
                        @else
                            Custom Bouquet
                        @endif
                    </div>
                    @if ($order->type == 'custom')
                        @php
                            $details = is_string($item->custom_details)
                                ? json_decode($item->custom_details, true)
                                : $item->custom_details;
                        @endphp
                        @if ($details)
                            <div class="text-gray-500 text-[10px] mb-1">
                                {{ $details['flower'] ?? '-' }} | {{ $details['color'] ?? '-' }}<br>
                                {{ $details['size'] ?? '-' }} | {{ $details['paper'] ?? '-' }}
                            </div>
                        @endif
                    @else
                        @if ($item->product)
                            <div class="text-gray-500 text-[10px] mb-1">
                                {{ $item->product->flower_type }} | {{ $item->product->color }}<br>
                                {{ $item->product->size }}
                            </div>
                        @endif
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ $item->quantity }} x Rp
                            {{ number_format($item->price / $item->quantity, 0, ',', '.') }}</span>
                        <span class="font-medium text-gray-900">Rp
                            {{ number_format($item->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="dashed-line mx-6"></div>

        <!-- Totals -->
        <div class="px-6 py-4 receipt-font text-xs">
            <div class="flex justify-between mb-1">
                <span class="text-gray-600">Subtotal</span>
                <span class="text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Biaya Admin</span>
                <span class="text-gray-900">Rp 2.500</span>
            </div>
            <div class="dotted-line mb-2"></div>
            <div class="flex justify-between text-sm font-bold">
                <span class="text-gray-900">TOTAL</span>
                <span class="text-gray-900">Rp {{ number_format($order->total_price + 2500, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="dashed-line mx-6"></div>

        <!-- Payment Info -->
        <div class="px-6 py-4 receipt-font text-xs">
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">Metode Bayar</span>
                <span class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? '-')) }}</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="text-gray-500">Status</span>
                <span class="font-bold {{ $order->status == 'completed' ? 'text-green-600' : 'text-yellow-600' }}">
                    {{ strtoupper(str_replace('_', ' ', $order->status)) }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Pickup</span>
                <span
                    class="text-gray-900">{{ $order->pickup_date ? $order->pickup_date->format('d/m/Y') : '-' }}</span>
            </div>
        </div>

        <!-- Card Message -->
        @if ($order->card_message)
            <div class="dashed-line mx-6"></div>
            <div class="px-6 py-4 text-center">
                <p class="text-[10px] text-gray-400 uppercase tracking-wider mb-1">Pesan di Kartu</p>
                <p class="text-xs text-gray-700 italic receipt-font">"{{ $order->card_message }}"</p>
            </div>
        @endif

        <!-- Footer -->
        <div class="dashed-line mx-6"></div>
        <div class="px-6 py-6 text-center">
            <p class="text-xs text-gray-600 font-medium mb-1">Terima Kasih!</p>
            <p class="text-[10px] text-gray-400">Simpan struk ini sebagai bukti transaksi</p>
            <p class="text-[10px] text-gray-400 mt-2">{{ now()->format('d/m/Y H:i:s') }}</p>

            <!-- Barcode-like decoration -->
            <div class="mt-4 flex justify-center gap-[2px]">
                @for ($i = 0; $i < 40; $i++)
                    <div class="w-[2px] bg-gray-800" style="height: {{ rand(15, 30) }}px;"></div>
                @endfor
            </div>
            <p class="text-[8px] text-gray-400 mt-1 receipt-font">{{ $order->order_number }}</p>
        </div>
    </div>

    <!-- Thank You Message -->
    <div class="no-print max-w-sm mx-auto px-4 mt-6 text-center text-gray-500 text-sm">
        <p>Terima kasih telah berbelanja di <span class="font-bold text-gray-700">TanganKita Florist</span>! 🌸</p>
    </div>

    <script>
        function exportPDF() {
            const element = document.getElementById('receipt');
            const opt = {
                margin: 5,
                filename: 'Struk_{{ $order->order_number }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    useCORS: true
                },
                jsPDF: {
                    unit: 'mm',
                    format: [80, 200],
                    orientation: 'portrait'
                }
            };

            // Show loading state
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML =
                '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Mengunduh...';
            btn.disabled = true;

            html2pdf().set(opt).from(element).save().then(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        }
    </script>
</body>

</html>
