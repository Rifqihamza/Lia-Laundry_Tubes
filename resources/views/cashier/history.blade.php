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
    @include('fandy.judul', ['area' => 'Area Kasir', 'judul' => 'Riwayat'])

    <form action="{{ route('cashier.history') }}" method="GET" class="space-y-2 mb-4">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nota, nama, atau HP"
            aria-label="Cari order"
            class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
        <div class="flex gap-2">
            <select name="status" aria-label="Status cucian"
                class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200 min-w-0">
                <option value="">Semua Status</option>
                <option value="queued" {{ $status === 'queued' ? 'selected' : '' }}>Menunggu</option>
                <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Sedang Dicuci</option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Siap Diambil</option>
                <option value="picked_up" {{ $status === 'picked_up' ? 'selected' : '' }}>Sudah Diambil</option>
            </select>
            <button type="submit"
                class="shrink-0 h-14 px-5 rounded-2xl bg-pink-700 text-white font-semibold">Filter</button>
        </div>
    </form>

    <div class="space-y-3">
        @forelse ($orders as $order)
            @php
                $lastWa = $order->waLogs->sortByDesc('sent_at')->first();
                [$label, $warna] = [
                    'queued' => ['Menunggu', 'bg-yellow-100 text-yellow-800'],
                    'processing' => ['Diproses', 'bg-blue-100 text-blue-800'],
                    'completed' => ['Selesai', 'bg-green-100 text-green-800'],
                    'picked_up' => ['Sudah Diambil', 'bg-gray-100 text-gray-700'],
                ][$order->laundry_status];
                $lunas = $order->payment_status === 'paid';
            @endphp
            <article class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm">
                <div class="flex flex-wrap justify-between gap-1 text-sm">
                    <strong class="text-pink-700">{{ $order->invoice_code }}</strong>
                    <span
                        class="text-gray-600">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</span>
                </div>
                <h2 class="text-lg font-semibold">{{ $order->customer->name }}</h2>
                <p class="text-gray-600">{{ $order->customer->phone }}</p>
                <p class="text-gray-600">{{ $order->service->service_name }}, {{ (float) $order->weight_kg }} kg</p>
                <div class="flex flex-wrap items-center gap-2 my-3">
                    <strong class="text-2xl mr-auto">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                    <span
                        class="rounded-full px-3 py-1 text-sm font-semibold {{ $warna }}">{{ $label }}</span>
                    <span
                        class="rounded-full px-3 py-1 text-sm font-semibold {{ $lunas ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $lunas ? 'Lunas' : 'Belum Lunas' }}</span>
                </div>
                <p
                    class="mb-3 text-sm font-semibold {{ $lastWa?->status === 'failed' ? 'text-red-700' : 'text-gray-600' }}">
                    {{ !$lastWa ? 'WA belum dikirim' : ($lastWa->status === 'sent' ? 'WA terkirim' : 'WA gagal terkirim') }}
                </p>

                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('nota.show', $order->id) }}" target="_blank" rel="noopener"
                        class="w-full min-h-13.5 rounded-2xl border border-pink-200 bg-white text-pink-700 font-semibold disabled:opacity-60 flex items-center justify-center">Lihat
                        Nota</a>
                    <form action="{{ route('cashier.orders.resend-wa', $order->id) }}" method="POST"
                        data-judul="Kirim Ulang WA" data-detail="{{ $order->invoice_code }}, {{ $order->customer->name }}"
                        data-pesan="Pesan akan dikirim ke nomor {{ $order->customer->phone }}." data-ya="Ya, Kirim">
                        @csrf
                        <button type="submit"
                            class="w-full min-h-13.5 rounded-2xl bg-linear-to-r from-pink-600 to-pink-700 text-white font-semibold disabled:opacity-60">Kirim
                            Ulang WA</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm text-center py-10">
                <p class="text-gray-600">
                    {{ $search || $status ? 'Tidak ada order yang cocok dengan filter.' : 'Belum ada data transaksi.' }}
                </p>
            </div>
        @endforelse
    </div>

    @if ($orders->hasPages())
        <nav class="flex items-center justify-between gap-2 mt-4" aria-label="Halaman riwayat">
            @if ($orders->previousPageUrl())
                <a href="{{ $orders->previousPageUrl() }}"
                    class="rounded-2xl border border-pink-200 bg-white text-pink-700 font-semibold px-4 py-3">Sebelumnya</a>
            @else
                <span></span>
            @endif
            <span class="text-sm text-gray-600">{{ $orders->currentPage() }} / {{ $orders->lastPage() }}</span>
            @if ($orders->nextPageUrl())
                <a href="{{ $orders->nextPageUrl() }}"
                    class="rounded-2xl border border-pink-200 bg-white text-pink-700 font-semibold px-4 py-3">Berikutnya</a>
            @else
                <span></span>
            @endif
        </nav>
    @endif

    @include('fandy.ui')
@endsection

@section('bottom_nav')
    @include('fandy.nav-kasir')
@endsection
