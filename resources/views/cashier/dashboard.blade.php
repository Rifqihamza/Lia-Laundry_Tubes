{{--
    HALAMAN: Catat Order Baru Kasir (cashier/dashboard.blade.php)
    PIC FE & UI/UX: Fandy
    VARIABEL DARI CONTROLLER:
    - $customers : Collection Customer (id, name, phone)
    - $services  : Collection LaundryService (id, service_name, price_per_kg, estimated_days)
    ACTION FORM WAJIB (JANGAN UBAH NAME INPUT):
    - Form POST {{ route('cashier.orders.store') }} + @csrf
    - Input: customer_mode ('existing' | 'new'), customer_id, new_customer_name, new_customer_phone,
             new_customer_notes, service_id, weight_kg, payment_option ('now' | 'later'), payment_method ('cash' | 'qris')
--}}
@extends('layouts.app')

@section('title', 'Catat Order Baru — Kasir Lia Laundry')

@section('content')
    @include('fandy.judul', ['area' => 'Area Kasir', 'judul' => 'Catat Order Baru'])

    <form action="{{ route('cashier.orders.store') }}" method="POST" id="form-order" class="space-y-4">
        @csrf

        <fieldset class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm space-y-3">
            <legend class="sr-only">Data Pelanggan</legend>
            <h2 class="text-lg font-semibold">Pelanggan</h2>
            <div class="grid grid-cols-2 gap-2">
                <label>
                    <input type="radio" name="customer_mode" value="existing" class="sr-only peer"
                        {{ old('customer_mode', 'existing') === 'existing' ? 'checked' : '' }}>
                    <span
                        class="flex items-center justify-center text-center min-h-13.5 px-3 rounded-2xl border-2 border-pink-200 bg-white font-semibold cursor-pointer peer-checked:border-pink-700 peer-checked:bg-pink-100 peer-checked:text-pink-700 peer-focus-visible:ring-2 peer-focus-visible:ring-pink-700 h-full">Pelanggan
                        Lama</span>
                </label>
                <label>
                    <input type="radio" name="customer_mode" value="new" class="sr-only peer"
                        {{ old('customer_mode', 'existing') === 'new' ? 'checked' : '' }}>
                    <span
                        class="flex items-center justify-center text-center min-h-13.5 px-3 rounded-2xl border-2 border-pink-200 bg-white font-semibold cursor-pointer peer-checked:border-pink-700 peer-checked:bg-pink-100 peer-checked:text-pink-700 peer-focus-visible:ring-2 peer-focus-visible:ring-pink-700 h-full">Pelanggan
                        Baru</span>
                </label>
            </div>

            <div id="blok-lama" class="space-y-2">
                <label for="cari-pelanggan" class="block font-semibold">Cari pelanggan</label>
                <input type="search" id="cari-pelanggan" placeholder="Ketik nama atau no. WA" autocomplete="off"
                    class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                <label for="customer_id" class="block font-semibold">Pilih pelanggan terdaftar</label>
                <select name="customer_id" id="customer_id"
                    class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                    <option value="">-- Pilih Nama / No. WA --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="blok-baru" class="space-y-2">
                <label for="new_customer_name" class="block font-semibold">Nama pelanggan baru</label>
                <input type="text" name="new_customer_name" id="new_customer_name" maxlength="100"
                    value="{{ old('new_customer_name') }}" placeholder="Contoh: Ibu Rina"
                    class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                <label for="new_customer_phone" class="block font-semibold">Nomor WhatsApp</label>
                <input type="tel" name="new_customer_phone" id="new_customer_phone" maxlength="20" inputmode="tel"
                    value="{{ old('new_customer_phone') }}" placeholder="0812xxxxxxxx"
                    class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                <label for="new_customer_notes" class="block font-semibold">Catatan (opsional)</label>
                <input type="text" name="new_customer_notes" id="new_customer_notes"
                    value="{{ old('new_customer_notes') }}"
                    class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
            </div>
        </fieldset>

        <div class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm space-y-2">
            <label for="service_id" class="block font-semibold">Paket layanan</label>
            <select name="service_id" id="service_id" required
                class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                <option value="">-- Pilih Paket Layanan --</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" data-price="{{ $service->price_per_kg }}"
                        data-days="{{ $service->estimated_days }}"
                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                        {{ $service->service_name }} — Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/kg
                        ({{ $service->estimated_days }} hari)
                    </option>
                @endforeach
            </select>
            <label for="weight_kg" class="block font-semibold">Berat cucian (kg)</label>
            <input type="number" step="0.01" min="0.1" max="500" inputmode="decimal" name="weight_kg"
                id="weight_kg" value="{{ old('weight_kg') }}" required placeholder="Contoh: 3.5"
                class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
            <p id="estimasi" class="text-sm text-gray-600"></p>
        </div>

        <div class="rounded-[20px] border border-pink-200 bg-pink-100 p-4 flex items-center justify-between gap-3">
            <span class="font-semibold">Total bayar</span>
            <output id="total" class="text-[28px] font-bold text-pink-700">Rp 0</output>
        </div>

        <fieldset class="rounded-[20px] border border-pink-200 bg-white p-4 shadow-sm space-y-3">
            <legend class="sr-only">Waktu dan Metode Pembayaran</legend>
            <h2 class="text-lg font-semibold">Pembayaran</h2>
            <div class="grid grid-cols-2 gap-2">
                <label>
                    <input type="radio" name="payment_option" value="now" class="sr-only peer"
                        {{ old('payment_option', 'now') === 'now' ? 'checked' : '' }}>
                    <span
                        class="flex items-center justify-center text-center min-h-13.5 px-3 rounded-2xl border-2 border-pink-200 bg-white font-semibold cursor-pointer peer-checked:border-pink-700 peer-checked:bg-pink-100 peer-checked:text-pink-700 peer-focus-visible:ring-2 peer-focus-visible:ring-pink-700 h-full">Bayar
                        Sekarang</span>
                </label>
                <label>
                    <input type="radio" name="payment_option" value="later" class="sr-only peer"
                        {{ old('payment_option', 'now') === 'later' ? 'checked' : '' }}>
                    <span
                        class="flex items-center justify-center text-center min-h-13.5 px-3 rounded-2xl border-2 border-pink-200 bg-white font-semibold cursor-pointer peer-checked:border-pink-700 peer-checked:bg-pink-100 peer-checked:text-pink-700 peer-focus-visible:ring-2 peer-focus-visible:ring-pink-700 h-full">Bayar
                        Saat Ambil</span>
                </label>
            </div>
            <div id="blok-metode" class="space-y-2">
                <label for="payment_method" class="block font-semibold">Metode bayar</label>
                <select name="payment_method" id="payment_method"
                    class="w-full h-14 rounded-2xl border-2 border-pink-400 bg-white px-4 text-base focus:border-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-200">
                    <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Tunai (Cash)</option>
                    <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
        </fieldset>

        <button type="submit"
            class="w-full min-h-13.5 rounded-2xl bg-linear-to-r from-pink-600 to-pink-700 text-white font-semibold disabled:opacity-60">Simpan
            Order &amp; Kirim Nota WA</button>
    </form>

    @include('fandy.ui')

    <script>
        (function() {
            const form = document.getElementById('form-order');
            const el = id => document.getElementById(id);
            const pilihan = [...el('customer_id').options].slice(1).map(o => o.cloneNode(true));

            function perbarui() {
                const baru = form.customer_mode.value === 'new';
                el('blok-baru').hidden = !baru;
                el('blok-lama').hidden = baru;
                el('customer_id').required = !baru;
                el('new_customer_name').required = baru;
                el('new_customer_phone').required = baru;
                el('blok-metode').hidden = form.payment_option.value !== 'now';

                const paket = el('service_id').selectedOptions[0];
                const total = (parseFloat(el('weight_kg').value) || 0) * (parseFloat(paket.dataset.price) || 0);
                el('total').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
                el('estimasi').textContent = paket.dataset.days ? 'Estimasi selesai ' + paket.dataset.days + ' hari' :
                    '';
            }

            el('cari-pelanggan').addEventListener('input', function() {
                const kata = this.value.trim().toLowerCase();
                const hasil = pilihan.filter(o => o.textContent.toLowerCase().includes(kata));
                const select = el('customer_id');
                const terpilih = select.value;
                select.length = 1;
                hasil.forEach(o => select.add(o.cloneNode(true)));
                select.value = hasil.some(o => o.value === terpilih) ? terpilih : '';
                if (kata && hasil.length === 1) select.value = hasil[0].value;
                select.options[0].textContent = hasil.length ? '-- Pilih Nama / No. WA --' :
                    'Tidak ditemukan, pilih Pelanggan Baru';
            });
            el('cari-pelanggan').addEventListener('keydown', e => {
                if (e.key === 'Enter') e.preventDefault();
            });

            form.addEventListener('input', perbarui);
            form.addEventListener('change', perbarui);
            perbarui();
        })();
    </script>
@endsection

@section('bottom_nav')
    @include('fandy.nav-kasir')
@endsection
