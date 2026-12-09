{{--
    HALAMAN: Riwayat Transaksi & Kirim Ulang WA (cashier/history.blade.php)
    PIC FE & UI/UX: Fandy
    VARIABEL DARI CONTROLLER:
    - $orders : Paginator Order (with customer, service, waLogs)
    - $search : string|null, $status : string|null
    ACTION FORM WAJIB:
    - Kirim Ulang WA: POST {{ route('cashier.orders.resend-wa', $order->id) }} + @csrf
    - Link Nota Publik: {{ route('nota.show', $order->id) }}
--}}
@extends('layouts.app')

@section('title', 'Riwayat Transaksi — Kasir Lia Laundry')

@section('content')
    <h1>Riwayat Order & Log WA</h1>

    <form action="{{ route('cashier.history') }}" method="GET">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nota, nama, atau HP...">
        <select name="status">
            <option value="">Semua Status</option>
            <option value="queued" {{ $status === 'queued' ? 'selected' : '' }}>Menunggu</option>
            <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Sedang Dicuci</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Siap Diambil</option>
            <option value="picked_up" {{ $status === 'picked_up' ? 'selected' : '' }}>Sudah Diambil</option>
        </select>
        <button type="submit">Filter</button>
    </form>

    @forelse ($orders as $order)
        @php $lastWa = $order->waLogs->sortByDesc('sent_at')->first(); @endphp
        <article>
            <p><strong>{{ $order->invoice_code }}</strong> — {{ $order->created_at->format('d/m/Y H:i') }}</p>
            <h2>{{ $order->customer->name }} ({{ $order->customer->phone }})</h2>
            <p>{{ $order->service->service_name }} ({{ $order->weight_kg }} Kg) — Rp
                {{ number_format($order->total_price, 0, ',', '.') }}</p>
            <p>Cucian: {{ strtoupper($order->laundry_status) }} | Bayar: {{ strtoupper($order->payment_status) }}</p>
            <p>Status WA Terakhir: {{ $lastWa ? strtoupper($lastWa->status) : 'BELUM ADA LOG' }}</p>

            <div>
                <a href="{{ route('nota.show', $order->id) }}" target="_blank">Lihat Nota</a>
                <form action="{{ route('cashier.orders.resend-wa', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit">KIRIM ULANG NOTA WA</button>
                </form>
            </div>
        </article>
    @empty
        <p>Belum ada data transaksi.</p>
    @endforelse

    {{ $orders->links() }}
@endsection

@section('bottom_nav')
    <a href="{{ route('cashier.dashboard') }}">Catat Baru</a>
    <a href="{{ route('cashier.pickup') }}">Siap Diambil</a>
    <a href="{{ route('cashier.history') }}">Riwayat</a>
@endsection
