{{-- Judul halaman bergaya Figma (dipakai halaman Kasir & Karyawan) --}}
<div
    class="-mx-4 {{ session('success') || $errors->any() ? '' : '-mt-5' }} mb-4 px-5 pt-5 pb-4 bg-linear-to-b from-pink-50 to-pink-200">
    <p class="text-sm font-semibold text-pink-700">{{ $area }}</p>
    <h1 class="text-[28px] leading-tight font-bold">{{ $judul }}</h1>
</div>
