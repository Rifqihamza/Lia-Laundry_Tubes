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
    <section class="mb-6 ">
        @auth
            @if (auth()->user()->role === 'cashier')
                <a href="{{ route('cashier.history') }}">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            @endif
        @endauth
    </section>
    <section class="w-full h-fit flex flex-col space-y-4">

        <div class="flex flex-col items-center justify-center p-4 bg-pink-500 text-white rounded-xl">
            <h1 class="text-4xl font-bold">LIA LAUNDRY</h1>
            <p class="text-md tracking-wide">No. Nota: <strong>{{ $order->invoice_code }}</strong></p>
            <p class="text-sm text-white/70">Tanggal Masuk: {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>

        <div class="flex flex-row items-center justify-between p-4 border-b-2 border-dashed border-pink-500">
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

        <dl class="p-4 space-y-4">
            <span class="flex flex-row items-center justify-between">
                <dt class="font-bold">Nama Pelanggan</dt>
                <dd>{{ $order->customer->name }}</dd>
            </span>

            <span class="flex flex-row items-center justify-between">
                <dt class="font-bold">No. Hp</dt>
                <dd>{{ $order->customer->phone }}</dd>
            </span>

            <span class="flex flex-row items-center justify-between">
                <dt class="font-bold">Paket Layanan</dt>
                <dd>{{ $order->service->service_name }} (Estimasi {{ $order->service->estimated_days }} Hari)</dd>
            </span>

            <span class="flex flex-row items-center justify-between">
                <dt class="font-bold">Berat Timbangan</dt>
                <dd>{{ number_format($order->weight_kg, 2) }} Kg</dd>
            </span>

            <span class="flex flex-row items-center justify-between">
                <dt class="font-bold">Total Biaya</dt>
                <dd>Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
            </span>

            <span class="flex flex-row items-center justify-between">
                <dt class="font-bold">Status Pembayaran</dt>
                <dd>
                    {{ $order->payment_status === 'paid' ? 'LUNAS (' . strtoupper($order->payment_method) . ')' : 'BELUM LUNAS (Bayar Saat Ambil)' }}
                </dd>
            </span>
        </dl>


        <a class="w-full text-center bg-pink-500 px-4 py-2 rounded text-white" href="{{ route('nota.pdf', $order->id) }}"
            target="_blank">UNDUH
            STRUK
            PDF
            (A6)
        </a>
    </section>
@endsection
