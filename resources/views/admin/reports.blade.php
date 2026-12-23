{{--
    HALAMAN: Laporan Keuangan Periode (admin/reports.blade.php)
    PIC FE & UI/UX: Zufar & Roki
    VARIABEL DARI CONTROLLER:
    - $report    : array ('summary' => ['total_transactions', 'total_weight_kg', 'total_paid', 'total_unpaid'], 'transactions' => Collection)
    - $startDate, $endDate, $paymentStatus
    LINK EXPORT CSV:
    - {{ route('admin.reports.export-csv', array_filter(['start_date' => $startDate, 'end_date' => $endDate, 'payment_status' => $paymentStatus])) }}
--}}
@extends('layouts.app')

@section('title', 'Laporan Keuangan — Lia Laundry')

@section('content')
    <section class="w-full flex flex-col space-y-5 pb-6">

        {{-- Header Halaman --}}
        <div class="bg-pink-700 text-white rounded-xl p-5 shadow-sm">
            <h1 class="text-2xl font-bold tracking-tight">Laporan Periode</h1>
            <p class="text-base text-pink-100 mt-1">
                Periode <strong>{{ $startDate }}</strong> s/d <strong>{{ $endDate }}</strong>
            </p>
        </div>

        {{-- Form Filter Periode --}}
        <form action="{{ route('admin.reports') }}" method="GET"
            class="bg-white rounded-2xl border border-pink-200 p-4 shadow-sm space-y-3">
            <h2 class="text-lg font-bold text-zinc-900">Filter Laporan</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="report_start_date" class="block text-base font-semibold text-zinc-700">Dari Tanggal</label>
                    <input id="report_start_date" type="date" name="start_date" value="{{ $startDate }}"
                        class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                </div>

                <div class="space-y-1">
                    <label for="report_end_date" class="block text-base font-semibold text-zinc-700">Sampai Tanggal</label>
                    <input id="report_end_date" type="date" name="end_date" value="{{ $endDate }}"
                        class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                </div>
            </div>

            <div class="space-y-1">
                <label for="report_payment_status" class="block text-base font-semibold text-zinc-700">Status Bayar</label>
                <select id="report_payment_status" name="payment_status"
                    class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    <option value="">Semua Status</option>
                    <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                </select>
            </div>

            <button type="submit"
                class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-lg font-bold rounded-xl shadow-sm transition cursor-pointer">
                TAMPILKAN LAPORAN
            </button>
        </form>

        {{-- Ringkasan Angka Periode --}}
        <div class="bg-white rounded-2xl border border-pink-200 p-4 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-zinc-900">Ringkasan Keuangan</h2>

            <div class="grid grid-cols-2 gap-3">
                <div class="bg-pink-50 border border-pink-200 rounded-xl p-3">
                    <p class="text-sm font-semibold text-pink-800">Total Transaksi</p>
                    <p class="text-2xl font-bold text-pink-900 mt-0.5">
                        {{ $report['summary']['total_transactions'] ?? 0 }}
                    </p>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-3">
                    <p class="text-sm font-semibold text-blue-800">Total Berat</p>
                    <p class="text-2xl font-bold text-blue-900 mt-0.5">
                        {{ number_format((float) ($report['summary']['total_weight_kg'] ?? 0), 2) }} Kg
                    </p>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-xl p-3">
                    <p class="text-sm font-semibold text-green-800">Total Lunas</p>
                    <p class="text-lg font-bold text-green-900 mt-0.5 break-words">
                        Rp {{ number_format((float) ($report['summary']['total_paid'] ?? 0), 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-xl p-3">
                    <p class="text-sm font-semibold text-red-800">Belum Lunas</p>
                    <p class="text-lg font-bold text-red-900 mt-0.5 break-words">
                        Rp {{ number_format((float) ($report['summary']['total_unpaid'] ?? 0), 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <a href="{{ route(
                'admin.reports.export-csv',
                array_filter([
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'payment_status' => $paymentStatus,
                ]),
            ) }}"
                class="w-full min-h-[54px] px-4 py-3 bg-green-700 hover:bg-green-800 active:bg-green-900 text-white text-base font-bold rounded-xl shadow-sm flex items-center justify-center gap-2 text-center transition">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" />
                </svg>
                UNDUH LAPORAN KEUANGAN (CSV)
            </a>
        </div>

        {{-- Tabel Rincian Transaksi --}}
        <div class="bg-white rounded-2xl border border-pink-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-pink-100">
                <h2 class="text-lg font-bold text-zinc-900">Rincian Transaksi</h2>
                <p class="text-sm text-zinc-500 mt-0.5">Geser tabel ke samping jika layar terasa sempit.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left border-collapse">
                    <thead>
                        <tr class="bg-pink-50 border-b border-pink-200 text-sm font-bold text-pink-900">
                            <th class="px-4 py-3 whitespace-nowrap">No. Nota</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-3 whitespace-nowrap">Pelanggan</th>
                            <th class="px-4 py-3 whitespace-nowrap">Layanan</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Berat</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Total</th>
                            <th class="px-4 py-3 whitespace-nowrap text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-100 text-base text-zinc-800">
                        @forelse ($report['transactions'] as $trx)
                            @php $isPaid = $trx->payment_status === 'paid'; @endphp
                            <tr class="hover:bg-pink-50/50 transition">
                                <td class="px-4 py-3 font-bold text-pink-700 whitespace-nowrap">
                                    {{ $trx->invoice_code }}
                                </td>
                                <td class="px-4 py-3 text-zinc-600 whitespace-nowrap">
                                    {{ $trx->created_at?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-zinc-900">
                                    {{ $trx->customer?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-zinc-700">
                                    {{ $trx->service?->service_name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    {{ number_format((float) ($trx->weight_kg ?? 0), 2) }} Kg
                                </td>
                                <td class="px-4 py-3 font-bold text-zinc-900 text-right whitespace-nowrap">
                                    Rp {{ number_format((float) ($trx->total_price ?? 0), 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span
                                        class="inline-block px-3 py-1 rounded-full text-sm font-bold border {{ $isPaid ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300' }}">
                                        {{ $isPaid
                                            ? 'LUNAS' . ($trx->payment_method ? ' (' . strtoupper($trx->payment_method) . ')' : '')
                                            : 'BELUM LUNAS' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-zinc-600">
                                    Tidak ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </section>
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-semibold text-zinc-600 hover:text-pink-700 hover:bg-pink-50 border-t-4 border-transparent leading-tight">
        Ringkasan
    </a>
    <a href="{{ route('admin.services.index') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-semibold text-zinc-600 hover:text-pink-700 hover:bg-pink-50 border-t-4 border-transparent leading-tight">
        Data Master
    </a>
    <a href="{{ route('admin.reports') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-bold text-pink-700 bg-pink-50 border-t-4 border-pink-700 leading-tight">
        Laporan
    </a>
@endsection
