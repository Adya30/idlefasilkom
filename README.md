<p align="center">
  <img src="public/assets/img/logo_idle.png" alt="IDLe 2026 Logo" height="90">
</p>

<h1 align="center">IDLe 2026 (ILKOM Developer League)</h1>

<p align="center">
  Platform resmi ajang kompetisi teknologi dan festival inovasi digital tahunan<br>
  <strong>Fakultas Ilmu Komputer, Universitas Jember</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Vite-8.x-646CFF?style=flat-square&logo=vite&logoColor=white" alt="Vite 8">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white" alt="Bootstrap 5.3">
  <img src="https://img.shields.io/badge/License-MIT-10B981?style=flat-square" alt="License MIT">
</p>

---

## Tentang Proyek

**IDLe (ILKOM Developer League)** adalah portal kompetisi mahasiswa bidang teknologi informasi yang diselenggarakan oleh organisasi kemahasiswaan di lingkungan Fakultas Ilmu Komputer Universitas Jember. Website ini menangani informasi lomba, berita resmi, FAQ interaktif, pendaftaran tim, pengumpulan karya (*submission*), hingga panel admin manajemen perlombaan.

---

## Penyelenggara & Cabang Lomba

| Penyelenggara | Sub-Event | Cabang Lomba |
| :--- | :--- | :--- |
| **HIMASIF** | **BITS** | Pengembangan Perangkat Lunak (PPL), Bisnis TIK, Smart City |
| **HIMATIF** | **ITeC** | UI/UX Design, Internet of Things (IoT), Game Development, Animasi |
| **HMIF** | **I-COM** | Competitive Programming Contest (CPC), Karya Tulis Ilmiah (KTI) |
| **UKM LAOS** | **LAOS Arena** | Capture The Flag (CTF) |

---

## Fitur Utama

### Halaman Publik
- **Landing Page Bento**: Hero interaktif dengan hitung mundur acara, carousel logo cabang lomba, running text `IDLe 2026`, grid bidang lomba, dan berita terbaru.
- **Navbar dengan Live Search**: Pencarian cepat bidang lomba, berita, dan FAQ langsung dari bar navigasi.
- **Halaman Berita & Detail (`/berita`, `/post/{id}`)**: Daftar berita dengan pencarian (`?q=`), pagination, thumbnail, dan halaman baca artikel.
- **Halaman Cabang Lomba (`/kompetisi/{kategori}`)**: Informasi detail lomba, timeline, panduan teknis, pendaftaran tim, dan daftar peserta.
- **FAQ Interaktif (`/faq`)**: Filter kategori penyelenggara, pencarian pertanyaan, dan formulir tanya panitia via WhatsApp.
- **Pengumpulan Karya (`/submit/{token}`)**: Halaman upload dan pengumpulan berkas peserta berbasis token tim.

### Panel Admin (`/admin`)
- **Autentikasi Split-Screen (`/login`)**: Halaman login panitia dengan toggle visibilitas password, proteksi rate limiting, dan anti-spam submit.
- **Manajemen Babak Perlombaan**: Pengelolaan peserta, tim, dan penilaian untuk babak **Penyisihan 1**, **Penyisihan 2**, dan **Final** per kategori lomba.
- **Manajemen Konten & Komunikasi**: CRUD berita/post, galeri gambar, pengiriman email peserta/tim, serta ekspor data ke Excel (`.xlsx`).

---

## Tech Stack

- **Backend**: PHP `^8.3`, Laravel Framework `^13.0`
- **Frontend & Build**: Vite `^8.4`, Bootstrap `^5.3`, DataTables (`datatables.net-bs5`), Select2, Highcharts, Toastr
- **Paket Pendukung**: `maatwebsite/excel` (ekspor Excel), `yajra/laravel-datatables-oracle`, `phpmailer/phpmailer`, `snowfire/beautymail`, `consoletvs/charts`
- **Database Default**: SQLite (`DB_CONNECTION=sqlite` pada `.env.example`, dapat disesuaikan ke MySQL/PostgreSQL)

---

## Instalasi & Menjalankan Lokal

### 1. Prasyarat
- PHP `>= 8.3` beserta ekstensi standar Laravel (`pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- Node.js & Yarn

### 2. Langkah Setup

```bash
# 1. Clone repository dan masuk ke direktori proyek
cd idlefasilkom

# 2. Install dependensi PHP dan JavaScript
composer install
yarn install

# 3. Salin konfigurasi environment dan generate app key
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi dan seeder database
php artisan migrate --seed
```

### 3. Menjalankan Server Development

Jalankan server Laravel dan Vite secara bersamaan:

```bash
composer run dev
```

Atau build aset produksi:

```bash
yarn build
```

Akses aplikasi di `http://127.0.0.1:8000` (atau sesuai `APP_URL` di `.env`).

---

## Keamanan & Rate Limiting

- **Login Throttling**: `LoginController` membatasi maksimal **5 percobaan gagal per menit** sebelum mengunci sementara.
- **Route Rate Limiting**: Endpoint publik (`POST /kompetisi/{kategori}/store` dibatasi `10` req/menit; `POST /faq/ask` dan `POST /submit/{token}` dibatasi `20` req/menit).
- **Anti-Spam Form**: Tombol submit pada form login dan form publik otomatis dikunci selama proses pengiriman berlangsung untuk mencegah klik berulang.
- **Pendaftaran Admin Tertutup**: `Auth::routes(['register' => false])` menonaktifkan registrasi akun admin publik.

---

## Struktur Direktori Utama

```text
idlefasilkom/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Kontroler panel admin (Peserta, Tim, Nilai, Post, Excel, Mail)
│   │   ├── Auth/           # Autentikasi panitia & rate limiting login
│   │   ├── HomeController.php
│   │   ├── KompetisiController.php
│   │   └── SubmissionController.php
│   └── ...                 # Model (Kategori, Ormawa, Tim, Peserta, Post, Nilai, dll.)
├── resources/
│   ├── css/
│   │   ├── public/         # landing.css, layout.css, pages.css, design-system.css
│   │   └── admin/          # layout.css, auth.css
│   ├── js/                 # public.js, admin.js, vendor.js
│   └── views/
│       ├── pages/          # home, berita, post, faq, submission, kompetisi/*
│       ├── includes/       # navbar, footer
│       ├── auth/           # login
│       └── admin/          # layout & halaman panel admin
├── routes/
│   └── web.php             # Definisi seluruh rute publik & admin
├── composer.json
└── package.json
```

---

## Kontak & Alamat

- **Lokasi**: Fakultas Ilmu Komputer, Universitas Jember, Jl. Kalimantan No.37, Krajan Timur, Sumbersari, Kabupaten Jember, Jawa Timur 68121.
- **Lisensi**: [MIT](https://opensource.org/licenses/MIT)
