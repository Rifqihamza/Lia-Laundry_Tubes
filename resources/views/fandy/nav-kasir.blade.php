{{-- Bottom navigation Kasir (maks. 3 menu) --}}
@foreach ([['cashier.dashboard', 'Catat Baru', 'M12 5v14M5 12h14'], ['cashier.pickup', 'Siap Diambil', 'M5 8h14l-1 12H6L5 8zM9 8V6a3 3 0 016 0v2'], ['cashier.history', 'Riwayat', 'M12 7v5l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z']] as [$rute, $label, $ikon])
    @php $aktif = request()->routeIs($rute); @endphp
    <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
        class="flex flex-col items-center justify-center gap-1 min-h-16 text-sm font-semibold {{ $aktif ? 'text-pink-700' : 'text-gray-500' }}">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            <path d="{{ $ikon }}" />
        </svg>
        {{ $label }}
    </a>
@endforeach
