{{--
    HALAMAN: CRUD Master Pelanggan (admin/customers/index.blade.php)
    PIC FE & UI/UX: Zharfan
    VARIABEL: $customers (Paginator Customer), $search (string|null)
    ROUTES:
    - Store  : POST {{ route('admin.customers.store') }}
    - Update : PUT {{ route('admin.customers.update', $customer->id) }}
    - Delete : DELETE {{ route('admin.customers.destroy', $customer->id) }}
--}}
@extends('layouts.app')

@section('title', 'Master Pelanggan — Lia Laundry')

@section('content')
    <h1>Master Data Pelanggan</h1>

    <nav>
        <a href="{{ route('admin.services.index') }}">Layanan</a> |
        <a href="{{ route('admin.customers.index') }}">Pelanggan</a> |
        <a href="{{ route('admin.users.index') }}">Akun Staf</a>
    </nav>

    <form action="{{ route('admin.customers.store') }}" method="POST">
        @csrf
        <h2>Tambah Pelanggan Baru</h2>
        <input type="text" name="name" placeholder="Nama Lengkap Pelanggan" required>
        <input type="text" name="phone" placeholder="Nomor WhatsApp (0812...)" required>
        <input type="text" name="notes" placeholder="Catatan khusus (opsional)">
        <button type="submit">Simpan Pelanggan</button>
    </form>

    <form action="{{ route('admin.customers.index') }}" method="GET">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau nomor HP...">
        <button type="submit">Cari</button>
    </form>

    @foreach ($customers as $customer)
        <article>
            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $customer->name }}" required>
                <input type="text" name="phone" value="{{ $customer->phone }}" required>
                <input type="text" name="notes" value="{{ $customer->notes }}">
                <button type="submit">Ubah</button>
            </form>

            <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </article>
    @endforeach

    {{ $customers->links() }}
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
    <a href="{{ route('admin.services.index') }}">Data Master</a>
    <a href="{{ route('admin.reports') }}">Laporan</a>
@endsection
