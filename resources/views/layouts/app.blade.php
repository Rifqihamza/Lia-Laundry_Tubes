{{-- KONTRAK DATA (layouts/app)
     Layout utama semua halaman. JANGAN ubah/hapus:
     - route('logout') + @csrf pada form Keluar
     - auth()->user()->name & ->role
     - session('success'), $errors (alert)
     - @yield('title'), @yield('content'), @yield('bottom_nav') (maks. 3 menu per role)
     Opsional (menggantikan fandy/judul.blade.php):
     - @section('area', '...') & @section('page_title', '...')
     Catatan: bottom_nav Kasir otomatis muncul pada route 'cashier.*' jika halaman tidak mengisi @section('bottom_nav').
     Boleh diubah: class Tailwind / tampilan saja. --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lia Laundry')</title>
    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%23be185d'/%3E%3Ctext x='50' y='68' font-size='60' font-weight='bold' text-anchor='middle' fill='white' font-family='Arial'%3EL%3C/text%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: Inter, system-ui, sans-serif;
        }
    </style>
</head>

<body class="bg-pink-50 text-gray-900 text-base antialiased">

    <!-- Header -->
    @auth
        <header class="bg-pink-700 text-white px-4 py-3 sticky top-0 z-30 shadow-md">
            <div class="max-w-lg mx-auto flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h1 class="text-lg font-bold leading-tight">Lia Laundry</h1>
                    <p class="text-sm text-pink-100 truncate">
                        {{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})
                    </p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="min-h-11 bg-white text-pink-700 hover:bg-pink-100 font-bold px-4 rounded-xl text-base shadow-sm">
                        Keluar
                    </button>
                </form>
            </div>
        </header>
    @endauth

    <main class="w-full max-w-lg mx-auto min-h-dvh px-4 py-6 mb-6">

        @if (session('success'))
            <div role="status"
                class="bg-green-50 border border-green-300 border-l-4 border-l-green-600 text-green-900 p-4 rounded-xl mb-4 font-semibold shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert"
                class="bg-red-50 border border-red-300 border-l-4 border-l-red-600 text-red-900 p-4 rounded-xl mb-4 shadow-sm">
                <ul class="list-disc list-inside space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Judul halaman --}}
        @hasSection('page_title')
            <div
                class="-mx-4 {{ session('success') || $errors->any() ? '' : '-mt-5' }} mb-4 px-5 pt-5 pb-4 bg-linear-to-b from-pink-50 to-pink-200">
                @hasSection('area')
                    <p class="text-sm font-semibold text-pink-700">@yield('area')</p>
                @endif
                <h1 class="text-[28px] leading-tight font-bold">@yield('page_title')</h1>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Bottom navigation (integrasi dari fandy/nav-kasir.blade.php untuk route cashier.*) --}}
    @if (\Illuminate\Support\Facades\View::hasSection('bottom_nav') || request()->routeIs('cashier.*'))
        <nav class="fixed bottom-0 inset-x-0 bg-white border-t-2 border-pink-200 z-30">
            <div class="max-w-lg mx-auto grid grid-cols-3 text-center">
                @hasSection('bottom_nav')
                    @yield('bottom_nav')
                @else
                    @foreach ([['cashier.dashboard', 'Catat Baru', 'M12 5v14M5 12h14'], ['cashier.pickup', 'Siap Diambil', 'M5 8h14l-1 12H6L5 8zM9 8V6a3 3 0 016 0v2'], ['cashier.history', 'Riwayat', 'M12 7v5l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z']] as [$rute, $label, $ikon])
                        @php $aktif = request()->routeIs($rute); @endphp
                        <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                            class="flex flex-col items-center justify-center gap-1 min-h-16 text-sm font-semibold {{ $aktif ? 'text-pink-700' : 'text-gray-500' }}">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $ikon }}" />
                            </svg>
                            {{ $label }}
                        </a>
                    @endforeach
                @endif
            </div>
        </nav>
    @endif

    {{-- Dialog konfirmasi bottom sheet & anti klik ganda (integrasi dari fandy/ui.blade.php) --}}
    <dialog id="konfirmasi" aria-labelledby="k-judul"
        class="mt-auto mb-0 mx-auto w-full max-w-lg rounded-t-3xl bg-white p-5 backdrop:bg-black/40">
        <div class="rounded-2xl bg-pink-50 p-4 mb-4">
            <h2 id="k-judul" class="text-2xl font-bold"></h2>
            <p id="k-detail" class="mt-2 font-semibold text-pink-700"></p>
            <p id="k-pesan" class="mt-2 text-gray-600"></p>
        </div>
        <button type="button" id="k-ya"
            class="w-full px-4 py-2 rounded-2xl bg-pink-500 text-white font-semibold"></button>
        <button type="button" id="k-batal"
            class="mt-2 w-full px-4 py-2 rounded-2xl border border-pink-200 text-pink-700 font-semibold">Batal</button>
    </dialog>

    <script>
        (function() {
            const dialog = document.getElementById('konfirmasi');
            const btnYa = document.getElementById('k-ya');
            const btnBatal = document.getElementById('k-batal');
            if (!dialog || !btnYa || !btnBatal) return;

            const isi = (id, teks) => {
                const el = document.getElementById(id);
                if (el) el.textContent = teks || '';
            };
            let target = null;

            function kirim(form) {
                const tombol = form.querySelector('button[type="submit"]');
                if (!tombol) return;
                tombol.disabled = true;
                tombol.classList.add('inline-flex', 'items-center', 'justify-center', 'gap-2', 'opacity-75',
                    'cursor-not-allowed');

                const teks = tombol.dataset.loadingText || 'Memproses...';
                tombol.innerHTML = `
        <svg class="animate-spin h-5 w-5 text-current shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span></span>
    `;
                tombol.querySelector('span').textContent = teks;

            }

            document.addEventListener('submit', function(e) {
                if (e.defaultPrevented) return;
                const form = e.target;
                const method = (form.getAttribute('method') || 'get').toLowerCase();
                const action = (form.getAttribute('action') || '').replace(/\/+$/, '');
                if (method !== 'post' || action.endsWith('/logout')) return;

                if (form.dataset.judul && typeof dialog.showModal === 'function') {
                    e.preventDefault();
                    target = form;
                    isi('k-judul', form.dataset.judul);
                    isi('k-detail', form.dataset.detail);
                    isi('k-pesan', form.dataset.pesan);
                    isi('k-ya', form.dataset.ya);
                    dialog.showModal();
                    return;
                }
                kirim(form);
            });

            btnYa.addEventListener('click', function() {
                if (!target) return;
                const formToSubmit = target;
                target = null;
                dialog.close();
                kirim(formToSubmit);
                formToSubmit.submit();
            });

            btnBatal.addEventListener('click', function() {
                target = null;
                dialog.close();
            });

            dialog.addEventListener('cancel', function() {
                target = null;
            });

            window.addEventListener('pageshow', e => {
                if (e.persisted) location.reload();
            });
        })();
    </script>

</body>

</html>
