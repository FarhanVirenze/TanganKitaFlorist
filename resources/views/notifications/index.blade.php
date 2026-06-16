@extends('layouts.florist')

@section('title', 'Notifikasi')

@section('content')
    <div class="space-y-10">
        <!-- Header area -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900">Notifikasi</h2>
                <p class="text-gray-400 text-sm font-bold mt-1">Pantau semua notifikasi dan aktivitas pesanan</p>
            </div>

            <form action="{{ route('florist.notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-8 py-4 bg-white text-gray-900 text-[11px] font-bold rounded-2xl border border-gray-100 hover:shadow-xl transition-all">
                    Tandai Semua Sudah Dibaca
                </button>
            </form>
        </div>

        <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="divide-y divide-gray-50">
                @forelse ($notifications as $notif)
                    <div
                        class="p-10 flex items-start justify-between {{ $notif->read_at ? 'bg-white' : 'bg-gray-50' }} hover:bg-white transition-all group">
                        <div class="flex gap-8 items-start">
                            <div
                                class="w-16 h-16 rounded-3xl flex items-center justify-center shrink-0 shadow-sm 
                                @if ($notif->type == 'payment_received') bg-green-50 text-green-500
                                @elseif($notif->type == 'new_order') bg-blue-50 text-blue-500
                                @elseif($notif->type == 'status_changed') bg-purple-50 text-purple-500
                                @elseif($notif->type == 'stock_low') bg-red-100 text-red-600
                                @elseif($notif->type == 'deadline_reminder') bg-yellow-50 text-yellow-600
                                @elseif($notif->type == 'deadline_overdue') bg-red-50 text-red-600
                                @elseif($notif->type == 'order_picked_up') bg-emerald-50 text-emerald-600
                                @else bg-gray-50 text-gray-400 @endif">
                                @if ($notif->type == 'payment_received')
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @elseif ($notif->type == 'new_order')
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                @elseif ($notif->type == 'status_changed')
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                @elseif ($notif->type == 'stock_low')
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                @elseif ($notif->type == 'deadline_reminder')
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @elseif ($notif->type == 'deadline_overdue')
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @elseif ($notif->type == 'order_picked_up')
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @else
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <h4 class="text-xl font-extrabold text-gray-900">{{ $notif->title }}</h4>
                                <p class="text-sm font-bold text-gray-400 leading-relaxed">{{ $notif->message }}</p>
                                <div class="flex items-center gap-4 pt-2">
                                    <p class="text-[10px] text-gray-300 font-bold uppercase tracking-widest">
                                        {{ $notif->created_at->diffForHumans() }}</p>
                                    @if (!$notif->read_at)
                                        <div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                                        <p class="text-[10px] text-blue-500 font-bold uppercase tracking-widest">Baru</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            @if ($notif->order_id)
                                <a href="{{ route('florist.orders.show', $notif->order_id) }}"
                                    class="px-8 py-3.5 bg-gray-900 text-white text-[11px] font-bold rounded-2xl shadow-lg hover:bg-black transition-all">Lihat
                                    Pesanan</a>
                            @endif

                            @if (!$notif->read_at)
                                <form action="{{ route('florist.notifications.read', $notif) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="p-3.5 bg-white border border-gray-100 text-gray-400 hover:text-gray-900 rounded-2xl shadow-sm transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-40 text-center">
                        <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8">
                            <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest">Belum ada notifikasi</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $notifications->links() }}
        </div>
    </div>
@endsection
