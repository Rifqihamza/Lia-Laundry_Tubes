<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $order->invoice_code }} — Lia Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="px-8 py-6">

    <div class="w-full max-w-md h-full bg-white border shadow">

        {{-- Title Receipt --}}
        <div class="bg-blue-500 px-4 py-2 relative">
            <span class="w-20 h-20 rounded-full absolute top-2 left-2 bg-black"></span>
            <span>
                <h1 class="text-3xl font-bold font-mono text-white">LIA Laundry</h1>
                <p>Cuci </p>
            </span>
        </div>

        {{-- </div> --}}
        {{-- Silakan desain ulang bebas di dalam container ini --}}
        {{-- <div class="max-w-md mx-auto">
        {{-- <h1 class="text-xl font-bold tracking-tight">LIA LAUNDRY</h1>
        <p class="font-mono text-sm text-stone-600">{{ $order->invoice_code }}</p>

        <hr class="my-4 border-dashed border-stone-400">

        <p>Pelanggan: <strong>{{ $order->customer->name }}</strong></p>
        <p>Layanan: {{ $order->service->service_name }} ({{ $order->weight_kg }} Kg)</p>
        <p>Status Cucian: <strong>{{ $order->laundry_status }}</strong></p>
        <p>Status Bayar: <strong>{{ $order->payment_status }}</strong></p>
        <p class="text-lg font-bold mt-2">
            Total: Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
        </p>

        <div class="mt-6">
            <a href="{{ route('nota.pdf', $order->id) }}"
                class="block w-full text-center py-3 bg-stone-900 text-white font-semibold">
                Unduh Struk PDF
            </a>
        </div> --}}
        {{-- </div> --}}

</body>

</html>
