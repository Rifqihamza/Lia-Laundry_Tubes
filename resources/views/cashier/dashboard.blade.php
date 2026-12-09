{{--
    HALAMAN: Catat Order Baru Kasir (cashier/dashboard.blade.php)
    PIC FE & UI/UX: Fandy
    VARIABEL DARI CONTROLLER:
    - $customers : Collection Customer (id, name, phone)
    - $services  : Collection LaundryService (id, service_name, price_per_kg, estimated_days)
    ACTION FORM WAJIB (JANGAN UBAH NAME INPUT):
    - Form POST {{ route('cashier.orders.store') }} + @csrf
    - Input: customer_mode ('existing' | 'new'), customer_id, new_customer_name, new_customer_phone,
             new_customer_notes, service_id, weight_kg, payment_option ('now' | 'later'), payment_method ('cash' | 'qris')
--}}
@extends('layouts.app')

@section('title', 'Catat Order Baru — Kasir Lia Laundry')

@section('content')
    <h1>Catat Order Baru</h1>

    <form action="{{ route('cashier.orders.store') }}" method="POST">
        @csrf

        <fieldset>
            <legend>1. Data Pelanggan</legend>
            <label>
                <input type="radio" name="customer_mode" value="existing"
                    {{ old('customer_mode', 'existing') === 'existing' ? 'checked' : '' }}>
                Pelanggan Lama
            </label>
            <label>
                <input type="radio" name="customer_mode" value="new"
                    {{ old('customer_mode') === 'new' ? 'checked' : '' }}>
                Pelanggan Baru
            </label>

            <div>
                <label for="customer_id">Pilih Pelanggan Terdaftar</label>
                <select name="customer_id" id="customer_id">
                    <option value="">-- Pilih Nama / No. WA --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="new_customer_name">Nama Pelanggan Baru</label>
                <input type="text" name="new_customer_name" id="new_customer_name" value="{{ old('new_customer_name') }}"
                    placeholder="Contoh: Ibu Rina">

                <label for="new_customer_phone">Nomor WhatsApp</label>
                <input type="text" name="new_customer_phone" id="new_customer_phone"
                    value="{{ old('new_customer_phone') }}" placeholder="0812xxxxxxxx">

                <label for="new_customer_notes">Catatan Pelanggan (Opsional)</label>
                <input type="text" name="new_customer_notes" id="new_customer_notes"
                    value="{{ old('new_customer_notes') }}">
            </div>
        </fieldset>

        <fieldset>
            <legend>2. Paket Layanan & Berat Timbangan</legend>
            <label for="service_id">Pilih Paket Cucian</label>
            <select name="service_id" id="service_id" required>
                <option value="">-- Pilih Paket Layanan --</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" data-price="{{ $service->price_per_kg }}"
                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                        {{ $service->service_name }} — Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/kg
                        ({{ $service->estimated_days }} hari)
                    </option>
                @endforeach
            </select>

            <label for="weight_kg">Berat Pakaian (Kg)</label>
            <input type="number" step="0.1" min="0.1" name="weight_kg" id="weight_kg"
                value="{{ old('weight_kg') }}" required placeholder="Contoh: 3.5">
        </fieldset>

        <fieldset>
            <legend>3. Waktu & Metode Pembayaran</legend>
            <label>
                <input type="radio" name="payment_option" value="now"
                    {{ old('payment_option', 'now') === 'now' ? 'checked' : '' }}>
                Bayar Sekarang (Lunas)
            </label>
            <label>
                <input type="radio" name="payment_option" value="later"
                    {{ old('payment_option') === 'later' ? 'checked' : '' }}>
                Bayar Saat Ambil (Belum Lunas)
            </label>

            <div>
                <label for="payment_method">Metode Bayar (Jika Bayar Sekarang)</label>
                <select name="payment_method" id="payment_method">
                    <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                    <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
        </fieldset>

        <button type="submit">SIMPAN & KIRIM NOTA WA</button>
    </form>
@endsection

@section('bottom_nav')
    <a href="{{ route('cashier.dashboard') }}">Catat Baru</a>
    <a href="{{ route('cashier.pickup') }}">Siap Diambil</a>
    <a href="{{ route('cashier.history') }}">Riwayat</a>
@endsection
