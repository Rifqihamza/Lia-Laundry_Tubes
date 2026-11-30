@extends('layouts.app')

@section('title', 'Kasir - Lia Laundry')

@section('content')
    <h2 class="text-xl font-bold mb-4">Meja Kasir</h2>

    <!-- Pola Kartu Standar (Tinggal duplikat untuk komponen lain) -->
    <div class="bg-white p-5 rounded-2xl border-2 border-amber-500 shadow-sm space-y-3">
        <span class="inline-block bg-amber-100 text-amber-900 font-bold px-3 py-1 rounded-lg text-sm">
            CONTOH KARTU ORDER
        </span>
        <h3 class="text-xl font-bold">Ibu Rina Wahyuni</h3>
        <p class="text-slate-700">Cuci Setrika Reguler • 4.5 Kg</p>
        <p class="text-2xl font-bold text-green-700">Rp 31.500</p>

        <!-- Pola Tombol Utama >= 54px -->
        <button type="button" class="w-full min-h-[54px] bg-green-700 text-white font-bold rounded-xl">
            CATAT ORDER BARU
        </button>
    </div>
@endsection

@section('bottom_nav')
    <a href="{{ route('cashier.dashboard') }}" class="py-3 font-bold text-blue-700 border-t-4 border-blue-700">Catat Baru</a>
    <a href="#" class="py-3 font-semibold text-slate-600">Siap Diambil</a>
    <a href="#" class="py-3 font-semibold text-slate-600">Riwayat</a>
@endsection
