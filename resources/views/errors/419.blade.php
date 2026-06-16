@extends('errors.minimal')

@section('title', 'Halaman Kedaluwarsa')
@section('code', '419')
@section('message', 'Halaman Kedaluwarsa')
@section('description', 'Sesi Anda telah berakhir karena terlalu lama tidak ada aktivitas. Silakan segarkan halaman
    untuk melanjutkan browsing.')

@section('icon')
    <svg class="w-20 h-20 text-baby-pink-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        <path d="M12 22C12 22 10 18 6 18C2 18 2 22 2 22" class="text-moss-400 opacity-40" />
    </svg>
@endsection
