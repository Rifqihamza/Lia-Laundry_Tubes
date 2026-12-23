{{-- KONTRAK DATA (layouts/app)
     Layout utama semua halaman. JANGAN ubah/hapus:
     - route('logout') + @csrf pada form Keluar
     - auth()->user()->name & ->role
     - session('success'), $errors (alert)
     - @yield('title'), @yield('content'), @yield('bottom_nav') (maks. 3 menu per role)
     Boleh diubah: class Tailwind / tampilan saja. --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lia Laundry')</title>
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%23be185d'/%3E%3Ctext x='50' y='68' font-size='60' font-weight='bold' text-anchor='middle' fill='white' font-family='Arial'%3EL%3C/text%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-50 text-gray-900 text-base antialiased pb-24">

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
                        class="min-h-[44px] bg-white text-pink-700 hover:bg-pink-100 font-bold px-4 rounded-xl text-base shadow-sm">
                        Keluar
                    </button>
                </form>
            </div>
        </header>
    @endauth

    <main class="w-full max-w-lg mx-auto px-4 pt-5 min-h-dvh">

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

        @yield('content')
    </main>

    @hasSection('bottom_nav')
        <nav class="fixed bottom-0 inset-x-0 bg-white border-t-2 border-pink-200 z-30">
            <div class="max-w-lg mx-auto grid grid-cols-3 text-center">
                @yield('bottom_nav')
            </div>
        </nav>
    @endif

</body>

</html>