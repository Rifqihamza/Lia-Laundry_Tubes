{{--
    HALAMAN: CRUD Master Paket Layanan (admin/services/index.blade.php)
    PIC FE & UI/UX: Zufar
    VARIABEL: $services (Collection LaundryService)
    ROUTES:
    - Store  : POST {{ route('admin.services.store') }}
    - Update : PUT {{ route('admin.services.update', $service->id) }}
    - Delete : DELETE {{ route('admin.services.destroy', $service->id) }}
--}}
@extends('layouts.app')

@section('title', 'Master Paket Layanan — Lia Laundry')

@section('content')
    <section id="services-page" data-has-errors="{{ $errors->any() ? '1' : '0' }}" class="w-full flex flex-col space-y-4 pb-6">

        {{-- Header Halaman --}}
        <div class="bg-pink-700 text-white rounded-xl p-5 shadow-sm">
            <h1 class="text-2xl font-bold tracking-tight">Master Paket Layanan</h1>
            <p class="text-base text-pink-100 mt-1">Atur nama paket, tarif per kg, dan estimasi selesai</p>
        </div>

        {{-- Navigasi 3 Data Master --}}
        <nav aria-label="Menu Data Master" class="grid grid-cols-3 gap-2">
            <a href="{{ route('admin.services.index') }}" aria-current="page"
                class="min-h-[54px] px-2 py-3 bg-pink-700 text-white font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm">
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

        {{-- Baris Tombol Tambah --}}
        <button type="button" id="btn-open-tambah-service"
            class="w-full min-h-[54px] px-4 bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm flex items-center justify-center gap-2 transition cursor-pointer">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            TAMBAH PAKET LAYANAN
        </button>

        {{-- Tabel Data Paket Layanan --}}
        <div class="bg-white rounded-2xl border border-pink-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-pink-100 flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-zinc-900">Daftar Paket ({{ $services->count() }})</h2>
                <span class="text-xs font-medium text-zinc-500">Geser ke samping &rarr;</span>
            </div>

            <div class="overflow-auto">
                <table class="w-full min-w-[560px] text-left border-collapse">
                    <thead>
                        <tr class="bg-pink-50 border-b border-pink-200 text-sm font-bold text-pink-900">
                            <th class="px-4 py-3 whitespace-nowrap">Nama Layanan</th>
                            <th class="px-3 py-3 whitespace-nowrap text-right">Harga / Kg</th>
                            <th class="px-3 py-3 whitespace-nowrap text-center">Estimasi</th>
                            <th class="px-3 py-3 whitespace-nowrap text-center">Status</th>
                            <th class="px-4 py-3 whitespace-nowrap text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-100 text-sm text-zinc-800">
                        @forelse ($services as $service)
                            <tr
                                class="{{ $service->is_active ? 'hover:bg-pink-50/50' : 'bg-zinc-50 text-zinc-500' }} transition">
                                <td class="px-4 py-3 font-bold text-base text-zinc-900">
                                    {{ $service->service_name }}
                                </td>
                                <td class="px-3 py-3 font-semibold text-pink-700 text-right whitespace-nowrap">
                                    Rp {{ number_format((float) $service->price_per_kg, 0, ',', '.') }}
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    {{ $service->estimated_days }} hari
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    <span
                                        class="inline-block px-2.5 py-1 rounded-full text-xs font-bold border {{ $service->is_active ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300' }}">
                                        {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button"
                                            class="btn-edit-service min-h-[40px] px-3 rounded-lg bg-pink-50 hover:bg-pink-100 text-pink-800 border border-pink-300 font-bold text-sm transition cursor-pointer"
                                            data-id="{{ $service->id }}"
                                            data-update-url="{{ route('admin.services.update', $service->id) }}"
                                            data-name="{{ $service->service_name }}"
                                            data-price="{{ (int) $service->price_per_kg }}"
                                            data-days="{{ $service->estimated_days }}"
                                            data-active="{{ $service->is_active ? '1' : '0' }}">
                                            Edit
                                        </button>

                                        @if ($service->is_active)
                                            <form action="{{ route('admin.services.destroy', $service->id) }}"
                                                method="POST" data-judul="Nonaktifkan Layanan"
                                                data-detail="{{ $service->service_name }}"
                                                data-pesan="Layanan ini tidak akan muncul di pilihan order kasir sampai diaktifkan kembali."
                                                data-ya="Ya, Nonaktifkan">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="min-h-[40px] px-3 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold text-sm transition cursor-pointer">
                                                    Nonaktif
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.services.update', $service->id) }}"
                                                method="POST" data-judul="Aktifkan Layanan"
                                                data-detail="{{ $service->service_name }}"
                                                data-pesan="Layanan ini akan muncul kembali di pilihan order kasir."
                                                data-ya="Ya, Aktifkan">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="service_name"
                                                    value="{{ $service->service_name }}">
                                                <input type="hidden" name="price_per_kg"
                                                    value="{{ (int) $service->price_per_kg }}">
                                                <input type="hidden" name="estimated_days"
                                                    value="{{ $service->estimated_days }}">
                                                <input type="hidden" name="is_active" value="1">
                                                <button type="submit"
                                                    class="min-h-[40px] px-3 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 border border-green-200 font-bold text-sm transition cursor-pointer">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-base text-zinc-600">
                                    Belum ada data paket layanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Tambah Paket Baru --}}
        <dialog id="modal-tambah-service" aria-labelledby="title-tambah-service"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/40">
            <div class="max-h-[85vh] overflow-y-auto p-5 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-pink-100">
                    <h2 id="title-tambah-service" class="text-xl font-bold text-zinc-900">Tambah Paket Baru</h2>
                    <button type="button" data-close-modal="modal-tambah-service" aria-label="Tutup"
                        class="w-10 h-10 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-bold text-xl flex items-center justify-center cursor-pointer">
                        &times;
                    </button>
                </div>

                @if ($errors->any())
                    <div data-modal-errors
                        class="hidden bg-red-50 border border-red-300 border-l-4 border-l-red-600 text-red-900 p-3 rounded-xl text-sm font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form id="form-tambah-service" action="{{ route('admin.services.store') }}" method="POST"
                    class="space-y-3">
                    @csrf

                    <div class="space-y-1">
                        <label for="create_service_name" class="block text-base font-semibold text-zinc-700">Nama
                            Layanan</label>
                        <input id="create_service_name" type="text" name="service_name"
                            value="{{ old('service_name') }}" placeholder="Contoh: Cuci Setrika" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label for="create_price_per_kg" class="block text-base font-semibold text-zinc-700">
                                Harga per Kg (Rp)
                            </label>
                            <input id="create_price_per_kg" type="number" inputmode="numeric" name="price_per_kg"
                                value="{{ old('price_per_kg') }}" min="0" step="1"
                                placeholder="Contoh: 7000" required
                                class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        </div>

                        <div class="space-y-1">
                            <label for="create_estimated_days" class="block text-base font-semibold text-zinc-700">
                                Estimasi Hari
                            </label>
                            <input id="create_estimated_days" type="number" inputmode="numeric" name="estimated_days"
                                value="{{ old('estimated_days', 2) }}" min="0" step="1"
                                placeholder="Contoh: 2" required
                                class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        </div>
                    </div>

                    <div class="pt-2 space-y-2">
                        <button type="submit"
                            class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm transition cursor-pointer">
                            SIMPAN LAYANAN
                        </button>
                        <button type="button" data-close-modal="modal-tambah-service"
                            class="w-full min-h-[54px] bg-white hover:bg-pink-50 text-pink-700 border border-pink-200 text-base font-bold rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </dialog>

        {{-- Modal Edit Paket Layanan --}}
        <dialog id="modal-edit-service" aria-labelledby="title-edit-service"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/40">
            <div class="max-h-[85vh] overflow-y-auto p-5 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-pink-100">
                    <h2 id="title-edit-service" class="text-xl font-bold text-zinc-900">Edit Paket Layanan</h2>
                    <button type="button" data-close-modal="modal-edit-service" aria-label="Tutup"
                        class="w-10 h-10 shrink-0 rounded-xl bg-pink-50 hover:bg-pink-100 text-pink-700 font-bold text-xl flex items-center justify-center cursor-pointer">
                        &times;
                    </button>
                </div>

                @if ($errors->any())
                    <div data-modal-errors
                        class="hidden bg-red-50 border border-red-300 border-l-4 border-l-red-600 text-red-900 p-3 rounded-xl text-sm font-medium space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form id="form-edit-service" action="" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1">
                        <label for="edit_service_name" class="block text-base font-semibold text-zinc-700">Nama
                            Layanan</label>
                        <input id="edit_service_name" type="text" name="service_name" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label for="edit_service_price" class="block text-base font-semibold text-zinc-700">
                                Harga per Kg (Rp)
                            </label>
                            <input id="edit_service_price" type="number" inputmode="numeric" name="price_per_kg"
                                min="0" step="1" required
                                class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        </div>

                        <div class="space-y-1">
                            <label for="edit_service_days" class="block text-base font-semibold text-zinc-700">
                                Estimasi Hari
                            </label>
                            <input id="edit_service_days" type="number" inputmode="numeric" name="estimated_days"
                                min="0" step="1" required
                                class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="edit_service_active" class="block text-base font-semibold text-zinc-700">
                            Status Layanan
                        </label>
                        <select id="edit_service_active" name="is_active"
                            class="w-full h-14 px-3 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <div class="pt-2 space-y-2">
                        <button type="submit"
                            class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm transition cursor-pointer">
                            UBAH LAYANAN
                        </button>
                        <button type="button" data-close-modal="modal-edit-service"
                            class="w-full min-h-[54px] bg-white hover:bg-pink-50 text-pink-700 border border-pink-200 text-base font-bold rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </dialog>

    </section>

    <script>
        (function() {
            const page = document.getElementById('services-page');
            const modalTambah = document.getElementById('modal-tambah-service');
            const modalEdit = document.getElementById('modal-edit-service');
            const formTambah = document.getElementById('form-tambah-service');
            const formEdit = document.getElementById('form-edit-service');
            const STORAGE_KEY = 'll_service_modal';
            let activeEditId = null;

            const sembunyikanError = modal => {
                const box = modal?.querySelector('[data-modal-errors]');
                if (box) box.classList.add('hidden');
            };

            const bukaModalEdit = (btn, tampilkanError = false) => {
                activeEditId = btn.dataset.id;
                formEdit.action = btn.dataset.updateUrl;
                document.getElementById('edit_service_name').value = btn.dataset.name || '';
                document.getElementById('edit_service_price').value = btn.dataset.price || '';
                document.getElementById('edit_service_days').value = btn.dataset.days || '0';
                document.getElementById('edit_service_active').value = btn.dataset.active || '1';
                if (!tampilkanError) sembunyikanError(modalEdit);
                modalEdit.showModal();
            };

            document.getElementById('btn-open-tambah-service')?.addEventListener('click', () => {
                sembunyikanError(modalTambah);
                modalTambah.showModal();
            });

            document.querySelectorAll('.btn-edit-service').forEach(btn => {
                btn.addEventListener('click', () => bukaModalEdit(btn, false));
            });

            document.querySelectorAll('[data-close-modal]').forEach(btn => {
                btn.addEventListener('click', () => document.getElementById(btn.dataset.closeModal)?.close());
            });

            [modalTambah, modalEdit].forEach(modal => {
                modal?.addEventListener('click', e => {
                    if (e.target === modal) modal.close();
                });
            });

            formTambah?.addEventListener('submit', () => {
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                    type: 'create'
                }));
            });

            formEdit?.addEventListener('submit', () => {
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                    type: 'edit',
                    id: activeEditId
                }));
            });

            const saved = sessionStorage.getItem(STORAGE_KEY);
            sessionStorage.removeItem(STORAGE_KEY);
            if (saved && page?.dataset.hasErrors === '1') {
                try {
                    const state = JSON.parse(saved);
                    if (state.type === 'create') {
                        modalTambah.querySelector('[data-modal-errors]')?.classList.remove('hidden');
                        modalTambah.showModal();
                    } else if (state.type === 'edit' && state.id) {
                        const targetBtn = Array.from(document.querySelectorAll('.btn-edit-service'))
                            .find(b => b.dataset.id === String(state.id));
                        if (targetBtn) {
                            modalEdit.querySelector('[data-modal-errors]')?.classList.remove('hidden');
                            bukaModalEdit(targetBtn, true);
                        }
                    }
                } catch (_) {}
            }
        })();
    </script>
@endsection

@section('bottom_nav')
    <a href="{{ route('admin.dashboard') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-semibold text-zinc-600 hover:text-pink-700 hover:bg-pink-50 border-t-4 border-transparent leading-tight">
        Ringkasan
    </a>
    <a href="{{ route('admin.services.index') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-bold text-pink-700 bg-pink-50 border-t-4 border-pink-700 leading-tight">
        Data Master
    </a>
    <a href="{{ route('admin.reports') }}"
        class="flex-1 py-3 px-1 min-h-[56px] flex items-center justify-center text-center text-base font-semibold text-zinc-600 hover:text-pink-700 hover:bg-pink-50 border-t-4 border-transparent leading-tight">
        Laporan
    </a>
@endsection
