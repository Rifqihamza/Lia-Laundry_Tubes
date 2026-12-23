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
    @include('fandy.judul', ['area' => 'Area Kasir', 'judul' => 'Siap Diambil'])

    <form action="{{ route('cashier.pickup') }}" method="GET" class="flex gap-2 mb-4">
        <input type="search" name="q" value="{{ $search }}" placeholder="Nama, no. HP, atau nota"
            aria-label="Cari order"
            class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200 min-w-0">
        <button type="submit" class="shrink-0 h-14 px-5 rounded-2xl bg-pink-700 text-white font-semibold">Cari</button>
    </form>

    <p class="mb-3 font-semibold text-pink-700">{{ $orders->count() }} order siap diambil</p>

    <div class="space-y-3">
        @forelse ($orders as $order)
            @php $lunas = $order->payment_status === 'paid'; @endphp
            <article class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm">
                <p class="text-sm font-semibold text-pink-700">{{ $order->invoice_code }}</p>
                <h2 class="text-lg font-semibold">{{ $order->customer->name }}</h2>
                <p class="text-gray-600">{{ $order->customer->phone }}</p>
                <p class="text-gray-600">{{ $order->service->service_name }}, {{ (float) $order->weight_kg }} kg</p>
                <div class="flex flex-wrap items-center justify-between gap-2 my-3">
                    <strong class="text-2xl">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                    <span
                        class="rounded-full px-3 py-1 text-sm font-semibold {{ $lunas ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $lunas ? 'Lunas' : 'Belum Lunas' }}</span>
                </div>

                <form action="{{ route('cashier.orders.pickup', $order->id) }}" method="POST" class="space-y-2"
                    data-judul="{{ $lunas ? 'Sudah Diambil' : 'Sudah Diambil & Lunas' }}"
                    data-detail="{{ $order->invoice_code }}, {{ $order->customer->name }}, Rp {{ number_format($order->total_price, 0, ',', '.') }}"
                    data-pesan="Pastikan cucian sudah diserahkan{{ $lunas ? '' : ' dan pembayaran sudah diterima' }}."
                    data-ya="{{ $lunas ? 'Ya, Sudah Diambil' : 'Ya, Diambil & Lunas' }}">
                    @csrf
                    @method('PATCH')

                    @if (!$lunas)
                        <label for="pay_{{ $order->id }}" class="block font-semibold">Lunasi dengan</label>
                        <select name="payment_method" id="pay_{{ $order->id }}" required
                            class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                            <option value="cash">Tunai (Cash)</option>
                            <option value="qris">QRIS</option>
                        </select>
                    @endif
                    <button type="submit"
                        class="w-full min-h-13.5 rounded-2xl bg-linear-to-r from-pink-600 to-pink-700 text-white font-semibold disabled:opacity-60">{{ $lunas ? 'Sudah Diambil' : 'Sudah Diambil & Lunas' }}</button>
                </form>
            </article>
        @empty
            <div class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm text-center py-10">
                <p class="text-gray-600">
                    {{ $search ? 'Tidak ada order yang cocok dengan pencarian.' : 'Belum ada cucian yang menunggu diambil.' }}
                </p>
            </div>
        @endforelse
    </div>

    @include('fandy.ui')
@endsection

@section('bottom_nav')
    @include('fandy.nav-kasir')
@endsection
