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
{{--
    HALAMAN: Ringkasan Omzet & Pencarian Admin (admin/dashboard.blade.php)
    PIC FE & UI/UX: Roki
    VARIABEL DARI CONTROLLER:
    - $summary       : array (omzet_paid, omzet_cash, omzet_qris, total_unpaid_piutang, queue_counts)
    - $orders        : Paginator Order
    - $targetDate, $search, $paymentStatus, $sort
--}}
@extends('layouts.app')

@section('title', 'Dashboard Pemilik — Lia Laundry')

@section('content')
    <h1>Ringkasan Operasional & Omzet</h1>

    <div>
        <p>Omzet Lunas ({{ $targetDate }}): <strong>Rp {{ number_format($summary['omzet_paid'], 0, ',', '.') }}</strong>
        </p>
        <p>Tunai (Cash): Rp {{ number_format($summary['omzet_cash'], 0, ',', '.') }}</p>
        <p>QRIS: Rp {{ number_format($summary['omzet_qris'], 0, ',', '.') }}</p>
        <p>Piutang (Belum Lunas): <strong>Rp {{ number_format($summary['total_unpaid_piutang'], 0, ',', '.') }}</strong></p>
        <p>Antre: {{ $summary['queue_counts']['queued'] }} | Dicuci: {{ $summary['queue_counts']['processing'] }} | Siap
            Ambil: {{ $summary['queue_counts']['completed'] }}</p>
    </div>

    <nav>
        <a href="{{ route('admin.services.index') }}">Master Layanan</a> |
        <a href="{{ route('admin.customers.index') }}">Master Pelanggan</a> |
        <a href="{{ route('admin.users.index') }}">Master Staf</a>
    </nav>

    <form action="{{ route('admin.dashboard') }}" method="GET">
        <input type="date" name="date" value="{{ $targetDate }}">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nota, pelanggan, HP...">
        <select name="payment_status">
            <option value="">Semua Status Bayar</option>
            <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Lunas</option>
            <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
        </select>
        <select name="sort">
            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
            <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
        </select>
        <button type="submit">Terapkan</button>
    </form>

    @foreach ($orders as $order)
        <article>
            <p><strong>{{ $order->invoice_code }}</strong> — {{ $order->customer->name }}</p>
            <p>{{ $order->service->service_name }} ({{ $order->weight_kg }} Kg) — Rp
                {{ number_format($order->total_price, 0, ',', '.') }}</p>
            <p>Bayar: {{ strtoupper($order->payment_status) }} ({{ strtoupper($order->payment_method) }}) | Cucian:
                {{ strtoupper($order->laundry_status) }}</p>
        </article>
    @endforeach

    {{ $orders->links() }}
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
    <a href="{{ route('admin.services.index') }}">Data Master</a>
    <a href="{{ route('admin.reports') }}">Laporan</a>
@endsection
