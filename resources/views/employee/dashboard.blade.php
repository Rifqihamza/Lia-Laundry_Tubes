{{--
    HALAMAN: Antrean Cucian Karyawan (employee/dashboard.blade.php)
    PIC FE & UI/UX: Fandy
    VARIABEL DARI CONTROLLER:
    - $activeOrders        : Collection Order (status 'queued' & 'processing', tanpa nominal harga)
    - $completedTodayCount : int
    - $completedToday      : Collection Order selesai hari ini
    - $tab                 : 'antrean' | 'selesai'
    ACTION FORM WAJIB:
    - Form PATCH {{ route('employee.orders.status', $order->id) }} + @csrf + @method('PATCH')
    - Input hidden name="laundry_status" ('processing' | 'completed')
--}}
@extends('layouts.app')

@section('title', 'Antrean Cucian — Karyawan Lia Laundry')

@section('content')
    @include('fandy.judul', [
        'area' => 'Area Karyawan',
        'judul' => $tab === 'selesai' ? 'Selesai Hari Ini' : 'Perlu Dicuci',
    ])

    @if ($tab === 'selesai')
        <p class="mb-3 font-semibold text-pink-700">{{ $completedTodayCount }} order selesai,
            {{ (float) $completedToday->sum('weight_kg') }} kg</p>
        <div class="space-y-3">
            @forelse ($completedToday as $order)
                <article class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm">
                    <div class="flex justify-between gap-2 text-sm">
                        <strong class="text-pink-700">{{ $order->invoice_code }}</strong>
                        <span class="text-gray-600">{{ $order->completed_at->timezone('Asia/Jakarta')->format('H:i') }}
                            WIB</span>
                    </div>
                    <h2 class="text-lg font-semibold">{{ $order->customer->name }}</h2>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-gray-600">{{ $order->service->service_name }}, {{ (float) $order->weight_kg }} kg</p>
                        <span class="rounded-full px-3 py-1 text-sm font-semibold bg-green-100 text-green-800">Selesai</span>
                    </div>
                </article>
            @empty
                <div class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm text-center py-10">
                    <p class="text-gray-600">Belum ada cucian yang selesai hari ini.</p>
                    <a href="{{ route('employee.dashboard') }}"
                        class="mt-3 inline-block font-semibold text-pink-700 underline p-2">Lihat antrean</a>
                </div>
            @endforelse
        </div>
    @else
        <p class="mb-3 font-semibold text-pink-700">{{ $activeOrders->count() }} order dalam antrean,
            {{ $completedTodayCount }} selesai hari ini</p>
        <div class="space-y-3">
            @forelse ($activeOrders as $order)
                @php $menunggu = $order->laundry_status === 'queued'; @endphp
                <article class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm">
                    <div class="flex justify-between items-center gap-2">
                        <strong class="text-sm text-pink-700">{{ $order->invoice_code }}</strong>
                        <span
                            class="rounded-full px-3 py-1 text-sm font-semibold {{ $menunggu ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800' }}">{{ $menunggu ? 'Menunggu' : 'Diproses' }}</span>
                    </div>
                    <h2 class="text-lg font-semibold">{{ $order->customer->name }}</h2>
                    <p class="text-gray-600">{{ $order->service->service_name }}</p>
                    <p class="mb-3"><strong class="text-2xl">{{ (float) $order->weight_kg }} kg</strong>
                        <span class="text-gray-600">estimasi {{ $order->service->estimated_days }} hari</span>
                    </p>

                    <form action="{{ route('employee.orders.status', $order->id) }}" method="POST"
                        @unless ($menunggu)
                            data-judul="Cucian Selesai"
                            data-detail="{{ $order->invoice_code }}, {{ $order->customer->name }}"
                            data-pesan="Order dipindahkan ke Siap Diambil dan pelanggan dikirimi WA."
                            data-ya="Ya, Cucian Selesai"
                        @endunless>
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="laundry_status" value="{{ $menunggu ? 'processing' : 'completed' }}">
                        <button type="submit"
                            class="{{ $menunggu ? 'w-full min-h-13.5 rounded-2xl border border-pink-200 bg-white text-pink-700 font-semibold disabled:opacity-60' : 'w-full min-h-13.5 rounded-2xl bg-linear-to-r from-pink-600 to-pink-700 text-white font-semibold disabled:opacity-60' }}">{{ $menunggu ? 'Mulai Cuci' : 'Cucian Selesai' }}</button>
                    </form>
                </article>
            @empty
                <div class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm text-center py-10">
                    <p class="text-gray-600">Semua antrean cucian sudah selesai dikerjakan.</p>
                </div>
            @endforelse
        </div>
    @endif

    @include('fandy.ui')
@endsection

@section('bottom_nav')
    <div class="col-span-3 grid grid-cols-2">
        @foreach ([['antrean', 'Perlu Dicuci', 'M5 3h14v18H5zM8 6h2M12 18a4 4 0 100-8 4 4 0 000 8z'], ['selesai', 'Selesai Hari Ini', 'M8 12l3 3 5-6M21 12a9 9 0 11-18 0 9 9 0 0118 0z']] as [$kunci, $label, $ikon])
            <a href="{{ route('employee.dashboard', $kunci === 'selesai' ? ['tab' => 'selesai'] : []) }}"
                @if ($tab === $kunci) aria-current="page" @endif
                class="flex flex-col items-center justify-center gap-1 min-h-16 text-sm font-semibold {{ $tab === $kunci ? 'text-pink-700' : 'text-gray-500' }}">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="{{ $ikon }}" />
                </svg>
                {{ $label }}
            </a>
        @endforeach
    </div>
@endsection
