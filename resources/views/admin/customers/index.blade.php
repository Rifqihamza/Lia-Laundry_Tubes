{{--
    HALAMAN: CRUD Master Pelanggan (admin/customers/index.blade.php)
    PIC FE & UI/UX: Zharfan
    VARIABEL: $customers (Paginator Customer), $search (string|null)
    ROUTES:
    - Store  : POST {{ route('admin.customers.store') }}
    - Update : PUT {{ route('admin.customers.update', $customer->id) }}
    - Delete : DELETE {{ route('admin.customers.destroy', $customer->id) }}
--}}
@extends('layouts.app')

@section('title', 'Master Pelanggan — Lia Laundry')

@section('content')
    <section id="customers-page" data-has-errors="{{ $errors->any() ? '1' : '0' }}"
        class="w-full flex flex-col space-y-4 pb-6">

        {{-- Header Halaman --}}
        <div class="bg-pink-700 text-white rounded-xl p-5 shadow-sm">
            <h1 class="text-2xl font-bold tracking-tight">Master Data Pelanggan</h1>
            <p class="text-base text-pink-100 mt-1">Kelola nama, nomor WhatsApp, dan catatan pelanggan</p>
        </div>

        {{-- Navigasi 3 Data Master --}}
        <nav aria-label="Menu Data Master" class="grid grid-cols-3 gap-2">
            <a href="{{ route('admin.services.index') }}"
                class="min-h-[54px] px-2 py-3 bg-white border border-pink-200 hover:bg-pink-50 active:bg-pink-100 text-pink-800 font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm transition">
                Layanan
            </a>
            <a href="{{ route('admin.customers.index') }}" aria-current="page"
                class="min-h-[54px] px-2 py-3 bg-pink-700 text-white font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm">
                Pelanggan
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="min-h-[54px] px-2 py-3 bg-white border border-pink-200 hover:bg-pink-50 active:bg-pink-100 text-pink-800 font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm transition">
                Akun Staf
            </a>
        </nav>

        {{-- Tombol Tambah Pelanggan --}}
        <button type="button" id="btn-open-tambah-customer"
            class="w-full min-h-[54px] px-4 bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm flex items-center justify-center gap-2 transition cursor-pointer">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            TAMBAH PELANGGAN
        </button>

        {{-- Form Pencarian Pelanggan Ringkas --}}
        <form action="{{ route('admin.customers.index') }}" method="GET"
            class="bg-white rounded-2xl border border-pink-200 p-3 shadow-sm space-y-2">
            <div class="flex gap-2">
                <input id="search_customer" type="text" name="q" value="{{ $search }}"
                    aria-label="Cari nama atau nomor HP pelanggan" placeholder="Cari nama atau nomor HP..."
                    class="w-full min-w-0 h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                <button type="submit"
                    class="shrink-0 min-h-[54px] px-5 bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm transition cursor-pointer">
                    Cari
                </button>
            </div>
            @if ($search)
                <div class="flex items-center justify-between px-1 text-sm">
                    <span class="text-zinc-600">Hasil untuk: <strong>{{ $search }}</strong></span>
                    <a href="{{ route('admin.customers.index') }}" class="font-bold text-pink-700 underline">
                        Reset
                    </a>
                </div>
            @endif
        </form>

        {{-- Tabel Data Pelanggan --}}
        <div class="bg-white rounded-2xl border border-pink-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-pink-100 flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-zinc-900">Daftar Pelanggan ({{ $customers->total() }})</h2>
                <span class="text-xs font-medium text-zinc-500">Geser ke samping &rarr;</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[540px] text-left border-collapse">
                    <thead>
                        <tr class="bg-pink-50 border-b border-pink-200 text-sm font-bold text-pink-900">
                            <th class="px-4 py-3 whitespace-nowrap">Nama</th>
                            <th class="px-3 py-3 whitespace-nowrap">No. WA</th>
                            <th class="px-3 py-3 whitespace-nowrap">Catatan</th>
                            <th class="px-4 py-3 whitespace-nowrap text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-100 text-sm text-zinc-800">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-pink-50/50 transition">
                                <td class="px-4 py-3 font-bold text-base text-zinc-900">
                                    {{ $customer->name }}
                                </td>
                                <td class="px-3 py-3 font-semibold text-pink-700 whitespace-nowrap">
                                    {{ $customer->phone }}
                                </td>
                                <td class="px-3 py-3 text-zinc-600 max-w-[160px] truncate" title="{{ $customer->notes }}">
                                    {{ $customer->notes ?: '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button"
                                            class="btn-edit-customer min-h-[40px] px-3 rounded-lg bg-pink-50 hover:bg-pink-100 text-pink-800 border border-pink-300 font-bold text-sm transition cursor-pointer"
                                            data-id="{{ $customer->id }}"
                                            data-update-url="{{ route('admin.customers.update', $customer->id) }}"
                                            data-name="{{ $customer->name }}" data-phone="{{ $customer->phone }}"
                                            data-notes="{{ $customer->notes }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST"
                                            data-judul="Hapus Pelanggan"
                                            data-detail="{{ $customer->name }} ({{ $customer->phone }})"
                                            data-pesan="Pastikan pelanggan ini sudah tidak memiliki transaksi aktif."
                                            data-ya="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="min-h-[40px] px-3 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold text-sm transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-base text-zinc-600">
                                    {{ $search ? 'Pelanggan tidak ditemukan untuk kata kunci tersebut.' : 'Belum ada data pelanggan.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pt-1 overflow-x-auto">
            {{ $customers->withQueryString()->links() }}
        </div>

        {{-- Modal Tambah Pelanggan Baru --}}
        <dialog id="modal-tambah-customer" aria-labelledby="title-tambah-customer"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/40">
            <div class="max-h-[85vh] overflow-y-auto p-5 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-pink-100">
                    <h2 id="title-tambah-customer" class="text-xl font-bold text-zinc-900">Tambah Pelanggan Baru</h2>
                    <button type="button" data-close-modal="modal-tambah-customer" aria-label="Tutup"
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

                <form id="form-tambah-customer" action="{{ route('admin.customers.store') }}" method="POST"
                    class="space-y-3">
                    @csrf

                    <div class="space-y-1">
                        <label for="create_customer_name" class="block text-base font-semibold text-zinc-700">
                            Nama Lengkap Pelanggan
                        </label>
                        <input id="create_customer_name" type="text" name="name" value="{{ old('name') }}"
                            placeholder="Nama Lengkap Pelanggan" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="space-y-1">
                        <label for="create_customer_phone" class="block text-base font-semibold text-zinc-700">
                            Nomor WhatsApp
                        </label>
                        <input id="create_customer_phone" type="tel" inputmode="tel" name="phone"
                            value="{{ old('phone') }}" placeholder="Nomor WhatsApp (0812...)" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="space-y-1">
                        <label for="create_customer_notes" class="block text-base font-semibold text-zinc-700">
                            Catatan Khusus (Opsional)
                        </label>
                        <input id="create_customer_notes" type="text" name="notes" value="{{ old('notes') }}"
                            placeholder="Contoh: pisah baju putih"
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="pt-2 space-y-2">
                        <button type="submit"
                            class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm transition cursor-pointer">
                            SIMPAN PELANGGAN
                        </button>
                        <button type="button" data-close-modal="modal-tambah-customer"
                            class="w-full min-h-[54px] bg-white hover:bg-pink-50 text-pink-700 border border-pink-200 text-base font-bold rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </dialog>

        {{-- Modal Edit Pelanggan --}}
        <dialog id="modal-edit-customer" aria-labelledby="title-edit-customer"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/40">
            <div class="max-h-[85vh] overflow-y-auto p-5 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-pink-100">
                    <h2 id="title-edit-customer" class="text-xl font-bold text-zinc-900">Edit Data Pelanggan</h2>
                    <button type="button" data-close-modal="modal-edit-customer" aria-label="Tutup"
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

                <form id="form-edit-customer" action="" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1">
                        <label for="edit_customer_name" class="block text-base font-semibold text-zinc-700">
                            Nama Lengkap
                        </label>
                        <input id="edit_customer_name" type="text" name="name" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="space-y-1">
                        <label for="edit_customer_phone" class="block text-base font-semibold text-zinc-700">
                            Nomor WhatsApp
                        </label>
                        <input id="edit_customer_phone" type="tel" inputmode="tel" name="phone" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="space-y-1">
                        <label for="edit_customer_notes" class="block text-base font-semibold text-zinc-700">
                            Catatan Khusus
                        </label>
                        <input id="edit_customer_notes" type="text" name="notes"
                            placeholder="Catatan khusus (opsional)"
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="pt-2 space-y-2">
                        <button type="submit"
                            class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm transition cursor-pointer">
                            UBAH DATA
                        </button>
                        <button type="button" data-close-modal="modal-edit-customer"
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
            const page = document.getElementById('customers-page');
            const modalTambah = document.getElementById('modal-tambah-customer');
            const modalEdit = document.getElementById('modal-edit-customer');
            const formTambah = document.getElementById('form-tambah-customer');
            const formEdit = document.getElementById('form-edit-customer');
            const STORAGE_KEY = 'll_customer_modal';
            let activeEditId = null;

            const sembunyikanError = modal => {
                const box = modal?.querySelector('[data-modal-errors]');
                if (box) box.classList.add('hidden');
            };

            const bukaModalEdit = (btn, tampilkanError = false) => {
                activeEditId = btn.dataset.id;
                formEdit.action = btn.dataset.updateUrl;
                document.getElementById('edit_customer_name').value = btn.dataset.name || '';
                document.getElementById('edit_customer_phone').value = btn.dataset.phone || '';
                document.getElementById('edit_customer_notes').value = btn.dataset.notes || '';
                if (!tampilkanError) sembunyikanError(modalEdit);
                modalEdit.showModal();
            };

            document.getElementById('btn-open-tambah-customer')?.addEventListener('click', () => {
                sembunyikanError(modalTambah);
                modalTambah.showModal();
            });

            document.querySelectorAll('.btn-edit-customer').forEach(btn => {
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
                        const targetBtn = Array.from(document.querySelectorAll('.btn-edit-customer'))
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
