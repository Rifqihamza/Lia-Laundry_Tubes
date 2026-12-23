{{-- KONTRAK DATA (auth/login)
     JANGAN ubah/hapus: form action="{{ route('login.post') }}", method="POST", @csrf,
     input name="email" & name="password", old('email'), id="btn-submit".
     Error validasi tampil otomatis dari layouts/app. Boleh diubah: class Tailwind saja. --}}
@extends('layouts.app')

@section('title', 'Masuk - Lia Laundry')

@section('content')
    <div class="mt-6 bg-white p-6 rounded-2xl shadow-sm border border-pink-200">
        <div class="text-center mb-6">
            <div class="mx-auto mb-3 w-16 h-16 rounded-full bg-pink-700 text-white flex items-center justify-center text-2xl font-bold">
                L
            </div>
            <h1 class="text-2xl font-bold text-pink-700">LIA LAUNDRY</h1>
            <p class="text-gray-600 mt-1">Silakan masuk menggunakan akun staf atau pemilik</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block font-bold text-gray-800 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    placeholder="cashier@gmail.com"
                    class="w-full h-14 px-4 rounded-xl border-2 border-pink-400 focus:border-pink-700 focus:outline-none text-base">
            </div>

            <div>
                <label for="password" class="block font-bold text-gray-800 mb-2">Kata Sandi</label>
                <input type="password" name="password" id="password" required placeholder="Masukkan kata sandi"
                    class="w-full h-14 px-4 rounded-xl border-2 border-pink-400 focus:border-pink-700 focus:outline-none text-base">
            </div>

            <button type="submit" id="btn-submit"
                class="w-full min-h-[54px] bg-pink-700 hover:bg-pink-800 text-white font-bold text-lg rounded-xl shadow">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-pink-200 text-sm text-gray-600">
            <p class="font-bold text-gray-800 mb-2">Akun Demo:</p>
            <div class="space-y-2 font-mono bg-pink-50 border border-pink-200 rounded-xl p-3">
                <div><span class="font-bold text-pink-700">Admin</span><br>admin@gmail.com<br>adminLaundry5842</div>
                <div><span class="font-bold text-pink-700">Cashier</span><br>cashier@gmail.com<br>sarikasir123</div>
                <div><span class="font-bold text-pink-700">Employee</span><br>employee@gmail.com<br>budikaryawan123</div>
            </div>
        </div>
    </div>
@endsection