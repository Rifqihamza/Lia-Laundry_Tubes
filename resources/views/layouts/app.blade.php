<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lia Laundry')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-900 text-base antialiased pb-24">

    <!-- Header -->
    @auth
        <header id="app-header" class="hidden bg-slate-900 text-white px-4 py-3 sticky top-0 z-30 shadow">
            <div class="max-w-lg mx-auto flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-bold leading-tight">Lia Laundry</h1>
                    <p id="header-user-info" class="text-sm text-slate-300"></p>
                </div>
                <button type="button" id="btn-logout"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
                    Keluar
                </button>
            </div>
        </header>
    @endauth

    <!-- KONTEN UTAMA (Lebar mobile-first max-w-lg di tengah layar) -->
    <main class="max-w-lg mx-auto px-4 pt-5 h-dvh w-max">

        <!-- Notifikasi Sukses Otomatis -->
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-700 text-green-900 p-4 rounded-lg mb-4 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error Validasi Otomatis -->
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-600 text-red-900 p-4 rounded-lg mb-4">
                <ul class="list-disc list-inside space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- TEMPAT ISI HALAMAN MASING-MASING ROLE -->
        @yield('content')
    </main>

    <!-- Navigasi Bawah -->
    @hasSection('bottom_nav')
        <nav class="fixed bottom-0 inset-x-0 bg-white border-t-2 border-slate-200 z-30">
            <div class="max-w-lg mx-auto grid grid-cols-3 text-center">
                @yield('bottom_nav')
            </div>
        </nav>
    @endif
    <script src="{{ asset('js/api.js') }}"></script>
    @stack('scripts')
</body>

</html>
