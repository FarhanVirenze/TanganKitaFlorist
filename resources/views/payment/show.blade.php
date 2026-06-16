@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-8">
            <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Form Pembayaran</h1>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden mb-8">
            <div class="p-6 bg-gray-50 border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            @if ($order->type == 'ready_made')
                                {{ $order->orderItems->first()->product->name ?? 'Ready-Made Bouquet' }}
                                <span
                                    class="ml-1 text-xs font-bold bg-black text-white px-2 py-0.5 rounded-full">x{{ $order->orderItems->sum('quantity') }}</span>
                            @else
                                Custom Bouquet
                                <span
                                    class="ml-1 text-xs font-bold bg-black text-white px-2 py-0.5 rounded-full">x{{ $order->orderItems->sum('quantity') }}</span>
                            @endif
                        </h2>
                        <p class="text-xs text-gray-600 font-medium mt-1">Informasi Pesanan</p>
                        <div class="mt-2 text-xs text-gray-500 space-y-1">
                            <p>Nama: {{ $order->user->name }}</p>
                            <p>Email: {{ $order->user->email }}</p>
                            <p>No Telepon: {{ $order->user->phone ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="text-right text-xs text-gray-500">
                        <p>{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                        <p class="mt-1">Deadline: {{ $order->created_at->addDay()->format('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h3 class="text-sm font-bold text-gray-900 mb-4">Pilih Metode Pembayaran</h3>

                <form action="{{ route('payment.process', $order) }}" method="POST" id="payment-form">
                    @csrf
                    <div class="space-y-4">
                        <!-- Transfer Bank -->
                        <label
                            class="relative flex items-center justify-between border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-black transition-colors bg-white">
                            <div class="flex items-center">
                                <input type="radio" name="payment_method" value="transfer_bank" checked
                                    class="h-4 w-4 text-black border-gray-300 focus:ring-black">
                                <span class="ml-3 block text-sm font-medium text-gray-900">Transfer Bank <span
                                        class="block text-xs text-gray-500 font-normal">BCA, BNI, Mandiri</span></span>
                            </div>
                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                        </label>

                        <!-- QRIS -->
                        <label
                            class="relative flex items-center justify-between border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-black transition-colors bg-white">
                            <div class="flex items-center">
                                <input type="radio" name="payment_method" value="qris"
                                    class="h-4 w-4 text-black border-gray-300 focus:ring-black">
                                <span class="ml-3 block text-sm font-medium text-gray-900">QRIS <span
                                        class="block text-xs text-gray-500 font-normal">Scan QR dengan aplikasi
                                        apapun</span></span>
                            </div>
                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                </path>
                            </svg>
                        </label>

                        <!-- E-Wallet -->
                        <label
                            class="relative flex items-center justify-between border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-black transition-colors bg-white">
                            <div class="flex items-center">
                                <input type="radio" name="payment_method" value="e_wallet"
                                    class="h-4 w-4 text-black border-gray-300 focus:ring-black">
                                <span class="ml-3 block text-sm font-medium text-gray-900">E-Wallet <span
                                        class="block text-xs text-gray-500 font-normal">GoPay, OVO, DANA,
                                        ShopeePay</span></span>
                            </div>
                            <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z">
                                </path>
                            </svg>
                        </label>
                    </div>

                    <div class="mt-8 bg-gray-50 -mx-6 px-6 py-6 border-t border-gray-200">
                        <h3 class="text-sm font-bold text-gray-900 mb-4">Rincian Pembayaran</h3>
                        <div class="flex justify-between text-xs text-gray-600 mb-2">
                            <span>Subtotal Produk</span>
                            <span>Rp {{ number_format($order->total_price + $order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="flex justify-between text-xs font-bold text-pink-600 mb-2">
                                <span>Diskon Pembelian Pertama</span>
                                <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-xs text-gray-600 mb-2">
                            <span>Biaya Admin</span>
                            <span>Rp 2.500</span>
                        </div>
                        <div
                            class="flex justify-between text-base font-bold text-gray-900 mt-4 border-t border-gray-200 pt-4">
                            <span>Total Pembayaran</span>
                            <span>Rp {{ number_format($order->total_price + 2500, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-gray-200 rounded-lg p-4 mb-8 flex items-start text-xs text-gray-700">
            <svg class="h-5 w-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <p class="font-bold mb-1">Dengan melanjutkan, Anda menyetujui:</p>
                <ul class="list-disc ml-4 space-y-0.5">
                    <li>Pesanan tidak dapat dibatalkan</li>
                    <li>Dana akan dikembalikan jika stok habis</li>
                </ul>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('checkout.index') }}"
                class="w-1/2 mr-2 text-center text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-md py-3 hover:bg-gray-50">
                Kembali
            </a>
            <button type="submit" form="payment-form"
                class="w-1/2 ml-2 text-center text-sm font-bold text-white bg-black rounded-md py-3 hover:bg-gray-800 flex items-center justify-center">
                Bayar Sekarang
                <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </button>
        </div>
    </div>
@endsection
