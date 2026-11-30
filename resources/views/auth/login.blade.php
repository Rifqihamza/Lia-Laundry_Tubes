@extends('layouts.app')

@section('title', 'Masuk — Lia Laundry')

@section('content')
    <div class=" mt-6 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">LIA LAUNDRY</h1>
            <p class="text-slate-600 mt-1">Silakan masuk menggunakan akun staf atau pemilik</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block font-bold text-slate-800 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    placeholder="contoh: kasir@lialaundry.test"
                    class="w-full h-14 px-4 rounded-xl border-2 border-slate-300 focus:border-blue-600 focus:outline-none text-base">
            </div>

            <div>
                <label for="password" class="block font-bold text-slate-800 mb-2">Kata Sandi</label>
                <input type="password" name="password" id="password" required placeholder="Masukkan kata sandi"
                    class="w-full h-14 px-4 rounded-xl border-2 border-slate-300 focus:border-blue-600 focus:outline-none text-base">
            </div>

            <button type="submit"
                class="w-full min-h-[54px] bg-blue-700 hover:bg-blue-800 text-white font-bold text-lg rounded-xl shadow">
                MASUK KE APLIKASI
            </button>
        </form>

        <!-- Info Akun Demo untuk Mempermudah Testing & Presentasi -->
        <div class="mt-6 pt-4 border-t border-slate-200 text-sm text-slate-600 space-y-1">
            <p class="font-bold text-slate-800">Akun Demo:</p>
            <div class="px-4 py-2">
                <div class="font-mono space-y-2">
                    <span class="flex flex-row items-start justify-start gap-4">
                        Admin ->
                        <ul>
                            <li>Email : admin@gmail.com</li>
                            <li>Password : adminLaundry5842</li>
                        </ul>
                    </span>
                    <span class="flex flex-row items-start justify-start gap-4">
                        Cashier ->
                        <ul>
                            <li>Email : cashier@gmail.com</li>
                            <li>Password : sarikasir123</li>
                        </ul>
                    </span>
                    <span class="flex flex-row items-start justify-start gap-4">
                        Employee ->
                        <ul>
                            <li>Email : employee@gmail.com</li>
                            <li>Password : budikaryawan123</li>
                        </ul>
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection
