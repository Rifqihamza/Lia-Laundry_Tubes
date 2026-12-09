{{--
    HALAMAN: Nota Digital Publik Pelanggan (nota/show.blade.php)
    PIC FE & UI/UX: Zharfan
    VARIABEL DARI ROUTE:
    - $order->id (UUID), $order->invoice_code, $order->weight_kg, $order->total_price
    - $order->laundry_status ('queued' | 'processing' | 'completed' | 'picked_up')
    - $order->payment_status ('unpaid' | 'paid'), $order->payment_method ('cash' | 'qris' | 'pending')
    - $order->created_at, $order->completed_at, $order->picked_up_at
    - $order->customer->name, $order->customer->phone
    - $order->service->service_name, $order->service->estimated_days
    LINK WAJIB:
    - Unduh Struk PDF: {{ route('nota.pdf', $order->id) }}
--}}
@extends('layouts.app')

@section('title', 'Nota ' . $order->invoice_code . ' — Lia Laundry')

@section('content')
    <section>
        <h1>LIA LAUNDRY</h1>
        <p>No. Nota: <strong>{{ $order->invoice_code }}</strong></p>
        <p>Tanggal Masuk: {{ $order->created_at->format('d M Y, H:i') }} WIB</p>

        <div>
            <h2>Status Cucian</h2>
            <p>
                @if ($order->laundry_status === 'queued')
                    MENUNGGU DICUCI
                @elseif ($order->laundry_status === 'processing')
                    SEDANG DICUCI & DISETRIKA
                @elseif ($order->laundry_status === 'completed')
                    SIAP DIAMBIL DI TOKO
                @else
                    SUDAH DIAMBIL
                @endif
            </p>
        </div>

        <dl>
            <dt>Nama Pelanggan</dt>
            <dd>{{ $order->customer->name }} ({{ $order->customer->phone }})</dd>

            <dt>Paket Layanan</dt>
            <dd>{{ $order->service->service_name }} (Estimasi {{ $order->service->estimated_days }} Hari)</dd>

            <dt>Berat Timbangan</dt>
            <dd>{{ number_format($order->weight_kg, 2) }} Kg</dd>

            <dt>Total Biaya</dt>
            <dd>Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>

            <dt>Status Pembayaran</dt>
            <dd>
                {{ $order->payment_status === 'paid' ? 'LUNAS (' . strtoupper($order->payment_method) . ')' : 'BELUM LUNAS (Bayar Saat Ambil)' }}
            </dd>
        </dl>

        <a href="{{ route('nota.pdf', $order->id) }}" target="_blank">UNDUH STRUK PDF (A6)</a>
    </section>
@endsection
