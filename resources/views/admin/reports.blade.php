{{--
    HALAMAN: Laporan Keuangan Periode (admin/reports.blade.php)
    PIC FE & UI/UX: Zufar & Roki
    VARIABEL DARI CONTROLLER:
    - $report    : array ('summary' => ['total_transactions', 'total_weight_kg', 'total_paid', 'total_unpaid'], 'transactions' => Collection)
    - $startDate, $endDate, $paymentStatus
    LINK EXPORT CSV:
    - {{ route('admin.reports.export-csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}
--}}
@extends('layouts.app')

@section('title', 'Laporan Keuangan — Lia Laundry')

@section('content')
    <h1>Laporan Periode</h1>

    <form action="{{ route('admin.reports') }}" method="GET">
        <label>Dari Tanggal <input type="date" name="start_date" value="{{ $startDate }}"></label>
        <label>Sampai Tanggal <input type="date" name="end_date" value="{{ $endDate }}"></label>
        <select name="payment_status">
            <option value="">Semua Status</option>
            <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Lunas</option>
            <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
        </select>
        <button type="submit">Tampilkan</button>
    </form>

    <div>
        <p>Total Transaksi: <strong>{{ $report['summary']['total_transactions'] }}</strong></p>
        <p>Total Berat: <strong>{{ number_format($report['summary']['total_weight_kg'], 2) }} Kg</strong></p>
        <p>Total Lunas: <strong>Rp {{ number_format($report['summary']['total_paid'], 0, ',', '.') }}</strong></p>
        <p>Total Belum Lunas: <strong>Rp {{ number_format($report['summary']['total_unpaid'], 0, ',', '.') }}</strong></p>
        <a href="{{ route('admin.reports.export-csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
            UNDUH LAPORAN KEUANGAN (CSV)
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Berat</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['transactions'] as $trx)
                <tr>
                    <td>{{ $trx->invoice_code }}</td>
                    <td>{{ $trx->created_at->format('d/m/Y') }}</td>
                    <td>{{ $trx->customer->name }}</td>
                    <td>{{ $trx->service->service_name }}</td>
                    <td>{{ $trx->weight_kg }} Kg</td>
                    <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($trx->payment_status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
    <a href="{{ route('admin.services.index') }}">Data Master</a>
    <a href="{{ route('admin.reports') }}">Laporan</a>
@endsection
