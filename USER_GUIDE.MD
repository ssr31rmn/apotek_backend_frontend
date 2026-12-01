# Panduan Pengguna Sistem Manajemen Apotek

Panduan ini ditujukan untuk pengguna yang baru pertama kali memakai sistem. Isinya menjelaskan cara masuk, memahami menu, mengelola data, memproses transaksi, dan menangani kendala umum dengan bahasa sederhana.

> **Penting:** Sistem masih dalam pengembangan. Beberapa menu frontend, khususnya **Manajemen User** dan **Batch Obat**, masih berupa tampilan pratinjau dan belum menyimpan data operasional. Baca catatan tiap menu sebelum menggunakannya.

## Daftar Isi

- [1. Mengenal Sistem](#1-mengenal-sistem)
- [2. Sebelum Mulai](#2-sebelum-mulai)
- [3. Masuk dan Keluar](#3-masuk-dan-keluar)
- [4. Mengenal Menu](#4-mengenal-menu)
- [5. Dashboard](#5-dashboard)
- [6. Mengelola Obat](#6-mengelola-obat)
- [7. Mengelola Kategori](#7-mengelola-kategori)
- [8. Memproses Transaksi Kasir](#8-memproses-transaksi-kasir)
- [9. Melihat Riwayat dan Laporan](#9-melihat-riwayat-dan-laporan)
- [10. Menu yang Masih Pratinjau](#10-menu-yang-masih-pratinjau)
- [11. Arti Pesan dan Status](#11-arti-pesan-dan-status)
- [12. Kebiasaan Penggunaan yang Aman](#12-kebiasaan-penggunaan-yang-aman)
- [13. Bantuan dan Kendala Umum](#13-bantuan-dan-kendala-umum)

## 1. Mengenal Sistem

Sistem ini membantu apotek mengelola:

- Data obat, kategori, harga, dan stok.
- Penjualan melalui halaman kasir.
- Riwayat transaksi dan laporan PDF.
- Ringkasan kondisi stok dan kedaluwarsa.

Setiap pengguna masuk dengan akun masing-masing. Akses dan data yang terlihat mengikuti peran serta apotek yang diberikan kepada akun tersebut. Jangan memakai akun bersama jika setiap transaksi perlu diketahui siapa operatornya.

### Istilah sederhana

| Istilah | Arti |
|---|---|
| Produk/obat | Barang yang dicatat dan dijual melalui sistem. Form saat ini masih memakai label “Obat”. |
| Kategori | Kelompok untuk membantu menemukan obat, misalnya Obat Bebas atau Vitamin. |
| Satuan | Cara stok dihitung, misalnya Tablet, Strip, Botol, atau Box. |
| Stok | Jumlah barang yang tersedia menurut catatan sistem. |
| Stok minimum | Batas pengingat untuk membantu mengenali stok yang perlu diperiksa atau ditambah. |
| Keranjang | Daftar barang yang sedang disiapkan untuk satu transaksi. |
| No. faktur | Nomor identitas transaksi yang dibuat sistem. |

## 2. Sebelum Mulai

Untuk memakai sistem operasional:

1. Pastikan Anda menerima alamat aplikasi dari pengelola sistem.
2. Minta akun dan kata sandi pribadi kepada administrator apotek.
3. Pastikan akun sudah diberi peran yang benar, misalnya administrator atau kasir.
4. Gunakan browser terbaru dan koneksi jaringan yang stabil.
5. Untuk penggunaan nyata, pastikan Anda berada di alamat resmi/production, bukan lingkungan demo atau development.

Jangan memakai akun demo atau kata sandi contoh untuk transaksi nyata.

## 3. Masuk dan Keluar

### Masuk

1. Buka alamat sistem.
2. Masukkan email akun pada kolom **Email**.
3. Masukkan kata sandi pada kolom **Password**.
4. Pilih **Ingat saya** hanya jika perangkat tersebut aman dan digunakan oleh Anda sendiri.
5. Tekan **Masuk**.
6. Setelah berhasil, periksa nama dan apotek yang tampil di bagian atas halaman.

Jika login gagal, periksa kembali email dan kata sandi. Setelah beberapa kali gagal, akun dapat terkena pembatasan percobaan masuk; hubungi administrator jika tetap tidak bisa masuk.

### Keluar

1. Tekan **Keluar** di bagian kanan atas.
2. Pastikan Anda kembali ke halaman login.

Selalu keluar setelah selesai, terutama bila memakai komputer bersama.

## 4. Mengenal Menu

Menu navigasi berada di sisi kiri layar. Pada layar kecil, tekan tombol menu untuk membukanya.

| Menu | Kegunaan |
|---|---|
| Dashboard | Melihat ringkasan stok, penjualan, dan hal yang perlu diperiksa. |
| Manajemen Obat | Mencari, menambah, mengubah, dan menghapus data obat sesuai akses akun. |
| Kategori Obat | Melihat kategori dan, untuk akun berwenang, menambah atau mengubah kategori. |
| Batch Obat | Saat ini hanya pratinjau; bukan pencatatan stok batch yang tersimpan. |
| Manajemen User | Pada frontend Next.js saat ini masih berupa placeholder. Hubungi administrator untuk pengelolaan akun. |
| Transaksi | Memilih barang, menyiapkan keranjang, menyelesaikan pembayaran, dan membuka riwayat. |
| Laporan | Melihat rekap penjualan dan mengunduh PDF berdasarkan periode. |

Menu yang tampil dapat berbeda menurut versi dan hak akses akun. Bila halaman menolak akses, hubungi administrator; jangan mencoba menggunakan akun orang lain.

## 5. Dashboard

Dashboard menampilkan ringkasan aktivitas apotek, misalnya jumlah jenis obat, stok yang menipis, transaksi, dan penjualan hari ini.

Bagian **Perlu perhatian** membantu menemukan barang yang stoknya sudah mencapai batas minimum atau mendekati tanggal kedaluwarsa. Gunakan data ini sebagai pengingat untuk memeriksa barang secara fisik.

> Angka pada dashboard mengikuti catatan yang tersimpan. Tetap cocokkan dengan stok fisik, khususnya setelah penerimaan barang, retur, barang rusak, atau penyesuaian stok.

## 6. Mengelola Obat

Menu ini saat ini bernama **Manajemen Obat** dan form-nya masih memakai istilah obat. Produk makanan/minuman dan jenis produk lain belum didukung sebagai jenis terpisah.

### Mencari dan menyaring daftar

1. Buka **Manajemen Obat**.
2. Ketik kode, nama, atau kategori pada kotak pencarian.
3. Gunakan pilihan urutan untuk mengurutkan kode, nama, harga jual, atau stok.
4. Pilih kategori atau satuan untuk mempersempit daftar.
5. Tekan **Reset filter** untuk menghapus pencarian dan filter.
6. Gunakan tombol halaman sebelumnya/selanjutnya di bawah daftar bila data lebih dari satu halaman.

### Menambah obat

1. Tekan **Tambah Obat**.
2. Isi **Kode Obat**. Kode wajib diisi dan maksimal 20 karakter.
3. Pilih kategori bila tersedia.
4. Isi **Nama Obat**.
5. Isi **Satuan**, misalnya Strip, Botol, Tablet, atau Box.
6. Isi **Stok Saat Ini** dan **Stok Minimum** dengan angka nol atau lebih.
7. Isi **Harga Beli** dan **Harga Jual** dengan nilai yang benar.
8. Isi **Tanggal Kedaluwarsa** bila barang memiliki tanggal kedaluwarsa.
9. Isi **Keterangan / Aturan Pakai** bila diperlukan.
10. Periksa kembali isian, kemudian tekan tombol simpan.

Jika muncul pesan kesalahan, perbaiki kolom yang disebutkan. Kode obat harus unik dan nilai stok/harga harus berupa angka yang valid.

### Mengubah atau melihat rincian

1. Cari obat pada tabel.
2. Pilih tindakan **Edit** untuk mengubah data, atau **Detail** untuk melihat informasi lengkap.
3. Setelah mengubah data, simpan perubahan.
4. Pastikan pesan berhasil tampil dan data pada tabel sudah sesuai.

### Menghapus obat

1. Pastikan obat dan kodenya benar.
2. Tekan **Hapus** pada baris yang sesuai.
3. Baca konfirmasi, lalu lanjutkan hanya jika yakin.

Penghapusan dapat ditolak jika data masih dipakai oleh catatan lain. Jangan menghapus data hanya untuk memperbaiki jumlah stok; konsultasikan dengan administrator agar riwayat tetap dapat ditelusuri.

## 7. Mengelola Kategori

Kategori membantu mengelompokkan obat saat pencarian dan transaksi.

### Menambah kategori

1. Buka **Kategori Obat**.
2. Ketik nama kategori yang singkat dan mudah dikenali, misalnya “Vitamin”.
3. Tekan **Tambah kategori**.
4. Periksa daftar kategori untuk memastikan kategori baru muncul.

### Mengubah kategori

1. Tekan **Edit** pada kategori yang ingin diperbarui.
2. Ganti namanya.
3. Tekan **Simpan perubahan**.

Tekan **Batal** jika tidak ingin melanjutkan perubahan.

### Menghapus kategori

Gunakan **Hapus** hanya jika kategori memang tidak diperlukan. Kategori yang masih digunakan oleh obat tidak dapat dihapus. Ubah kategori obat terlebih dahulu bila memang diperlukan.

## 8. Memproses Transaksi Kasir

Sebelum mulai, pastikan barang dan harganya sudah benar pada daftar inventaris. Sistem mencatat transaksi dan stok; pembayaran QRIS, transfer, atau debit tidak berarti sistem terhubung otomatis ke bank atau penyedia pembayaran.

### Menambahkan barang ke keranjang

1. Buka **Transaksi**, lalu pilih tab **Kasir POS**.
2. Pastikan nama kasir dan cabang yang tampil sudah benar.
3. Cari barang berdasarkan nama atau kode, atau tekan kategori untuk menyaring katalog.
4. Periksa nama, harga jual, satuan, dan stok yang tampil.
5. Tekan **Tambah** pada barang yang ingin dibeli.
6. Ulangi untuk barang lain.

Barang yang stoknya habis tidak dapat ditambahkan. Jumlah pada keranjang tidak boleh melebihi stok yang tersedia.

### Memeriksa dan mengubah keranjang

- Gunakan tombol **+** atau **−** untuk mengubah jumlah.
- Masukkan jumlah langsung pada kotak jumlah bila perlu.
- Tekan **Hapus** pada baris barang untuk mengeluarkannya dari keranjang.
- Tekan **Kosongkan** untuk menghapus seluruh isi keranjang setelah mengonfirmasi.
- Periksa subtotal barang dan **Total Akhir** sebelum membayar.

### Menyelesaikan transaksi

1. Isi **Nama Pelanggan** bila ingin dicatat; kolom ini opsional.
2. Pilih metode pembayaran: Tunai, QRIS, Transfer, atau Debit.
3. Untuk pembayaran tunai, isi jumlah **Uang Diterima**. Tombol transaksi tidak dapat dilanjutkan jika uang kurang dari total.
4. Tombol **Uang Pas** mengisi nilai sama dengan total. Tombol nominal lain mengisi contoh jumlah uang yang diterima.
5. Tambahkan catatan bila diperlukan.
6. Periksa jumlah barang dan total akhir.
7. Tekan **Selesaikan & Proses Pembayaran** satu kali, lalu tunggu proses selesai.
8. Jika transaksi berhasil, periksa nomor faktur, rincian, dan total pada dialog hasil transaksi.
9. Cetak atau unduh struk bila pilihan tersedia. Tutup dialog setelah selesai.

Jika muncul pesan bahwa stok tidak cukup atau berubah, periksa ulang keranjang dan stok barang. Jangan mengulang pembayaran sebelum memastikan transaksi pertama tidak berhasil atau tercatat.

> Untuk metode QRIS/Transfer/Debit, lakukan verifikasi pembayaran melalui proses pembayaran resmi di luar aplikasi. Pilihan metode pada aplikasi hanya mencatat metode yang dipilih.

### Membuka riwayat transaksi

1. Pada halaman **Transaksi**, pilih tab **Riwayat Transaksi**.
2. Atur tanggal mulai dan tanggal selesai.
3. Isi kata kunci faktur atau kasir bila ingin mencari transaksi tertentu.
4. Tekan **Terapkan Filter**.
5. Pilih **Rincian** untuk melihat isi transaksi.
6. Pilih **PDF** untuk mengunduh struk.
7. Gunakan tombol **Sebelumnya** dan **Selanjutnya** untuk berpindah halaman.

Riwayat transaksi dibatasi ke apotek yang terkait dengan akun Anda.

## 9. Melihat Riwayat dan Laporan

Menu **Laporan** menampilkan rekap penjualan:

1. Buka **Laporan**.
2. Atur tanggal **Dari Tanggal** dan **Sampai Tanggal**.
3. Masukkan kata kunci transaksi bila diperlukan.
4. Tekan **Filter Laporan** untuk memuat hasil.
5. Periksa total dan daftar transaksi.
6. Tekan **Unduh PDF Periode Terpilih** untuk menyimpan laporan.
7. Gunakan pagination untuk melihat halaman lainnya.

PDF transaksi tertentu juga dapat diunduh melalui tombol **PDF** di tabel. Simpan file dengan nama yang mudah dikenali dan ikuti aturan penyimpanan dokumen di apotek.

## 10. Menu yang Masih Pratinjau

### Batch Obat

Menu ini secara jelas berlabel **Mockup UI**. Data batch contoh dan tindakan pada halaman merupakan pratinjau di browser, bukan catatan inventaris batch yang tersimpan di database. Jangan gunakan jumlah atau status batch di sana untuk menentukan stok atau pengeluaran obat.

### Manajemen User

Halaman **Manajemen User** pada frontend Next.js saat ini belum menyediakan daftar dan formulir pengelolaan akun. Minta administrator mengelola akun melalui saluran administrasi yang telah disetujui.

### Produk selain obat

Form dan transaksi saat ini masih menggunakan istilah serta struktur obat. Jangan mengandalkan sistem untuk pengelompokan makanan, minuman, atau produk non-obat sebagai tipe tersendiri sampai fitur tersebut diumumkan tersedia.

## 11. Arti Pesan dan Status

| Tampilan | Makna dan tindakan |
|---|---|
| Memuat data | Sistem sedang mengambil data. Tunggu beberapa saat dan jangan menekan tombol transaksi berulang kali. |
| Data tidak ditemukan | Coba hapus filter, periksa ejaan, atau pastikan data sudah terdaftar. |
| Stok menipis | Jumlah stok mencapai atau berada di bawah batas minimum. Periksa stok fisik dan tindak lanjuti sesuai prosedur apotek. |
| Habis | Stok yang dapat dipilih pada kasir tidak tersedia. Barang tidak dapat ditambahkan ke transaksi. |
| Berhasil | Sistem menerima tindakan. Periksa kembali data yang berubah. |
| Gagal memuat/menyimpan | Periksa koneksi dan pesan kesalahan. Jangan mengulang tindakan penting sebelum memastikan hasil sebelumnya. |
| Tidak memiliki akses | Akun Anda tidak memiliki izin untuk tindakan tersebut. Hubungi administrator. |

## 12. Kebiasaan Penggunaan yang Aman

- Gunakan akun pribadi; jangan membagikan kata sandi.
- Periksa cabang/apotek dan nama pengguna sebelum mencatat transaksi.
- Periksa kembali harga, jumlah, dan total sebelum menyelesaikan transaksi.
- Cocokkan stok sistem dengan kondisi fisik sesuai prosedur kerja.
- Jangan mengubah data transaksi untuk “menyamakan” laporan tanpa persetujuan.
- Jangan mencatat kata sandi pelanggan, informasi pembayaran sensitif, atau data pribadi yang tidak diperlukan pada kolom catatan.
- Simpan PDF laporan hanya pada lokasi yang diizinkan.
- Keluar dari sistem saat selesai menggunakan perangkat bersama.
- Untuk kesalahan transaksi atau dugaan duplikasi, segera hubungi administrator dan sertakan waktu serta nomor faktur jika tersedia.

## 13. Bantuan dan Kendala Umum

### Saya tidak bisa masuk

- Pastikan alamat email dan kata sandi benar.
- Periksa Caps Lock dan spasi yang tidak sengaja.
- Jika akun terkunci sementara atau kata sandi terlupa, hubungi administrator; jangan menggunakan akun rekan kerja.

### Data tidak muncul

- Hapus pencarian dan pilih **Reset filter** jika tersedia.
- Pastikan Anda berada pada cabang yang benar.
- Periksa apakah data memang sudah disimpan.
- Jika tetap kosong, hubungi administrator.

### Transaksi ditolak karena stok

- Periksa jumlah barang di keranjang.
- Perbarui data stok melalui prosedur inventaris yang berlaku.
- Jangan memaksa checkout jika stok fisik dan sistem berbeda.

### Halaman atau tombol tidak bekerja

- Tunggu pesan proses selesai.
- Periksa koneksi internet dan muat ulang halaman sekali.
- Jika tindakan yang dicoba adalah transaksi, cek riwayat terlebih dahulu sebelum mencoba lagi.
- Catat halaman, waktu kejadian, pesan kesalahan, dan nomor faktur jika ada, lalu laporkan ke administrator.

### Saya tidak bisa melihat menu atau melakukan tindakan

Hak akses diatur oleh administrator. Minta pemeriksaan role dan apotek pada akun Anda. Tampilan menu bukan satu-satunya penentu hak akses; server tetap memvalidasi setiap tindakan.
