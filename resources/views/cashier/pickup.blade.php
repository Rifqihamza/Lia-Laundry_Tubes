{{--
    HALAMAN: Cucian Siap Diambil & Pelunasan (cashier/pickup.blade.php)
    PIC FE & UI/UX: Fandy
    VARIABEL DARI CONTROLLER:
    - $orders : Collection Order (laundry_status = 'completed')
    - $search : string|null
    ACTION FORM WAJIB:
    - Form PATCH {{ route('cashier.orders.pickup', $order->id) }} + @csrf + @method('PATCH')
    - Jika $order->payment_status === 'unpaid', wajib kirim select name="payment_method" ('cash' | 'qris')
--}}
@extends('layouts.app')

@section('title', 'Siap Diambil — Kasir Lia Laundry')

@section('content')
    <h1>Cucian Siap Diambil</h1>

    <form action="{{ route('cashier.pickup') }}" method="GET">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, no HP, atau no nota...">
        <button type="submit">Cari</button>
    </form>

    @forelse ($orders as $order)
        <article>
            <p>Nota: <strong>{{ $order->invoice_code }}</strong></p>
            <h2>{{ $order->customer->name }} ({{ $order->customer->phone }})</h2>
            <p>{{ $order->service->service_name }} — {{ $order->weight_kg }} Kg</p>
            <p>Total: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></p>
            <p>Status Bayar: <strong>{{ $order->payment_status === 'paid' ? 'SUDAH LUNAS' : 'BELUM LUNAS' }}</strong></p>

            <form action="{{ route('cashier.orders.pickup', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')

                @if ($order->payment_status === 'unpaid')
                    <label for="pay_{{ $order->id }}">Lunasi Dengan:</label>
                    <select name="payment_method" id="pay_{{ $order->id }}" required>
                        <option value="cash">Tunai (Cash)</option>
                        <option value="qris">QRIS</option>
                    </select>
                    <button type="submit">LUNASI & SERAHKAN BAJU</button>
                @else
                    <button type="submit">BAJU SUDAH DIAMBIL</button>
                @endif
            </form>
        </article>
    @empty
        <p>Tidak ada cucian yang menunggu diambil saat ini.</p>
    @endforelse
@endsection

@section('bottom_nav')
    <a href="{{ route('cashier.dashboard') }}">Catat Baru</a>
    <a href="{{ route('cashier.pickup') }}">Siap Diambil</a>
    <a href="{{ route('cashier.history') }}">Riwayat</a>
@endsection
