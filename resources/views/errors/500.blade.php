@extends('errors.minimal')

@section('title', 'Kesalahan Server')
@section('code', '500')
@section('message', 'Kesalahan Server')
@section('description', 'Aduh! Sepertinya ada sedikit gangguan di sistem kami. Tim kami sedang bekerja keras
    memperbaikinya agar bagus kembali.')

@section('icon')
    <svg class="w-20 h-20 text-moss-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M11 4H4C2.89543 4 2 4.89543 2 6V20C2 21.1046 2.89543 22 4 22H18C19.1046 22 20 21.1046 20 20V13" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M18.5 2.5C19.3284 1.67157 20.6716 1.67157 21.5 2.5C22.3284 3.32843 22.3284 4.67157 21.5 5.5L12 15L8 16L9 12L18.5 2.5Z" />
        <path d="M12 22C12 22 12 18 16 18C20 18 20 22 20 22" class="text-baby-pink-400" />
    </svg>
@endsection
