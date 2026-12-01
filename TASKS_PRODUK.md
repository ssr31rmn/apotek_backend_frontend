# Panduan Pengembangan CRUD Manajemen Produk

Dokumen ini menjadi acuan selama pengembangan fitur Manajemen Produk pada branch `data-produk`. Fitur ini memperluas entitas inventaris yang saat ini bernama `obat` agar dapat menyimpan obat, makanan, minuman, dan produk non-obat.

## 1. Target Fitur

Penyempurnaan yang harus dicapai:

- Admin dapat menambah, melihat, mengubah, dan menghapus produk.
- Jenis produk yang didukung adalah `obat`, `makanan`, `minuman`, dan `non_obat`.
- Kasir dapat mencari dan memilih produk aktif dari semua jenis tersebut.
- Produk dapat difilter berdasarkan jenis produk, kategori, satuan, status, dan apotek.
- Transaksi kasir dapat menjual obat maupun produk non-obat.
- Stok, stok minimum, harga beli, dan harga jual tetap terjaga.
- Produk yang sudah terkait dengan transaksi atau pembelian tidak boleh dihapus secara fisik.
- Admin dapat mengelola kategori obat dan kategori generik `Non-Obat`.
- Fitur Kategori Obat yang sudah ada tetap tersedia setelah diperluas menjadi Kategori Produk.
- Tampilan dan API tetap konsisten untuk data lama yang hanya berisi informasi obat.

## 2. Keputusan Desain MVP

### Entitas dan kompatibilitas

- Tetap gunakan tabel `obat`; jangan rename tabel, model, route API, atau kolom lama pada MVP.
- Gunakan istilah **Produk** pada UI. API `/api/obat` dan field lama seperti `kode_obat`, `nama_obat`, dan `obat_id` dipertahankan untuk kompatibilitas.
- Tambahkan `jenis_produk` untuk membedakan jenis barang. Simpan sebagai string dengan allowlist validasi aplikasi, bukan enum database yang membatasi perluasan jenis.
- Data obat yang sudah ada tetap bernilai `jenis_produk = obat`.

Jenis produk MVP:

```text
obat
makanan
minuman
non_obat
```

### Field dan aturan data

Tambahkan kolom:

| Kolom | Tipe awal | Keterangan |
|---|---|---|
| `jenis_produk` | string | Salah satu dari empat jenis produk MVP |
| `barcode` | string nullable | Opsional; unik global jika diisi. Penyimpanan/pencarian saja, tanpa integrasi scanner pada MVP |
| `merek` | string nullable | Nama merek atau manufaktur |
| `status_aktif` | boolean | Default `true`; produk nonaktif disembunyikan dari katalog kasir |
| `tanggal_kadaluarsa` | date nullable | Opsional untuk semua jenis; pencatatan stok per batch ditunda |

- Kode produk (`kode_obat`) tetap unik global; jangan mengubah indeks/aturan unik pada MVP.
- Harga dan stok tetap disimpan pada record produk milik apotek terkait.
- Penonaktifan tidak menghapus produk. Soft delete lama tetap dipakai untuk pengarsipan; jangan hard-delete produk yang dirujuk transaksi atau pembelian.
- Detail penjualan menyimpan snapshot `nama_produk`, `kode_produk`, dan `satuan` pada saat checkout. Untuk transaksi lama yang snapshot-nya belum ada, response tetap dapat memakai relasi produk lama sebagai fallback.

### Kategori Produk

- Perluas fitur Kategori Obat yang ada menjadi **Kategori Produk**; jangan menghilangkan kemampuan CRUD dan aturan yang sudah digunakan.
- `jenis_produk` dan kategori adalah konsep terpisah. Setiap produk hanya memiliki satu kategori.
- Produk berjenis `obat` dapat memilih dari beberapa kategori obat, misalnya Obat Bebas, Obat Bebas Terbatas, Obat Keras, Perlu Resep Dokter, Suplemen, dan Vitamin.
- Produk berjenis `makanan`, `minuman`, atau `non_obat` menggunakan satu kategori generik `Non-Obat`. Jenis produknya tetap membedakan makanan, minuman, dan non-obat.
- Tambahkan kelompok kategori `obat`/`non_obat` (atau representasi setara) untuk membatasi pilihan kategori di UI/API. Kategori `Non-Obat` harus dapat dipakai oleh ketiga jenis non-obat tersebut.
- Saat migrasi, semua kategori lama masuk kelompok `obat`; pertahankan nama, ID, serta relasi kategori produk yang ada.
- Pertahankan daftar kategori, validasi nama duplikat, jumlah produk terkait, dan pencegahan penghapusan kategori yang masih dipakai.
- Pengelolaan kategori tetap menggunakan autentikasi dan permission admin yang sesuai; kasir hanya dapat membaca kategori yang diperlukan untuk transaksi.

## 3. Kesepakatan MVP dan Hal yang Ditunda

Keputusan berikut sudah disepakati dan menjadi dasar implementasi MVP:

- Tabel `obat` tetap digunakan; istilah UI menjadi **Produk** dan API/field lama tetap kompatibel.
- Jenis produk: `obat`, `makanan`, `minuman`, `non_obat`.
- Satu kategori per produk. Kategori obat tetap dapat memiliki banyak pilihan; ketiga jenis non-obat memakai kategori generik `Non-Obat`.
- `kode_obat` tetap unik global. Barcode opsional dan unik global jika diisi.
- Tanggal kedaluwarsa opsional untuk semua jenis. Batch dan FEFO ditunda.
- Produk aktif baru dapat dijual. Produk nonaktif disembunyikan dari katalog kasir, tetapi tetap dapat muncul pada histori.
- Detail penjualan mengambil snapshot nama, kode, dan satuan produk saat checkout.
- `status_aktif` default `true`; soft delete tetap didukung dan produk yang memiliki referensi tidak dihapus secara fisik.

Hal berikut tidak menghalangi MVP dan tetap di luar cakupan kecuali disetujui kemudian:

- Konversi satuan/kemasan; satuan tetap berupa teks.
- Harga bertingkat, sinkronisasi harga antar-apotek, dan PPN.
- Master batch, stok per batch, dan FEFO.
- Integrasi perangkat barcode scanner.
- Kategori makanan/minuman yang lebih terperinci; pada MVP ketiganya memakai kategori generik `Non-Obat`.
- Format/prefix kode baru; format kode yang ada tetap berlaku.

## 4. Status Pengerjaan

Penanda status:

| Status | Arti |
|---|---|
| `[ ]` | Belum dikerjakan |
| `[-]` | Sedang dikerjakan |
| `[x]` | Selesai dan teruji |
| `[!]` | Tertunda atau ada risiko blokir |

## 5. Task Breakdown

### Tahap 1 - Baseline dan Persiapan

- [x] Snapshot data `obat`, `kategori`, penjualan, dan pembelian ke folder backup terpisah dari repository.
- [x] Identifikasi dan jalankan test baseline CRUD obat/kategori yang sudah ada sebelum refactor.
- [x] Catat API, field, relasi, permission, dan route lama yang harus tetap kompatibel.
- [x] Perbarui task board dan catatan baseline; tidak ditemukan file changelog sprint terpisah.

**Hasil baseline (sebelum migration/fitur baru):**

- `php artisan test --filter='(ObatTest|ApiObatTest|KategoriTest|ApiKategoriTest)'`: **23 tests passed, 181 assertions**.
- Test menggunakan SQLite `:memory:` dari `phpunit.xml`; hasil ini tidak memverifikasi atau membuat backup database operasional.
- Kontrak utama yang dipertahankan: tabel/model `obat`/`Obat`, API `/api/obat` dan `/api/kategori`, field `kode_obat`, `nama_obat`, `kategori_id`, `obat_id`, relasi kategori serta detail transaksi, permission lama, dan scoping apotek.
- Migration dan seeder yang ada telah diperiksa. Snapshot JSON `apotek-baseline-20261130-120632.json` dibuat di luar repository berdasarkan satu consistent read dari koneksi MySQL lokal; berisi 19 baris `obat`, 10 `kategori`, 12 `penjualan`, dan 2 `pembelian`.
- Snapshot JSON telah divalidasi dan file sementara dibersihkan. Isinya adalah snapshot data empat tabel tersebut, bukan dump skema atau backup penuh database.

**Acceptance criteria**

- Kesepakatan MVP pada bagian 3 menjadi acuan migrasi dan implementasi.
- Struktur existing migration dan seeder dipahami.
- Semua CRUD obat/kategori lama lulus test baseline: 23 tests, 181 assertions.
- Snapshot data baseline tersedia di folder backup lokal di luar repository.

### Tahap 2 - Migrasi Database

- [x] Buat migration penambahan `jenis_produk`.
- [x] Buat migration penambahan `barcode`.
- [x] Buat migration penambahan `merek`.
- [x] Buat migration penambahan `status_aktif`.
- [x] Tambahkan kelompok kategori `obat`/`non_obat` dan kategori generik `Non-Obat`.
- [x] Tambahkan field snapshot `nama_produk`, `kode_produk`, dan `satuan` pada detail penjualan.
- [x] Isi nilai default `jenis_produk = obat` untuk data lama.
- [x] Isi `status_aktif = true` untuk data lama.
- [x] Pindahkan kategori yang sudah ada ke kelompok `obat` tanpa mengubah ID dan relasi.
- [x] Tambahkan indeks pencarian/filter yang sesuai dan unique global nullable untuk barcode.
- [x] Pertahankan unique global pada `kode_obat`.
- [x] Sediakan rollback migration yang aman; rollback mempertahankan kategori `Non-Obat` agar data yang mungkin sudah merujuk tidak terhapus.
- [x] Jalankan migration pada database MySQL lokal dan database test SQLite.

**Hasil migration dan verifikasi:**

- Tiga migration tambahan berhasil diterapkan pada MySQL lokal; snapshot baseline membuktikan seluruh baris lama di `obat` (19), `kategori` (10), `penjualan` (12), dan `pembelian` (2) tetap utuh. Satu kategori `Non-Obat` baru ditambahkan.
- Produk lama mendapat default `jenis_produk = obat` dan `status_aktif = true`; kategori lama tetap memakai ID/nama dan relasi semula.
- `ProductSchemaMigrationTest`: **3 tests passed, 20 assertions**, termasuk default, barcode nullable/unik, rollback, dan pemasangan ulang.
- Regression terkait obat/kategori: **26 tests passed, 201 assertions**. Seluruh backend: **80 tests passed, 497 assertions**.
- Migration data-only untuk kategori memiliki preflight: jika nama `Non-Obat` sudah dipakai produk lama, migration berhenti sebelum mengubah skema agar kategori obat tidak salah dikelompokkan.

**Acceptance criteria**

- Data lama tidak kehilangan nilai.
- Data lama otomatis menjadi jenis `obat`.
- Migration dapat dijalankan dan dirollback.
- Tidak ada produk lama yang hilang atau berubah apotek.

### Tahap 3 - Model dan Backend

- [x] Tambahkan casting dan accessor yang diperlukan pada `Obat`.
- [x] Tambahkan scope filter jenis produk.
- [x] Tambahkan scope pencarian produk berdasarkan nama, kode, barcode, dan merek.
- [x] Validasi `jenis_produk` terhadap empat nilai MVP.
- [x] Validasi barcode opsional dan keunikan global saat diisi.
- [x] Tambahkan validasi merek dan status aktif.
- [x] Tetapkan nilai `apotek` dari user yang login, bukan dari request.
- [x] Pastikan edit/detail/delete hanya menyentuh produk milik apotek user.
- [x] Pastikan kategori produk obat berasal dari kelompok `obat`, sedangkan kategori `Non-Obat` dapat dipakai jenis makanan, minuman, dan non-obat.
- [x] Pertahankan kode produk unik global dan perilaku soft delete.
- [x] Pastikan soft delete tidak merusak penjualan lama.
- [x] Saat checkout, simpan snapshot nama, kode, dan satuan ke detail penjualan pada jalur API dan web.
- [x] Untuk histori lama, gunakan data snapshot bila ada dan fallback ke relasi produk bila belum ada.
- [x] Tambahkan mapping response API untuk field produk baru.
- [x] Pertahankan key lama pada response API untuk kompatibilitas awal.

**Hasil model dan backend:**

- CRUD web/API menerima empat jenis produk; request lama tanpa field jenis tetap membuat produk `obat` aktif.
- Kode dan barcode tetap unik global; barcode opsional. Produk non-obat dan request baru yang menyertakan `jenis_produk` wajib memilih kategori sesuai kelompoknya; request lama tanpa field jenis tetap kompatibel.
- Pencarian bersama mencakup kode, nama, barcode, merek, dan kategori; API menyediakan filter jenis/status.
- Checkout API dan web menyimpan snapshot. Riwayat dan PDF memakai snapshot, dengan fallback ke relasi produk lama (termasuk produk soft-deleted).
- Key API lama seperti `kode_obat`, `nama_obat`, dan `obat_id` dipertahankan; field produk baru ditambahkan sebagai key kompatibel.
- Seluruh backend: **86 tests passed, 552 assertions**.

> Penyaringan produk nonaktif pada katalog dan penolakan checkout produk nonaktif dikerjakan pada Tahap 6; tampilan input/filter produk dikerjakan pada Tahap 5.

**Acceptance criteria**

- CRUD web dan API menerima jenis produk baru.
- API lama tetap dapat membaca dan menyimpan produk obat.
- Produk lintas apotek tidak dapat diakses atau diubah.
- Response API menyertakan field baru tanpa menghapus field lama.

### Tahap 4 - Kategori dan Data Master

- [x] Perluas fitur CRUD Kategori Obat yang ada menjadi CRUD Kategori Produk untuk admin.
- [x] Sediakan daftar kategori dengan jumlah produk terkait dan pertahankan urutan/fitur daftar yang sudah ada.
- [x] Sediakan tambah dan ubah kategori dengan validasi nama wajib dan unik global.
- [x] Cegah penghapusan kategori yang masih dipakai produk; tampilkan pesan yang jelas.
- [x] Tambahkan kelompok kategori `obat`/`non_obat` dan batasi pilihan kategori menurut kelompok tersebut.
- [x] Buat satu kategori generik `Non-Obat` yang dapat digunakan produk jenis makanan, minuman, maupun non-obat.
- [x] Tetapkan semua kategori lama ke kelompok `obat` tanpa mengubah relasi produk yang sudah ada.
- [x] Pastikan kategori obat lama tetap dapat dilihat, diubah, dan digunakan seperti sebelumnya.
- [x] Terapkan permission: admin dapat mengelola kategori, sedangkan kasir hanya dapat membaca kategori yang diperlukan.
- [x] Perbarui seeder kategori dengan `Non-Obat` dan seeder produk dengan contoh semua jenis lintas apotek.
- [x] Pastikan seeder kategori aman dijalankan berulang dan tidak membuat duplikasi.

**Contoh kategori awal**

```text
Obat Bebas
Obat Bebas Terbatas
Obat Keras
Perlu Resep Dokter
Suplemen
Vitamin
Non-Obat
```

**Acceptance criteria**

- Admin dapat melihat, menambah, mengubah, dan menghapus kategori yang tidak sedang digunakan.
- Kategori obat lama beserta relasinya tetap utuh dan seluruh operasi kategori yang sudah ada tetap berfungsi.
- Produk memiliki satu kategori.
- Kategori kelompok `obat` hanya dapat dipilih untuk jenis `obat`; kategori `Non-Obat` dapat dipakai oleh jenis `makanan`, `minuman`, dan `non_obat`.
- Nama kategori duplikat global ditolak.
- Penghapusan kategori yang masih digunakan ditolak dengan pesan yang jelas.
- Kasir tidak dapat membuat, mengubah, atau menghapus kategori.
- Data seeder dapat dijalankan berulang dengan aman.

**Hasil Tahap 4**

- CRUD kategori web dan API menerima kelompok kategori; perubahan kelompok yang tidak kompatibel dengan produk terkait ditolak.
- Response API menyediakan `jenis_kategori` dan `produk_count`, serta mempertahankan `obat_count` untuk klien lama.
- Antarmuka kategori menampilkan kelompok dan jumlah produk; kategori generik hanya dapat dikelola sebagai `Non-Obat`.
- Seeder kategori dan contoh semua jenis produk aman dijalankan berulang.
- Suite backend: **95 passed, 590 assertions**; frontend lint, pemeriksaan TypeScript, dan production build lulus.

### Tahap 5 - UI Manajemen Produk

- [x] Ganti label Manajemen Obat menjadi Manajemen Produk.
- [x] Ganti label/menu dan judul Kategori Obat menjadi Kategori Produk tanpa mengubah akses yang sudah benar.
- [x] Pertahankan kemampuan daftar, tambah, edit, dan hapus kategori pada UI admin.
- [x] Tampilkan jenis produk dan jumlah produk terkait pada daftar kategori.
- [x] Tampilkan validasi dan pesan saat kategori duplikat atau kategori yang masih digunakan akan dihapus.
- [x] Perbarui judul, deskripsi, empty state, dan pesan toast.
- [x] Tambahkan dropdown jenis produk pada form.
- [x] Tambahkan input barcode dan merek.
- [x] Tambahkan toggle status aktif.
- [x] Tambahkan placeholder pencarian nama, kode, barcode, dan merek.
- [x] Tambahkan filter jenis produk.
- [x] Tambahkan filter status aktif/nonaktif.
- [x] Pertahankan filter kategori dan satuan.
- [x] Tampilkan badge jenis produk pada tabel/detail.
- [x] Tampilkan tanggal kedaluwarsa opsional tanpa mewajibkannya pada jenis produk tertentu.
- [x] Tampilkan kategori obat untuk jenis `obat` dan kategori generik `Non-Obat` untuk jenis lainnya.
- [x] Pastikan form tetap dapat mengubah data obat lama.
- [x] Perbarui kolom dan modal detail.

**Acceptance criteria**

- Admin kasir dapat membedakan jenis produk secara visual.
- Produk lama dapat diedit tanpa kehilangan data.
- Semua state loading, error, kosong, dan sukses ditangani.
- Lint, TypeScript, dan production build lulus.

**Hasil Tahap 5**

- Navigasi, judul halaman, form, daftar, pesan sukses, dan modal detail menggunakan istilah produk; endpoint serta nama field lama tetap dipertahankan.
- Form mendukung empat jenis produk, barcode, merek, status aktif, tanggal kedaluwarsa opsional, serta kategori yang sesuai kelompoknya.
- Pencarian mendukung nama, kode, barcode, dan merek; filter jenis produk ditambahkan tanpa menghapus filter kategori/satuan.
- Filter status aktif/nonaktif tersedia di halaman Manajemen Produk dan API; data tetap dibatasi ke apotek user yang login.
- Lint, pemeriksaan TypeScript, dan production build frontend lulus.

### Tahap 6 - Transaksi dan Kasir

- [x] Pastikan katalog kasir hanya memasukkan produk aktif lintas jenis.
- [x] Tambahkan pencarian kode, nama, barcode, dan merek.
- [x] Tambahkan filter jenis produk pada katalog tanpa menghapus filter kategori.
- [x] Pastikan produk non-obat dapat ditambahkan ke keranjang.
- [x] Tolak checkout produk nonaktif atau lintas apotek di backend, termasuk bila status berubah setelah item masuk keranjang.
- [x] Pastikan stok berkurang untuk semua jenis produk.
- [x] Jaga aturan pengecekan stok sebelum dan saat checkout.
- [x] Pastikan lock database tetap digunakan saat checkout.
- [x] Gunakan nama field backend yang kompatibel dengan frontend (`obat_id`).
- [x] Simpan snapshot nama, kode, dan satuan produk di detail penjualan.
- [x] Aturan khusus obat keras atau resep tetap di luar scope tahap ini.

**Acceptance criteria**

- Checkout dapat memproses campuran obat dan produk non-obat.
- Produk nonaktif tidak dapat dijual melalui API/checkout.
- Stok semua jenis produk berkurang atomik.
- Checkout tidak mengizinkan stok negatif.
- Produk lintas apotek ditolak.
- Perubahan nama/kode/satuan produk tidak mengubah tampilan histori transaksi yang sudah memiliki snapshot.

**Hasil Tahap 6**

- Katalog kasir web dan API hanya menampilkan produk aktif; pencarian mencakup kode, nama, barcode, dan merek, serta filter jenis produk tersedia.
- Backend menolak produk nonaktif ketika ditambahkan/diperbarui dan memeriksa ulang status, apotek, serta stok dalam transaksi checkout terkunci.
- Checkout campuran obat, makanan, minuman, dan non-obat mengurangi stok dan menyimpan snapshot nama, kode, dan satuan; field kompatibilitas `obat_id` tetap digunakan.
- Tes API dan web memverifikasi katalog aktif, produk yang dinonaktifkan setelah ditambahkan, checkout lintas jenis, pembatasan apotek, dan stok tidak berkurang saat checkout gagal.
- Seluruh backend: **101 tests passed, 638 assertions**. Frontend lint, TypeScript, dan production build lulus.

### Tahap 7 - Dashboard dan Pelaporan

- [x] Ubah label dashboard dari jenis obat menjadi jenis produk.
- [x] Tambahkan ringkasan stok minimum berdasarkan jenis produk.
- [x] Tambahkan ringkasan kedaluwarsa produk.
- [x] Evaluasi filter jenis produk pada laporan; filter transaksi tidak ditambahkan karena nilai laporan mencakup seluruh keranjang campuran, sehingga filter header dapat menyesatkan nilai penjualan per jenis.
- [x] Pastikan laporan transaksi menggunakan nama umum produk.
- [x] Pastikan PDF tidak menampilkan label obat untuk makanan atau produk non-obat.
- [x] Pertahankan pemisahan data berdasarkan apotek.

**Acceptance criteria**

- Dashboard menghitung produk lintas jenis secara benar.
- Riwayat dan PDF menggunakan istilah yang konsisten.
- Tidak ada kebocoran data antar-apotek.

**Hasil Tahap 7**

- Dashboard API, Laravel, dan Next.js menampilkan total produk serta jumlah per jenis; ringkasan stok minimum dihitung per jenis dan data kedaluwarsa ditampilkan sampai tiga bulan ke depan.
- Produk pada daftar stok/kedaluwarsa memakai nama dan jenis produk umum; alias API lama `total_obat`, `obat_menipis`, dan `obat_kedaluwarsa` tetap tersedia.
- Riwayat laporan menampilkan nama produk dari snapshot. PDF struk dan PDF rentang menggunakan judul kolom generik dan diuji dengan produk makanan.
- Filter jenis tidak diterapkan ke rekap transaksi saat ini: keranjang dapat berisi beberapa jenis, sementara total laporan adalah total seluruh transaksi. Filter pada level transaksi berisiko memberi kesan nilai itu khusus untuk satu jenis; laporan item-level terpisah dapat direncanakan bila dibutuhkan.
- Query dashboard produk dan tes web/API memastikan ringkasan mengikuti apotek user yang masuk.
- Seluruh backend: **104 tests passed, 663 assertions**. Frontend lint, TypeScript, dan production build lulus.

### Tahap 8 - Testing

Tambahkan atau perbarui test berikut:

- [x] CRUD obat lama tetap berjalan.
- [x] CRUD makanan berhasil.
- [x] CRUD minuman berhasil.
- [x] CRUD produk non-obat berhasil.
- [x] Admin dapat menjalankan CRUD kategori obat dan kategori generik `Non-Obat`.
- [x] Operasi daftar, tambah, edit, hitung produk terkait, dan penghapusan kategori yang belum digunakan tetap berjalan.
- [x] Kategori lama tetap berada di kelompok obat dan relasi obat lama tidak berubah setelah migration.
- [x] Produk obat hanya dapat memakai kategori kelompok obat.
- [x] Produk makanan, minuman, dan non-obat dapat memakai kategori generik `Non-Obat`.
- [x] Nama kategori duplikat global ditolak.
- [x] Kategori yang sedang dipakai produk tidak dapat dihapus.
- [x] Kasir hanya dapat membaca kategori dan tidak dapat mengelolanya.
- [x] Barcode opsional; barcode duplikat global ditolak saat diisi.
- [x] Kode produk tetap unik global.
- [x] Nama dan kode invalid ditolak.
- [x] Produk lintas apotek ditolak.
- [x] Admin hanya mengelola produk apoteknya.
- [x] Kasir dapat melihat tetapi tidak mengelola produk.
- [x] Produk aktif muncul di katalog kasir.
- [x] Produk nonaktif tidak muncul di katalog kasir.
- [x] Checkout menolak produk yang dinonaktifkan setelah masuk keranjang.
- [x] Soft delete produk tidak merusak riwayat transaksi.
- [x] Snapshot nama/kode/satuan tetap dipakai pada histori setelah data produk berubah.
- [x] Histori transaksi lama tanpa snapshot tetap dapat ditampilkan melalui fallback.
- [x] Checkout campuran multi-jenis berhasil.
- [x] Stok setiap jenis berkurang dengan benar.
- [x] Stok gagal tidak berubah ketika checkout ditolak.
- [x] PDF dan riwayat menampilkan produk lintas jenis.
- [x] Migration berhasil pada data lama.

**Perintah verifikasi**

```powershell
Set-Location apotek-capstone
php artisan test
Set-Location ..\apotek-frontend
npm run lint
npx tsc --noEmit
npm run build
```

Tes migrasi mencakup rollback dan penerapan ulang pada database pengujian. Jangan menjalankan `migrate:fresh` pada database lokal yang berisi data yang ingin dipertahankan.

**Hasil Tahap 8**

- Menambahkan regresi CRUD makanan, minuman, dan produk non-obat, validasi nama/kode serta keunikan global, dan isolasi edit/hapus antar-apotek.
- Menguji transaksi campuran dan riwayat/PDF lintas jenis, termasuk snapshot, soft delete, serta fallback data lama.
- Backend: **107 tests passed, 704 assertions**. Frontend lint, TypeScript, dan production build lulus.

## 6. Daftar File yang Diperkirakan Berubah

Backend:

- `database/migrations/*`
- `database/seeders/ObatSeeder.php`
- `database/seeders/KategoriSeeder.php`
- `app/Http/Controllers/KategoriController.php`
- `app/Http/Controllers/Api/KategoriController.php`
- `tests/Feature/KategoriTest.php`
- `tests/Feature/ApiKategoriTest.php`
- `app/Models/Obat.php`
- `app/Models/Kategori.php`
- `app/Models/DetailPenjualan.php`
- `app/Http/Controllers/ObatController.php`
- `app/Http/Controllers/Api/ObatController.php`
- `app/Http/Controllers/Api/TransaksiController.php`
- `app/Http/Controllers/DashboardController.php`
- `routes/web.php`
- `routes/api.php`
- `tests/Feature/*`

Frontend:

- `components/obat-table.tsx`
- `components/transaksi-view.tsx`
- `components/dashboard-view.tsx`
- `components/kategori-manager.tsx`
- `lib/api.ts`
- `lib/navigation.ts`
- `app/(app)/obat/page.tsx`
- `app/(app)/kategori/page.tsx`
- `app/(app)/transaksi/page.tsx`

Pada MVP, jangan rename tabel, model, kolom, atau route internal. Perkenalkan istilah **Produk** pada UI dan pertahankan API/field lama sebagai backward compatibility. Perubahan nama internal hanya dapat dibahas sebagai migrasi terpisah setelah seluruh klien dan relasi siap.

## 7. Fitur yang Ditunda

Jangan masuk pada fase CRUD awal tanpa approval:

- Konversi satuan dan kemasan.
- Master batch dan stok per batch.
- Sistem harga bertingkat.
- PPN dan pajak otomatis.
- Integrasi barcode scanner fisik.
- Resep dokter dan aturan obat keras.
- Supplier/pembelian lintas produk.
- Sinkronisasi harga antar-apotek.
- Import/export massal.

## 8. Definition of Done

Sebuah task dapat ditandai `[x]` bila:

- Implementasi selesai di backend dan frontend yang relevan.
- Tidak ada regression pada fitur obat lama.
- Validasi dan permission sesuai role.
- Isolasi apotek tetap benar.
- Tes tertulis ditambahkan dan lulus.
- ESLint dan production build lulus.
- Migration aman dan dapat dirollback.
- TASKS_PRODUK.md diperbarui.
- Reviewer lain memberikan persetujuan.

## 9. Urutan Implementasi Disarankan

1. Persiapkan keputusan dan baseline.
2. Tambahkan field database minimal.
3. Tambahkan validasi dan response API.
4. Tambahkan UI CRUD dan filter jenis produk.
5. Integrasikan katalog dan checkout.
6. Perbarui dashboard dan laporan.
7. Jalankan regression dan isolated pharmacy tests.
8. Baru tambahkan batch, satuan konversi, PPN, atau import massal.
