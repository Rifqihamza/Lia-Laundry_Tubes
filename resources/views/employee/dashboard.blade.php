@extends('layouts.app')

@section('title', 'Karyawan — Lia Laundry')

@section('content')
    <h2 class="text-xl font-bold mb-4">Antrean Cucian (Bagian Cuci)</h2>

    <div class="bg-white p-5 rounded-2xl border-2 border-blue-600 shadow-sm space-y-3">
        <span class="inline-block bg-blue-100 text-blue-900 font-bold px-3 py-1 rounded-lg text-sm">
            SEDANG DICUCI
        </span>
        <h3 class="text-xl font-bold">Ibu Rina Wahyuni</h3>
        <p class="text-lg font-semibold text-blue-700">Cuci Setrika Reguler — 4.5 Kg</p>

        <button type="button" class="w-full min-h-[54px] bg-blue-700 text-white font-bold rounded-xl">
            CUCIAN SELESAI (KIRIM WA)
        </button>
    </div>
@endsection

@section('bottom_nav')
    <a href="{{ route('karyawan.dashboard') }}" class="py-3 font-bold text-blue-700 border-t-4 border-blue-700">Perlu
        Dicuci</a>
    <a href="#" class="py-3 font-semibold text-slate-600">Sudah Selesai</a>
    <span class="py-3 text-slate-300">-</span>
@endsection
