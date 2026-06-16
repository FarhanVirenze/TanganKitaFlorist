@extends('errors.minimal')

@section('title', 'Layanan Tidak Tersedia')
@section('code', '503')
@section('message', 'Layanan Tidak Tersedia')
@section('description', 'Kami sedang menata ulang layanan kami. Harap tunggu
    sebentar, layanan akan segera kembali.')

@section('icon')
    <svg class="w-20 h-20 text-moss-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M11 11V9a2 2 0 00-2-2m2 4v4a2 2 0 104 0v-1m-4-3H9m2 0h4m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
        <path d="M14 10l2-2m0 0l2-2m-2 2l2 2m-2-2l-2-2" class="text-baby-pink-400" />
    </svg>
@endsection
