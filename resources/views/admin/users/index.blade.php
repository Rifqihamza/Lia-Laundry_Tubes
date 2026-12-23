{{--
    HALAMAN: CRUD Master Akun Staf (admin/users/index.blade.php)
    PIC FE & UI/UX: Zufar
    VARIABEL: $users (Collection User)
    ROUTES:
    - Store  : POST {{ route('admin.users.store') }}
    - Update : PUT {{ route('admin.users.update', $user->id) }}
    - Delete : DELETE {{ route('admin.users.destroy', $user->id) }}
--}}
@extends('layouts.app')

@section('title', 'Master Akun Staf — Lia Laundry')

@section('content')
    <h1>Master Akun Staf & Pemilik</h1>

    <nav>
        <a href="{{ route('admin.services.index') }}">Layanan</a> |
        <a href="{{ route('admin.customers.index') }}">Pelanggan</a> |
        <a href="{{ route('admin.users.index') }}">Akun Staf</a>
    </nav>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <h2>Tambah Akun Staf</h2>
        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email Login" required>
        <input type="password" name="password" placeholder="Kata Sandi (Min. 6 karakter)" required>
        <select name="role" required>
            <option value="cashier">Cashier (Kasir)</option>
            <option value="employee">Employee (Bagian Cuci)</option>
            <option value="admin">Admin (Pemilik)</option>
        </select>
        <input type="text" name="phone" placeholder="No. WA (Opsional)">
        <button type="submit">Buat Akun</button>
    </form>

    @foreach ($users as $user)
        <article>
            <p>Email: <strong>{{ $user->email }}</strong></p>
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $user->name }}" required>
                <select name="role">
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="cashier" {{ $user->role === 'cashier' ? 'selected' : '' }}>Cashier</option>
                    <option value="employee" {{ $user->role === 'employee' ? 'selected' : '' }}>Employee</option>
                </select>
                <input type="text" name="phone" value="{{ $user->phone }}" placeholder="No. WA">
                <input type="password" name="password" placeholder="Sandi Baru (Kosongkan jika tetap)">
                <select name="is_active">
                    <option value="1" {{ $user->is_active ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$user->is_active ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit">Simpan Perubahan</button>
            </form>

            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Nonaktifkan Akun</button>
            </form>
        </article>
    @endforeach
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
    <a href="{{ route('admin.services.index') }}">Data Master</a>
    <a href="{{ route('admin.reports') }}">Laporan</a>
@endsection
