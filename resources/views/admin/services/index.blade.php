{{--
    HALAMAN: CRUD Master Paket Layanan (admin/services/index.blade.php)
    PIC FE & UI/UX: Zufar
    VARIABEL: $services (Collection LaundryService)
    ROUTES:
    - Store  : POST {{ route('admin.services.store') }}
    - Update : PUT {{ route('admin.services.update', $service->id) }}
    - Delete : DELETE {{ route('admin.services.destroy', $service->id) }}
--}}
@extends('layouts.app')

@section('title', 'Master Paket Layanan — Lia Laundry')

@section('content')
    <h1>Master Paket Layanan</h1>

    <nav>
        <a href="{{ route('admin.services.index') }}">Layanan</a> |
        <a href="{{ route('admin.customers.index') }}">Pelanggan</a> |
        <a href="{{ route('admin.users.index') }}">Akun Staf</a>
    </nav>

    <form action="{{ route('admin.services.store') }}" method="POST">
        @csrf
        <h2>Tambah Paket Baru</h2>
        <input type="text" name="service_name" placeholder="Nama Layanan (misal: Cuci Setrika)" required>
        <input type="number" name="price_per_kg" placeholder="Harga per Kg (Rp)" required>
        <input type="number" name="estimated_days" value="2" placeholder="Estimasi Hari" required>
        <button type="submit">Simpan Layanan</button>
    </form>

    @foreach ($services as $service)
        <article>
            <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="service_name" value="{{ $service->service_name }}" required>
                <input type="number" name="price_per_kg" value="{{ (int) $service->price_per_kg }}" required>
                <input type="number" name="estimated_days" value="{{ $service->estimated_days }}" required>
                <select name="is_active">
                    <option value="1" {{ $service->is_active ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$service->is_active ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit">Ubah</button>
            </form>

            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus / Nonaktifkan</button>
            </form>
        </article>
    @endforeach
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
    <a href="{{ route('admin.services.index') }}">Data Master</a>
    <a href="{{ route('admin.reports') }}">Laporan</a>
@endsection
