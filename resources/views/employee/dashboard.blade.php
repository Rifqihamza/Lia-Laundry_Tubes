{{--
    HALAMAN: Antrean Cucian Karyawan (employee/dashboard.blade.php)
    PIC FE & UI/UX: Fandy
    VARIABEL DARI CONTROLLER:
    - $activeOrders        : Collection Order (status 'queued' & 'processing', tanpa nominal harga)
    - $completedTodayCount : int
    ACTION FORM WAJIB:
    - Form PATCH {{ route('employee.orders.status', $order->id) }} + @csrf + @method('PATCH')
    - Input hidden name="laundry_status" ('processing' | 'completed')
--}}
@extends('layouts.app')

@section('title', 'Antrean Cucian — Karyawan Lia Laundry')

@section('content')
    <h1>Antrean Cucian Aktif</h1>
    <p>Selesai Hari Ini: <strong>{{ $completedTodayCount }}</strong> cucian</p>

    @forelse ($activeOrders as $order)
        <article>
            <p>No. Nota: <strong>{{ $order->invoice_code }}</strong></p>
            <h2>{{ $order->customer->name }}</h2>
            <p>Layanan: {{ $order->service->service_name }}</p>
            <p>Berat: <strong>{{ $order->weight_kg }} Kg</strong> (Estimasi {{ $order->service->estimated_days }} Hari)</p>
            <p>Status: {{ $order->laundry_status === 'queued' ? 'MENUNGGU DICUCI' : 'SEDANG DICUCI' }}</p>

            <form action="{{ route('employee.orders.status', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')

                @if ($order->laundry_status === 'queued')
                    <input type="hidden" name="laundry_status" value="processing">
                    <button type="submit">MULAI CUCI PAKAIAN</button>
                @else
                    <input type="hidden" name="laundry_status" value="completed">
                    <button type="submit">CUCIAN SELESAI (KIRIM WA)</button>
                @endif
            </form>
        </article>
    @empty
        <p>Semua antrean cucian sudah selesai dikerjakan.</p>
    @endforelse
@endsection
