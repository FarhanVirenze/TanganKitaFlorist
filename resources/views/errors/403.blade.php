@extends('errors.minimal')

@section('title', 'Akses Dilarang')
@section('code', '403')
@section('message', 'Akses Dilarang')
@section('description', 'Maaf, Anda tidak memiliki izin untuk mengakses
    halaman ini.')

@section('icon')
    <svg class="w-20 h-20 text-moss-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        <circle cx="12" cy="12" r="10" class="text-baby-pink-300 opacity-20" fill="currentColor" />
    </svg>
@endsection
