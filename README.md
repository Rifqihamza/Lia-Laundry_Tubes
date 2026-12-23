<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Sistem Informasi Operasional & Kasir — Lia Laundry

Aplikasi manajemen operasional binatu berbasis web (_mobile-first_) untuk mendigitalkan pencatatan nota rangkap dua, pelacakan status cucian _real-time_ via WhatsApp, serta rekapitulasi omzet harian dan bulanan.

## Stack Teknologi & Arsitektur

- **Backend:** Laravel 11+ (Web Session Auth + RESTful API `/api/v1` Sanctum)
- **Database:** MySQL (100% String UUIDv4 — Non-Integer Primary & Foreign Keys)
- **Frontend:** Laravel Blade + Tailwind CSS CDN (_Mobile-First_, tema Pink & Putih)
- **Integrasi:** `barryvdh/laravel-dompdf` (Struk PDF A6) & WhatsApp Gateway API (`WaService`)

---

## 1. Instalasi & Menjalankan Proyek di Lokal

### Prasyarat

- PHP >= 8.2 (ekstensi `gd`, `mbstring`, `pdo_mysql` aktif)
- Composer & MySQL (Laragon / XAMPP)

### Langkah Setup

1. **Clone repository & masuk ke folder proyek:**
    ```bash
    git clone <URL_REPOSITORY_GITHUB>
    cd lia-laundry
    ```
2. **Install dependensi & buat konfigurasi `.env`:**
    ```bash
    composer install
    cp .env.example .env
    php artisan key:generate
    ```
3. **Konfigurasi Database:**
   Buka file `.env`, sesuaikan `DB_DATABASE=lia_laundry` (pastikan database sudah dibuat di MySQL), lalu jalankan migrasi & seeder:
    ```bash
    php artisan migrate:fresh --seed
    ```
4. **Jalankan server lokal:**
    ```bash
    php artisan serve
    ```
    Akses aplikasi di `http://127.0.0.1:8000`.

### Akun Demo Login (`/login`)

| Role                | Email                | Kata Sandi         |
| :------------------ | :------------------- | :----------------- |
| **Admin (Pemilik)** | `admin@gmail.com`    | `adminLaundry5842` |
| **Cashier (Kasir)** | `cashier@gmail.com`  | `sarikasir123`     |
| **Employee (Cuci)** | `employee@gmail.com` | `budikaryawan123`  |

---

## 2. Pembagian Branch & Tugas Tim

> **Aturan Git:** Dilarang melakukan _commit_ langsung ke branch `main` atau `deployment`. Seluruh pengerjaan wajib dilakukan di _feature branch_ masing-masing.

| Anggota          | Peran                         | Branch GitHub                                            | Target File Halaman (`.blade.php`)                                                                                     |
| :--------------- | :---------------------------- | :------------------------------------------------------- | :--------------------------------------------------------------------------------------------------------------------- |
| **Roki (Ketua)** | DevOps & Frontend             | `rokiFeatures/backend-core-with-middleware`              | `admin/dashboard.blade.php` (kartu omzet & filter/search)                                                              |
| **Zufar**        | PM & QA                       | `zufarFeatures/backend-master-with-crud-laundry-service` | `admin/services/index.blade.php`, `admin/users/index.blade.php`, `admin/reports.blade.php`                             |
| **Wahyu**        | Database & Security           | `wahyuFeatures/auth-and-transaction`                     | `welcome.blade.php`, `auth/login.blade.php`, `layouts/app.blade.php` (alert)                                           |
| **Zharfan**      | FE, API Integrator & Designer | `zharfanFeatures/fe-customer-with-receipt`               | `nota/show.blade.php`, `admin/customers/index.blade.php`                                                               |
| **Fandy**        | FE, API Integrator & Designer | `fandyFeatures/fe-cashier-with-employee`                 | `cashier/dashboard.blade.php`, `cashier/pickup.blade.php`, `cashier/history.blade.php`, `employee/dashboard.blade.php` |
| **Hamza**        | Tech Lead & Architecture      | `hamzaFeatures/backend-core-rest-api`                    | Backend Core, REST API `/api/v1`, Services, PDF, & Review PR                                                           |

---

## 3. Panduan Pengerjaan UI/UX (Working Unstyled Blade Skeleton)

Seluruh file `.blade.php` sudah terhubung ke database dan berjalan tanpa _error_ dalam bentuk HTML polos (_unstyled_). Tim Frontend bertugas memoles tampilannya sesuai desain Figma:

1. **Palet Warna Brand (Pink & Putih):**
    - Tombol Utama & Header: `bg-pink-700 hover:bg-pink-800 text-white` (`#BE185D`)
    - Latar Halaman (`<body>`): `bg-pink-50` (`#FDF2F8`)
    - Kartu Konten & Form: `bg-white border border-pink-200` (`#FFFFFF`)
    - Garis Tepi Input: `border-2 border-pink-400 focus:border-pink-700`
2. **Standar Aksesibilitas Pengguna Usia > 40 Tahun:**
    - Ukuran font isi & input minimal `16px` (`text-base`), angka harga/omzet `24px–28px` (`text-2xl font-bold`).
    - Tinggi tombol aksi minimal `54px` (`min-h-[54px]`) dan tinggi input `56px` (`h-14`).
    - Navigasi bawah (`bottom_nav`) maksimal 3 menu per _role_.
    - Pasang konfirmasi sebelum tombol aksi kritis (**Cucian Selesai / Kirim WA** dan **Lunasi & Serahkan Baju**).
3. **Larangan Keras Saat Styling:**
    - Baca blok komentar `{{-- KONTRAK DATA --}}` di baris paling atas setiap file Blade.
    - **Jangan menghapus atau mengubah** atribut `action`, `method`, `@csrf`, `@method(...)`, `name="..."`, maupun variabel data (`$order->...`, `$service->...`, dll.).

---

## 4. Alur Kerja Git Anggota (Mulai Ngoding hingga Pull Request)

### A. Mengambil Branch Tugas Pertama Kali

```bash
git fetch --all
git checkout <nama-branch-masing-masing>
```

### B. Menyimpan & Mengirim Perubahan (`Commit` & `Push`)

```bash
git status
git add .
git commit -m "style(fe): terapkan desain pink-putih pada halaman <nama-halaman>"
git push origin <nama-branch-masing-masing>
```

### C. Membuat Pull Request ke `deployment`

1. Buka repository di GitHub $\rightarrow$ tab **Pull requests** $\rightarrow$ klik **New pull request**.
2. Pastikan arah branch benar:
    - **base:** `deployment`
    - **compare:** `<nama-branch-masing-masing>`
3. Klik **Create pull request** dan beri tahu Tech Lead untuk dilakukan _review_ & _merge_.

### D. Mengambil Update Terbaru dari `deployment`

Setiap kali ada rekan tim yang selesai _merge_ ke `deployment`, sinkronkan branch kamu dengan perintah:

```bash
git fetch origin
git merge origin/deployment
```
