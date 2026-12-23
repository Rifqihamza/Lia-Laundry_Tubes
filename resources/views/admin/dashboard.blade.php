{{--
    HALAMAN: Ringkasan Omzet & Pencarian Admin (admin/dashboard.blade.php)
    PIC FE & UI/UX: Roki
    VARIABEL DARI CONTROLLER:
    - $summary       : array (omzet_paid, omzet_cash, omzet_qris, total_unpaid_piutang, queue_counts)
    - $orders        : Paginator Order
    - $targetDate, $search, $paymentStatus, $sort
--}}
@extends('layouts.app')

@section('title', 'Dashboard Admin — Lia Laundry')

@section('content')
    <section class="w-full flex flex-col space-y-5 pb-6">

        {{-- Header Ringkasan --}}
        <div class="bg-pink-700 text-white rounded-xl p-5 shadow-sm">
            <h1 class="text-2xl font-bold tracking-tight">Ringkasan Pemilik</h1>
            <p class="text-base text-pink-100 mt-1">
                Data operasional tanggal <strong>{{ $targetDate }}</strong>
            </p>
        </div>

        {{-- Kartu Total Omzet Lunas --}}
        <div class="bg-white rounded-xl border border-pink-200 p-5 shadow-sm space-y-4">
            <div>
                <p class="text-base font-semibold text-zinc-600">Total Omzet Lunas</p>
                <p class="text-3xl font-bold text-pink-700 tracking-tight mt-1">
                    Rp {{ number_format((float) ($summary['omzet_paid'] ?? 0), 0, ',', '.') }}
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-pink-100">
                <div class="bg-green-50 border border-green-200 rounded-xl p-3">
                    <p class="text-sm font-semibold text-green-800">Tunai (Cash)</p>
                    <p class="text-lg font-bold text-green-900 mt-0.5">
                        Rp {{ number_format((float) ($summary['omzet_cash'] ?? 0), 0, ',', '.') }}
                    </p>
                </div>
                <div class="bg-pink-50 border border-pink-200 rounded-xl p-3">
                    <p class="text-sm font-semibold text-pink-800">QRIS</p>
                    <p class="text-lg font-bold text-pink-900 mt-0.5">
                        Rp {{ number_format((float) ($summary['omzet_qris'] ?? 0), 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Kartu Piutang (Belum Lunas) --}}
        <div class="bg-white rounded-2xl border border-red-200 shadow-sm p-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-base font-bold text-red-900">Belum Lunas</p>
                <p class="text-sm text-red-700">Tagihan bayar saat ambil</p>
            </div>
            <p class="text-2xl font-bold text-red-700 text-right whitespace-nowrap shrink-0">
                Rp {{ number_format((float) ($summary['total_unpaid_piutang'] ?? 0), 0, ',', '.') }}
            </p>
        </div>

        {{-- Ringkasan Jumlah Antrean --}}
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-3 text-center">
                <p class="text-2xl font-bold text-amber-800">{{ $summary['queue_counts']['queued'] ?? 0 }}</p>
                <p class="text-sm font-semibold text-amber-700 mt-0.5">Antre</p>
            </div>
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-3 text-center">
                <p class="text-2xl font-bold text-blue-800">{{ $summary['queue_counts']['processing'] ?? 0 }}</p>
                <p class="text-sm font-semibold text-blue-700 mt-0.5">Dicuci</p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-2xl p-3 text-center">
                <p class="text-2xl font-bold text-green-800">{{ $summary['queue_counts']['completed'] ?? 0 }}</p>
                <p class="text-sm font-semibold text-green-700 mt-0.5">Siap Ambil</p>
            </div>
        </div>

        {{-- Pintasan Kelola 3 Data Master --}}
        <nav aria-label="Menu Data Master" class="grid grid-cols-3 gap-2">
            <a href="{{ route('admin.services.index') }}"
                class="min-h-[54px] px-2 py-3 bg-white border border-pink-200 hover:bg-pink-50 active:bg-pink-100 text-pink-800 font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm transition">
                Layanan
            </a>
            <a href="{{ route('admin.customers.index') }}"
                class="min-h-[54px] px-2 py-3 bg-white border border-pink-200 hover:bg-pink-50 active:bg-pink-100 text-pink-800 font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm transition">
                Pelanggan
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="min-h-[54px] px-2 py-3 bg-white border border-pink-200 hover:bg-pink-50 active:bg-pink-100 text-pink-800 font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm transition">
                Akun Staf
            </a>
        </nav>

        {{-- Form Pencarian & Filter Riwayat --}}
        <form action="{{ route('admin.dashboard') }}" method="GET"
            class="bg-white rounded-2xl border border-pink-200 p-4 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-zinc-900">Cari & Filter Transaksi</h2>
                @if ($search || $paymentStatus || ($sort && $sort !== 'latest'))
                    <a href="{{ route('admin.dashboard', ['date' => $targetDate]) }}"
                        class="text-sm font-semibold text-pink-700 underline">
                        Reset
                    </a>
                @endif
            </div>

            <div class="space-y-1">
                <label for="filter_date" class="block text-base font-semibold text-zinc-700">Tanggal Ringkasan</label>
                <input id="filter_date" type="date" name="date" value="{{ $targetDate }}"
                    class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
            </div>

            <div class="space-y-1">
                <label for="filter_q" class="block text-base font-semibold text-zinc-700">Cari Nota / Pelanggan / HP</label>
                <input id="filter_q" type="text" name="q" value="{{ $search }}"
                    placeholder="Ketik nama, nomor HP, atau kode nota..."
                    class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="filter_payment" class="block text-base font-semibold text-zinc-700">Status Bayar</label>
                    <select id="filter_payment" name="payment_status"
                        class="w-full h-14 px-3 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        <option value="">Semua</option>
                        <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="filter_sort" class="block text-base font-semibold text-zinc-700">Urutkan</label>
                    <select id="filter_sort" name="sort"
                        class="w-full h-14 px-3 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div>
            </div>

            <button type="submit"
                class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-lg font-bold rounded-xl shadow-sm transition cursor-pointer">
                TERAPKAN FILTER
            </button>
        </form>

        {{-- Daftar Kartu Transaksi --}}
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-zinc-900">Daftar Transaksi</h2>

            @forelse ($orders as $order)
                @php
                    $laundryStyles = [
                        'queued' => [
                            'label' => 'Menunggu',
                            'badge' => 'bg-amber-100 text-amber-800 border-amber-300',
                            'accent' => 'border-l-amber-500',
                        ],
                        'processing' => [
                            'label' => 'Sedang Dicuci',
                            'badge' => 'bg-blue-100 text-blue-800 border-blue-300',
                            'accent' => 'border-l-blue-600',
                        ],
                        'completed' => [
                            'label' => 'Siap Diambil',
                            'badge' => 'bg-green-100 text-green-800 border-green-300',
                            'accent' => 'border-l-green-600',
                        ],
                        'picked_up' => [
                            'label' => 'Sudah Diambil',
                            'badge' => 'bg-slate-100 text-slate-700 border-slate-300',
                            'accent' => 'border-l-slate-400',
                        ],
                    ];
                    $statusInfo = $laundryStyles[$order->laundry_status] ?? [
                        'label' => strtoupper($order->laundry_status),
                        'badge' => 'bg-slate-100 text-slate-700 border-slate-300',
                        'accent' => 'border-l-slate-400',
                    ];

                    $isPaid = $order->payment_status === 'paid';
                    $paymentBadge = $isPaid
                        ? 'bg-green-100 text-green-800 border-green-300'
                        : 'bg-red-100 text-red-800 border-red-300';
                    $paymentLabel = $isPaid
                        ? 'Lunas' . ($order->payment_method ? ' (' . strtoupper($order->payment_method) . ')' : '')
                        : 'Belum Lunas';
                @endphp

                <article
                    class="bg-white rounded-2xl border border-pink-200 border-l-4 {{ $statusInfo['accent'] }} p-4 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-sm font-bold text-pink-700 tracking-wide">{{ $order->invoice_code }}</p>
                        @if ($order->created_at)
                            <p class="text-sm text-zinc-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-zinc-900 leading-snug">
                            {{ $order->customer?->name ?? '-' }}
                        </h3>
                        <p class="text-base text-zinc-700 mt-0.5">
                            {{ $order->service?->service_name ?? '-' }} &bull;
                            {{ number_format((float) ($order->weight_kg ?? 0), 2) }} Kg
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-pink-100">
                        <p class="text-2xl font-bold text-zinc-900">
                            Rp {{ number_format((float) ($order->total_price ?? 0), 0, ',', '.') }}
                        </p>

                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 rounded-full text-sm font-bold border {{ $statusInfo['badge'] }}">
                                {{ $statusInfo['label'] }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-sm font-bold border {{ $paymentBadge }}">
                                {{ $paymentLabel }}
                            </span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-2xl border-2 border-dashed border-pink-200 p-8 text-center space-y-1">
                    <p class="text-lg font-bold text-zinc-800">Transaksi tidak ditemukan</p>
                    <p class="text-base text-zinc-600">Coba ubah kata kunci pencarian atau filter status bayar.</p>
                </div>
            @endforelse

            <div class="pt-2 overflow-x-auto">
                {{ $orders->withQueryString()->links() }}
            </div>
        </div>

    </section>
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-bold text-pink-700 bg-pink-50 border-t-4 border-pink-700 leading-tight">
        Ringkasan
    </a>
    <a href="{{ route('admin.services.index') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-semibold text-zinc-600 hover:text-pink-700 hover:bg-pink-50 border-t-4 border-transparent leading-tight">
        Data Master
    </a>
    <a href="{{ route('admin.reports') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-semibold text-zinc-600 hover:text-pink-700 hover:bg-pink-50 border-t-4 border-transparent leading-tight">
        Laporan
    </a>
@endsection
