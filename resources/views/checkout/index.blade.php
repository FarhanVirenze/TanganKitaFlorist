@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center mb-8">
            <a href="{{ url()->previous() }}" class="text-gray-500 hover:text-gray-700 mr-4">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Form Pemesan</h1>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
            @csrf
            <input type="hidden" name="type" value="{{ request('type') }}">
            <input type="hidden" name="product_id" value="{{ request('product_id') }}">
            <input type="hidden" name="total_price" value="{{ request('total_price') }}">
            <input type="hidden" name="custom_details" value="{{ request('custom_details') }}">
            <input type="hidden" name="quantity" value="{{ request('quantity', 1) }}">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden">
                <div class="p-6 space-y-8">

                    <!-- Data Customer -->
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900 mb-4">Data Customer</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Nama Lengkap</label>
                                <div class="relative">
                                    <input type="text" value="{{ Auth::user()->name }}" disabled
                                        class="block w-full bg-gray-50 border-gray-200 text-gray-500 rounded-md sm:text-sm p-3">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Email</label>
                                <div class="relative">
                                    <input type="text" value="{{ Auth::user()->email }}" disabled
                                        class="block w-full bg-gray-50 border-gray-200 text-gray-500 rounded-md sm:text-sm p-3">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">No. Telepon</label>
                                <div class="relative">
                                    <input type="text" value="{{ Auth::user()->phone ?? '-' }}" disabled
                                        class="block w-full {{ empty(Auth::user()->phone) ? 'bg-yellow-50 border-yellow-200' : 'bg-gray-50 border-gray-200' }} text-gray-500 rounded-md sm:text-sm p-3 transition-colors">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 {{ empty(Auth::user()->phone) ? 'text-yellow-500' : 'text-gray-400' }}"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="{{ empty(Auth::user()->phone) ? 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' : 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z' }}">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                                @if (empty(Auth::user()->phone))
                                    <div class="mt-2 bg-yellow-50 border border-yellow-200 rounded-lg p-3 flex gap-3">
                                        <span class="text-xl">⚠</span>
                                        <p class="text-[11px] text-yellow-800 leading-normal">
                                            <span class="font-bold block mb-0.5 uppercase tracking-tight">Nomor Telepon
                                                Belum Ada</span>
                                            Oops! Kami membutuhkan nomor telepon Anda untuk konfirmasi pesanan via WhatsApp.
                                            <a href="{{ route('profile.edit') }}"
                                                class="font-black underline decoration-yellow-400 hover:text-yellow-900 ml-1">
                                                Lengkapi Profil Sekarang &rarr;
                                            </a>
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal Pengambilan -->
                    <div>
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold text-gray-900 mb-4">Tanggal Pengambilan</h2>
                            <span class="text-red-500 text-xs">*</span>
                        </div>
                        <input type="datetime-local" name="pickup_date" id="pickup_date" required
                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black sm:text-sm p-3">

                        <!-- Info Box -->
                        @if (request('type') == 'custom')
                            <div class="mt-2 bg-gray-200 rounded-md p-3 flex items-start">
                                <svg class="h-5 w-5 text-gray-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-xs text-gray-700">Untuk buket custom, minimal 2 hari dari hari ini</p>
                            </div>
                        @else
                            <div class="mt-2 bg-gray-50 rounded-md p-3 flex items-start">
                                <svg class="h-5 w-5 text-gray-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-xs text-gray-700">Ready-made bouquet bisa diambil hari ini (selama jam
                                    operasional)</p>
                            </div>
                        @endif
                    </div>

                    <!-- Catatan Pesanan -->
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900 mb-4">Catatan Pesanan</h2>
                        <textarea name="notes" rows="3" placeholder="Contoh: Mohon buatkan bouquet untuk anniversary 5 tahun..."
                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black sm:text-sm p-3"></textarea>
                    </div>

                    <!-- Isi Ucapan Kartu -->
                    <div>
                        <div class="flex justify-between">
                            <h2 class="text-sm font-semibold text-gray-900 mb-4">Isi Ucapan Kartu</h2>
                            <span class="text-red-500 text-xs">*</span>
                        </div>
                        <textarea name="card_message" rows="3" placeholder="Tulis ucapan kartu Anda di sini..." required
                            class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black sm:text-sm p-3"></textarea>
                    </div>

                </div>

                <!-- Ringkasan Pesanan (Footer) -->
                <div class="bg-gray-50 px-6 py-6 border-t border-gray-200">
                    <h2 class="text-sm font-bold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>
                            @if (request('type') == 'ready_made' && isset($product))
                                {{ $product->name }}
                            @else
                                {{ request('type') == 'custom' ? 'Custom Bouquet' : 'Ready-Made' }}
                            @endif
                            <span
                                class="ml-1 text-[10px] font-bold bg-gray-200 px-1.5 py-0.5 rounded text-gray-700">x{{ request('quantity', 1) }}</span>
                        </span>
                        <span>Rp {{ number_format(request('total_price'), 0, ',', '.') }}</span>
                    </div>

                    @if ($isFirstOrder)
                        <div class="flex justify-between text-sm font-bold text-pink-600 mb-2">
                            <span>Diskon Pembelian Pertama (20%)</span>
                            <span>-Rp {{ number_format(request('total_price') * 0.2, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    @if (request('quantity', 1) > 1)
                        <div class="flex justify-end text-[10px] text-gray-400 -mt-1 mb-2">
                            (Rp {{ number_format(request('total_price') / request('quantity'), 0, ',', '.') }} / unit)
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-bold text-gray-900 mt-4 border-t border-gray-200 pt-4">
                        <span>Total</span>
                        <span>Rp
                            {{ number_format($isFirstOrder ? request('total_price') * 0.8 : request('total_price'), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-8 flex items-center justify-between">
                <a href="{{ url()->previous() }}"
                    class="text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-md px-8 py-3 hover:bg-gray-50">
                    Kembali
                </a>
                <button type="submit"
                    class="text-sm font-bold text-white bg-black rounded-md px-8 py-3 hover:bg-gray-800 flex items-center">
                    Lanjut ke Pembayaran
                    <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const type = "{{ request('type') }}";
            const pickupInput = document.getElementById('pickup_date');

            // Get current date/time in local ISO format (approximate)
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());

            if (type === 'custom') {
                // Min 2 days from now
                const minDate = new Date(now);
                minDate.setDate(minDate.getDate() + 2);
                pickupInput.min = minDate.toISOString().slice(0, 16);
            } else {
                // Same day allowed
                pickupInput.min = now.toISOString().slice(0, 16);
            }
        });
    </script>
@endsection
