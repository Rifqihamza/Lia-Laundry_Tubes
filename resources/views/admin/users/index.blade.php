{{--
    HALAMAN: CRUD Master Akun Staf (admin/users/index.blade.php)
    PIC FE & UI/UX: Zufar
    VARIABEL: $users (Collection User)
    ROUTES:
    - Store  : POST {{ route('admin.users.store') }}
    - Update : PUT {{ route('admin.users.update', $user->id) }}
    - Delete : DELETE {{ route('admin.users.destroy', $user->id) }}
--}}
@extends('layouts.app')

@section('title', 'Master Akun Staf — Lia Laundry')

@section('content')
    <section id="users-page" data-has-errors="{{ $errors->any() ? '1' : '0' }}" class="w-full flex flex-col space-y-4 pb-6">

        {{-- Header Halaman --}}
        <div class="bg-pink-700 text-white rounded-xl p-5 shadow-sm">
            <h1 class="text-2xl font-bold tracking-tight">Master Akun Staf</h1>
            <p class="text-base text-pink-100 mt-1">Kelola akun pemilik, kasir, dan karyawan cuci</p>
        </div>

        {{-- Navigasi 3 Data Master --}}
        <nav aria-label="Menu Data Master" class="grid grid-cols-3 gap-2">
            <a href="{{ route('admin.services.index') }}"
                class="min-h-[54px] px-2 py-3 bg-white border border-pink-200 hover:bg-pink-50 active:bg-pink-100 text-pink-800 font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm transition">
                Layanan
            </a>
            <a href="{{ route('admin.customers.index') }}"
                class="min-h-[54px] px-2 py-3 bg-white border border-pink-200 hover:bg-pink-50 active:bg-pink-100 text-pink-800 font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm transition">
                Pelanggan
            </a>
            <a href="{{ route('admin.users.index') }}" aria-current="page"
                class="min-h-[54px] px-2 py-3 bg-pink-700 text-white font-bold text-base rounded-xl flex items-center justify-center text-center shadow-sm">
                Akun Staf
            </a>
        </nav>

        {{-- Baris Tombol Tambah --}}
        <button type="button" id="btn-open-tambah-user"
            class="w-full min-h-[54px] px-4 bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm flex items-center justify-center gap-2 transition cursor-pointer">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            TAMBAH AKUN STAF
        </button>

        {{-- Tabel Data Akun Staf --}}
        <div class="bg-white rounded-2xl border border-pink-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-pink-100 flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-zinc-900">Daftar Akun ({{ $users->count() }})</h2>
                <span class="text-xs font-medium text-zinc-500">Geser ke samping &rarr;</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left border-collapse">
                    <thead>
                        <tr class="bg-pink-50 border-b border-pink-200 text-sm font-bold text-pink-900">
                            <th class="px-4 py-3 whitespace-nowrap">Nama & Email</th>
                            <th class="px-3 py-3 whitespace-nowrap text-center">Role</th>
                            <th class="px-3 py-3 whitespace-nowrap">No. WA</th>
                            <th class="px-3 py-3 whitespace-nowrap text-center">Status</th>
                            <th class="px-4 py-3 whitespace-nowrap text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-100 text-sm text-zinc-800">
                        @forelse ($users as $user)
                            @php
                                $isSelf = auth()->id() === $user->id;
                                $roleBadges = [
                                    'admin' => 'bg-pink-100 text-pink-800 border-pink-300',
                                    'cashier' => 'bg-blue-100 text-blue-800 border-blue-300',
                                    'employee' => 'bg-amber-100 text-amber-800 border-amber-300',
                                ];
                                $roleBadge = $roleBadges[$user->role] ?? 'bg-slate-100 text-slate-700 border-slate-300';
                            @endphp
                            <tr
                                class="{{ $user->is_active ? 'hover:bg-pink-50/50' : 'bg-zinc-50 text-zinc-500' }} transition">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-base text-zinc-900 flex flex-wrap items-center gap-1.5">
                                        <span>{{ $user->name }}</span>
                                        @if ($isSelf)
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-pink-700 text-white">
                                                Anda
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-sm text-zinc-500 break-all">{{ $user->email }}</div>
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    <span
                                        class="inline-block px-2.5 py-1 rounded-full text-xs font-bold border {{ $roleBadge }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    {{ $user->phone ?: '-' }}
                                </td>
                                <td class="px-3 py-3 text-center whitespace-nowrap">
                                    <span
                                        class="inline-block px-2.5 py-1 rounded-full text-xs font-bold border {{ $user->is_active ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button"
                                            class="btn-edit-user min-h-[40px] px-3 rounded-lg bg-pink-50 hover:bg-pink-100 text-pink-800 border border-pink-300 font-bold text-sm transition cursor-pointer"
                                            data-id="{{ $user->id }}"
                                            data-update-url="{{ route('admin.users.update', $user->id) }}"
                                            data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                                            data-role="{{ $user->role }}" data-phone="{{ $user->phone }}"
                                            data-active="{{ $user->is_active ? '1' : '0' }}"
                                            data-self="{{ $isSelf ? '1' : '0' }}">
                                            Edit
                                        </button>

                                        @if (!$isSelf && $user->is_active)
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                data-judul="Nonaktifkan Akun"
                                                data-detail="{{ $user->name }} ({{ $user->email }})"
                                                data-pesan="Akun ini tidak akan bisa dipakai login sampai diaktifkan kembali."
                                                data-ya="Ya, Nonaktifkan">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="min-h-[40px] px-3 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold text-sm transition cursor-pointer">
                                                    Nonaktif
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-base text-zinc-600">
                                    Belum ada data akun staf.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Tambah Akun Staf --}}
        <dialog id="modal-tambah-user" aria-labelledby="title-tambah-user"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/40">
            <div class="max-h-[85vh] overflow-y-auto p-5 space-y-4">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-pink-100">
                    <h2 id="title-tambah-user" class="text-xl font-bold text-zinc-900">Tambah Akun Staf</h2>
                    <button type="button" data-close-modal="modal-tambah-user" aria-label="Tutup"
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

                <form id="form-tambah-user" action="{{ route('admin.users.store') }}" method="POST" class="space-y-3">
                    @csrf

                    <div class="space-y-1">
                        <label for="create_user_name" class="block text-base font-semibold text-zinc-700">Nama
                            Lengkap</label>
                        <input id="create_user_name" type="text" name="name" value="{{ old('name') }}"
                            placeholder="Nama Lengkap" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="space-y-1">
                        <label for="create_user_email" class="block text-base font-semibold text-zinc-700">Email
                            Login</label>
                        <input id="create_user_email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="Email Login" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="space-y-1">
                        <label for="create_user_password" class="block text-base font-semibold text-zinc-700">Kata
                            Sandi</label>
                        <input id="create_user_password" type="password" name="password" minlength="6"
                            placeholder="Kata Sandi (Min. 6 karakter)" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label for="create_user_role" class="block text-base font-semibold text-zinc-700">Role</label>
                            <select id="create_user_role" name="role" required
                                class="w-full h-14 px-3 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                                <option value="cashier" {{ old('role', 'cashier') === 'cashier' ? 'selected' : '' }}>
                                    Cashier (Kasir)
                                </option>
                                <option value="employee" {{ old('role') === 'employee' ? 'selected' : '' }}>
                                    Employee (Bagian Cuci)
                                </option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                    Admin (Pemilik)
                                </option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label for="create_user_phone" class="block text-base font-semibold text-zinc-700">
                                No. WA (Opsional)
                            </label>
                            <input id="create_user_phone" type="tel" inputmode="tel" name="phone"
                                value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                                class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        </div>
                    </div>

                    <div class="pt-2 space-y-2">
                        <button type="submit"
                            class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm transition cursor-pointer">
                            BUAT AKUN
                        </button>
                        <button type="button" data-close-modal="modal-tambah-user"
                            class="w-full min-h-[54px] bg-white hover:bg-pink-50 text-pink-700 border border-pink-200 text-base font-bold rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </dialog>

        {{-- Modal Edit Akun Staf --}}
        <dialog id="modal-edit-user" aria-labelledby="title-edit-user"
            class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/40">
            <div class="max-h-[85vh] overflow-y-auto p-5 space-y-4">
                <div class="flex items-start justify-between gap-2 pb-3 border-b border-pink-100">
                    <div class="min-w-0">
                        <h2 id="title-edit-user" class="text-xl font-bold text-zinc-900">Edit Akun Staf</h2>
                        <p id="edit_user_email_display" class="text-sm font-semibold text-pink-700 break-all mt-0.5"></p>
                    </div>
                    <button type="button" data-close-modal="modal-edit-user" aria-label="Tutup"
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

                <form id="form-edit-user" action="" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div class="space-y-1">
                        <label for="edit_user_name" class="block text-base font-semibold text-zinc-700">Nama
                            Lengkap</label>
                        <input id="edit_user_name" type="text" name="name" required
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label for="edit_user_role" class="block text-base font-semibold text-zinc-700">Role</label>
                            <select id="edit_user_role" name="role" required
                                class="w-full h-14 px-3 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                                <option value="admin">Admin</option>
                                <option value="cashier">Cashier</option>
                                <option value="employee">Employee</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label for="edit_user_phone" class="block text-base font-semibold text-zinc-700">No.
                                WA</label>
                            <input id="edit_user_phone" type="tel" inputmode="tel" name="phone"
                                placeholder="No. WA"
                                class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="edit_user_password" class="block text-base font-semibold text-zinc-700">
                            Sandi Baru (Kosongkan jika tetap)
                        </label>
                        <input id="edit_user_password" type="password" name="password" minlength="6"
                            placeholder="Min. 6 karakter jika ingin ganti"
                            class="w-full h-14 px-4 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                    </div>

                    <div id="edit_user_self_notice"
                        class="hidden bg-pink-50 border border-pink-200 rounded-xl px-4 py-3 text-base text-pink-900">
                        Status: <strong>Aktif</strong> (akun yang sedang digunakan)
                    </div>
                    <input id="edit_user_active_hidden" type="hidden" name="is_active" value="1" disabled>

                    <div id="edit_user_active_group" class="space-y-1">
                        <label for="edit_user_active" class="block text-base font-semibold text-zinc-700">Status
                            Akun</label>
                        <select id="edit_user_active" name="is_active"
                            class="w-full h-14 px-3 text-base text-zinc-900 bg-white border-2 border-pink-400 rounded-xl focus:outline-none focus:border-pink-700">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <div class="pt-2 space-y-2">
                        <button type="submit"
                            class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 active:bg-pink-900 text-white text-base font-bold rounded-xl shadow-sm transition cursor-pointer">
                            SIMPAN PERUBAHAN
                        </button>
                        <button type="button" data-close-modal="modal-edit-user"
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
            const page = document.getElementById('users-page');
            const modalTambah = document.getElementById('modal-tambah-user');
            const modalEdit = document.getElementById('modal-edit-user');
            const formTambah = document.getElementById('form-tambah-user');
            const formEdit = document.getElementById('form-edit-user');
            const STORAGE_KEY = 'll_user_modal';
            let activeEditId = null;

            const sembunyikanError = modal => {
                const box = modal?.querySelector('[data-modal-errors]');
                if (box) box.classList.add('hidden');
            };

            const bukaModalEdit = (btn, tampilkanError = false) => {
                activeEditId = btn.dataset.id;
                formEdit.action = btn.dataset.updateUrl;
                document.getElementById('edit_user_email_display').textContent = btn.dataset.email || '';
                document.getElementById('edit_user_name').value = btn.dataset.name || '';
                document.getElementById('edit_user_role').value = btn.dataset.role || 'cashier';
                document.getElementById('edit_user_phone').value = btn.dataset.phone || '';
                document.getElementById('edit_user_password').value = '';

                const isSelf = btn.dataset.self === '1';
                const selfNotice = document.getElementById('edit_user_self_notice');
                const hiddenActive = document.getElementById('edit_user_active_hidden');
                const activeGroup = document.getElementById('edit_user_active_group');
                const selectActive = document.getElementById('edit_user_active');

                if (isSelf) {
                    selfNotice.classList.remove('hidden');
                    hiddenActive.disabled = false;
                    activeGroup.classList.add('hidden');
                    selectActive.disabled = true;
                } else {
                    selfNotice.classList.add('hidden');
                    hiddenActive.disabled = true;
                    activeGroup.classList.remove('hidden');
                    selectActive.disabled = false;
                    selectActive.value = btn.dataset.active || '1';
                }

                if (!tampilkanError) sembunyikanError(modalEdit);
                modalEdit.showModal();
            };

            document.getElementById('btn-open-tambah-user')?.addEventListener('click', () => {
                sembunyikanError(modalTambah);
                modalTambah.showModal();
            });

            document.querySelectorAll('.btn-edit-user').forEach(btn => {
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
                        const targetBtn = Array.from(document.querySelectorAll('.btn-edit-user'))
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
