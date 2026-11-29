@extends('layouts.app')

@section('title', 'Admin — Lia Laundry')

@section('content')
    <h2 class="text-xl font-bold mb-4">Ringkasan Pemilik</h2>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
        <p class="text-slate-600 font-semibold">Total Omzet Hari Ini</p>
        <p class="text-3xl font-bold text-green-700">Rp 31.500</p>
    </div>
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}" class="py-3 font-bold text-blue-700 border-t-4 border-blue-700">Ringkasan</a>
    <a href="#" class="py-3 font-semibold text-slate-600">Data Master</a>
    <a href="#" class="py-3 font-semibold text-slate-600">Laporan</a>
@endsection
