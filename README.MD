# Sistem Manajemen Apotek

Aplikasi manajemen apotek yang terdiri dari backend Laravel sebagai API dan aplikasi web Blade, serta frontend terpisah menggunakan Next.js. Sistem ini mendukung pengelolaan inventaris obat, kategori, transaksi kasir, riwayat penjualan, laporan, dan pemisahan data berdasarkan apotek.

> **Catatan:** `apotek-capstone` dan `apotek-frontend` adalah dua aplikasi terpisah. Jalankan backend dan frontend pada terminal masing-masing. Backend juga memiliki antarmuka Blade tersendiri.

## Daftar Isi

- [Gambaran Sistem](#gambaran-sistem)
- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Struktur Repository](#struktur-repository)
- [Persyaratan](#persyaratan)
- [Menjalankan Backend Laravel](#menjalankan-backend-laravel)
- [Menjalankan Frontend Nextjs](#menjalankan-frontend-nextjs)
- [Konfigurasi Integrasi](#konfigurasi-integrasi)
- [Akun Development](#akun-development)
- [API](#api)
- [Testing dan Build](#testing-dan-build)
- [Keamanan dan Data](#keamanan-dan-data)
- [Deployment](#deployment)
- [Dokumentasi Lain](#dokumentasi-lain)
- [Pemecahan Masalah](#pemecahan-masalah)

## Gambaran Sistem

```text
Browser
  ├── Next.js frontend : http://localhost:3000
  │     └── Laravel API : http://localhost:8000/api
  └── Laravel Blade    : http://localhost:8000
        └── MySQL
```

- **Laravel** menangani autentikasi, otorisasi, data, transaksi, stok, laporan PDF, dan halaman Blade.
- **Next.js** menyediakan antarmuka frontend terpisah dan mengakses API Laravel.
- Integrasi menggunakan **Laravel Sanctum SPA session cookies**, termasuk cookie CSRF. API tidak menggunakan bearer token untuk alur frontend ini.
- Data inventaris saat ini menggunakan tabel dan model lama bernama `obat`; istilah tersebut juga digunakan pada beberapa route dan field API.

## Fitur

### Backend Laravel (`apotek-capstone`)

- Login, logout, session, role, dan permission.
- CRUD obat dan kategori.
- Pencarian, filter, sort, dan pagination daftar obat.
- Dashboard admin, dashboard kasir, dan monitoring stok/kedaluwarsa.
- Keranjang dan checkout dengan validasi stok serta transaksi database.
- Riwayat dan detail penjualan.
- Ekspor struk dan laporan penjualan ke PDF.
- User management untuk admin.
- Data dibatasi berdasarkan apotek pada proses dan endpoint yang mendukungnya.
- Halaman web Blade untuk login, inventaris, kategori, kasir, riwayat, dan dashboard.

### Frontend Next.js (`apotek-frontend`)

Halaman aplikasi yang tersedia:

- Login
- Dashboard
- Manajemen obat
- Manajemen kategori
- Transaksi kasir dan riwayat
- Laporan
- User management
- Batch obat

> Halaman batch obat saat ini merupakan UI frontend dan belum terhubung ke API batch persistence. Periksa implementasinya sebelum digunakan sebagai sumber data operasional.

## Teknologi

| Area | Teknologi |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| API auth | Laravel Sanctum |
| Role dan permission | Spatie Laravel Permission |
| Database development | MySQL |
| Test backend | PHPUnit 11, Laravel test runner, SQLite in-memory |
| Backend assets | Vite 7, Tailwind CSS 4 |
| Frontend | Next.js 16, React 19, TypeScript |
| Frontend styling | Tailwind CSS 4 |
| Ekspor laporan | DomPDF |

Versi dependency yang digunakan berada di `apotek-capstone/composer.lock` dan `apotek-frontend/package-lock.json`.

## Struktur Repository

```text
apotek_backend_frontend/
├── apotek-capstone/       # Backend Laravel, API, Blade, migrations, dan tests
├── apotek-frontend/       # Frontend Next.js
├── openapi.yaml           # Spesifikasi API yang tersedia saat ini
├── TASKS_PRODUK.md        # Panduan pengembangan CRUD produk
└── README.MD              # Dokumentasi utama repository ini
```

Direktori utama Laravel:

```text
apotek-capstone/
├── app/                   # Models, controllers, providers
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
├── resources/views/       # Halaman Blade
├── resources/css/         # CSS aplikasi Laravel
├── routes/
│   ├── api.php
│   └── web.php
└── tests/
```

Direktori utama Next.js:

```text
apotek-frontend/
├── app/                   # App Router dan halaman
├── components/            # Komponen UI
├── lib/api.ts             # Client API dan tipe frontend
└── public/
```

## Persyaratan

Pasang tools berikut sebelum menjalankan aplikasi:

- PHP 8.2 atau lebih baru beserta extension yang diperlukan Laravel.
- Composer.
- Node.js dan npm.
- MySQL/MariaDB untuk development backend.
- Git.

Pastikan command `php`, `composer`, `node`, dan `npm` dapat dijalankan dari PowerShell.

## Menjalankan Backend Laravel

### 1. Pasang dependency

```powershell
Set-Location .\apotek-capstone
composer install
```

### 2. Siapkan file environment

```powershell
Copy-Item .env.example .env
```

Edit `.env` sesuai mesin lokal, khususnya:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

FRONTEND_URL=http://localhost:3000
SANCTUM_STATEFUL_DOMAINS=localhost:3000,127.0.0.1:3000,localhost,127.0.0.1

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apotek_capstone
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `apotek_capstone` di MySQL sebelum migration, lalu jalankan:

```powershell
php artisan key:generate
php artisan migrate --seed
```

Seeder membuat role, permission, user development, kategori, obat, dan data contoh transaksi/pembelian.

### 3. Jalankan Laravel

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

- Laravel Blade: `http://127.0.0.1:8000`
- API: `http://127.0.0.1:8000/api`

### 4. Backend asset development

Jika mengubah Blade, CSS, atau JavaScript backend, pasang dependency dan jalankan Vite dari folder Laravel:

```powershell
npm ci
npm run dev
```

Untuk production assets:

```powershell
npm run build
```

## Menjalankan Frontend Next.js

Buka terminal PowerShell kedua:

```powershell
Set-Location .\apotek-frontend
npm ci
```

Buat `.env.local` bila URL Laravel bukan default:

```dotenv
NEXT_PUBLIC_LARAVEL_URL=http://localhost:8000
```

Jalankan development server:

```powershell
npm run dev
```

Buka `http://localhost:3000`.

Perintah production:

```powershell
npm run lint
npm run build
npm run start
```

## Konfigurasi Integrasi

Frontend API client di `apotek-frontend/lib/api.ts` menggunakan `NEXT_PUBLIC_LARAVEL_URL`. Jika nilainya tidak ditentukan, URL default adalah `http://localhost:8000`.

Untuk alur Sanctum SPA:

1. Pastikan frontend dan backend menggunakan host yang konsisten.
2. Pastikan `FRONTEND_URL` di backend mengizinkan origin frontend.
3. Pastikan domain frontend dicantumkan di `SANCTUM_STATEFUL_DOMAINS`.
4. Browser/API client harus mengirim credentials/cookies.
5. Inisialisasi cookie CSRF sebelum request yang mengubah data.

Konfigurasi CORS di backend mendukung credentials dan menggunakan origin dari `FRONTEND_URL` serta origin lokal yang telah ditentukan. Jika port atau host frontend berubah, perbarui CORS dan Sanctum.

## Akun Development

Seeder development membuat akun berikut dengan password awal `password`:

| Peran | Email |
|---|---|
| Admin Apotek A | `admin.a@apotek.test` |
| Kasir Apotek A | `kasir.a@apotek.test` |
| Admin Apotek B | `admin.b@apotek.test` |
| Kasir Apotek B | `kasir.b@apotek.test` |

Password tersebut hanya untuk development/test lokal. Ganti sebelum deployment dan jangan gunakan kredensial seeder di production.

### Role dan permission

Role yang disediakan:

- `admin_apotek_a`
- `kasir_apotek_a`
- `admin_apotek_b`
- `kasir_apotek_b`

Permission mencakup dashboard, user, obat, kategori, supplier, pembelian, dan transaksi. Backend tetap menjadi batas otorisasi utama; menyembunyikan navigasi di frontend bukan pengganti permission backend.

## API

Route API utama berada di `apotek-capstone/routes/api.php`. Endpoint API yang memerlukan login menggunakan middleware `auth:sanctum`.

| Area | Endpoint utama | Akses umum |
|---|---|---|
| Authentication | `POST /api/login`, `GET /api/user`, `POST /api/logout` | Login publik; endpoint user/logout memerlukan session |
| Dashboard | `GET /api/dashboard` | Session dengan permission dashboard |
| Obat | `GET /api/obat`, `GET /api/obat/{id}` | Session dengan permission lihat |
| CRUD obat | `POST /api/obat`, `PUT /api/obat/{id}`, `DELETE /api/obat/{id}` | Session dengan permission kelola |
| Kategori | `GET/POST /api/kategori`, `PUT/DELETE /api/kategori/{id}` | Session dan permission kategori |
| Katalog kasir | `GET /api/transaksi/obat` | Session |
| Keranjang | `/api/transaksi/keranjang` | Session |
| Checkout | `POST /api/transaksi/checkout` | Session |
| Riwayat | `/api/transaksi/riwayat` | Session |
| PDF | `/api/transaksi/riwayat/{id}/pdf`, `/api/transaksi/laporan/pdf` | Session |

Gunakan [openapi.yaml](./openapi.yaml) sebagai spesifikasi awal API. Dokumen OpenAPI saat ini mencakup sebagian autentikasi dan inventaris; validasikan kembali spesifikasi tersebut bila endpoint berubah.

## Testing dan Build

### Backend tests

Jalankan dari `apotek-capstone`:

```powershell
php artisan test
```

Suite memakai SQLite in-memory sesuai konfigurasi `phpunit.xml`, sehingga database development MySQL tidak digunakan oleh test tersebut.

### Frontend lint dan build

Jalankan dari `apotek-frontend`:

```powershell
npm run lint
npm run build
```

### Perubahan database development

Untuk migrasi biasa:

```powershell
php artisan migrate
```

> `php artisan migrate:fresh --seed` menghapus semua tabel dan data pada database yang dipilih. Gunakan hanya pada database lokal/test yang boleh di-reset, bukan database production.

## Keamanan dan Data

- Jangan commit `.env`, `.env.local`, `APP_KEY`, password, token, atau kredensial database.
- Pastikan `APP_DEBUG=false` dan `APP_ENV=production` saat deployment.
- Wajib menggunakan HTTPS di production.
- Gunakan cookie session secure/HTTP-only sesuai konfigurasi deployment.
- Jangan mengandalkan route guard frontend untuk melindungi API.
- Periksa scope apotek di setiap operasi baca/tulis, termasuk pencarian, detail, update, delete, riwayat, dan PDF.
- Gunakan validasi backend untuk input pengguna.
- Jangan mengekspos pesan exception internal ke response publik.
- Batasi akses kredensial dan log production.

## Deployment

Frontend dan backend dapat dideploy terpisah. Sebelum deployment:

1. Siapkan database dan kredensial production.
2. Atur URL frontend/backend, CORS, dan Sanctum stateful domains.
3. Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan `APP_KEY`.
4. Sajikan kedua aplikasi melalui HTTPS.
5. Jalankan migration melalui proses deployment yang disetujui.
6. Jalankan build frontend dan build asset backend jika Blade menggunakannya.
7. Pastikan endpoint API dapat diakses dari origin frontend dan cookie Sanctum berfungsi.
8. Uji login, logout, role, CRUD, checkout, stok, laporan, dan isolasi apotek di staging.
9. Siapkan backup database dan prosedur rollback.
10. Jangan jalankan seeder development pada production kecuali seeder tersebut telah ditinjau dan memang diperlukan.

### Build production

Frontend:

```powershell
Set-Location .\apotek-frontend
npm ci
npm run lint
npm run build
npm run start
```

Backend:

```powershell
Set-Location .\apotek-capstone
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm ci
npm run build
```

Sesuaikan perintah deployment dengan platform hosting dan strategi rilis. Simpan environment production di secret/configuration manager hosting, bukan di repository.

## Dokumentasi Lain

- [Panduan pengguna (PDF)](./USER_GUIDE.pdf)
- [Panduan pengguna (Markdown)](./USER_GUIDE.MD)
- [Panduan pengembangan CRUD Produk](./TASKS_PRODUK.md)
- [Spesifikasi OpenAPI](./openapi.yaml)
- [Dokumentasi backend Laravel](./apotek-capstone/README.md)
- [Implementation Plan](./apotek-capstone/Implementation%20Plan%20Capstone%20Project-Kelompok%201.md)
- [Task Board](./apotek-capstone/TASK-BOARD.md)
- [Security Review](./apotek-capstone/SECURITY-REVIEW.md)

## Pemecahan Masalah

### Frontend tidak dapat login atau memanggil API

- Pastikan Laravel berjalan dan `NEXT_PUBLIC_LARAVEL_URL` mengarah ke host Laravel yang benar.
- Periksa `FRONTEND_URL`, CORS, `SANCTUM_STATEFUL_DOMAINS`, dan credentials cookies.
- Gunakan `localhost` secara konsisten atau `127.0.0.1` secara konsisten di kedua aplikasi.
- Hapus cache browser/cookie jika session atau CSRF token lama masih tersimpan.

### Koneksi database gagal

- Pastikan service MySQL aktif.
- Pastikan database sudah dibuat.
- Periksa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
- Setelah mengubah konfigurasi, jalankan `php artisan config:clear`.

### CSS backend tidak berubah

- Jalankan `npm run dev` saat pengembangan.
- Untuk deploy, jalankan `npm run build` di `apotek-capstone`.
- Pastikan browser tidak menggunakan asset cache lama.
