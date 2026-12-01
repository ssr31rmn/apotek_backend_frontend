# Task Board — Sistem Inventaris & Kasir Apotek

**Acuan:** Implementation Plan Capstone Project - Kelompok 1
**Terakhir diperbarui:** 30 November 2026 (Testing Tahap 8 Produk)

---

## Ringkasan Progress

| Bagian | Task | Progress |
|---|---:|---|
| **Keseluruhan** | 136 | `█████░░░░░░░░░░░░░░░` **25%** |
| W1 — Requirement Validation | 8 | `░░░░░░░░░░░░░░░░░░░░` 0% |
| W2 — Requirement Baseline | 8 | `░░░░░░░░░░░░░░░░░░░░` 0% |
| W3 — Analysis & Design | 10 | `░░░░░░░░░░░░░░░░░░░░` 0% |
| W4 — Technical Foundation | 11 | `███████████████░░░░░` 77% |
| W5 — Auth, Pharmacy & Inventory | 12 | `██████████████░░░░░░` 69% |
| GAP — Temuan Gap Analysis | 6 | `░░░░░░░░░░░░░░░░░░░░` 0% |
| EX — Fitur Tambahan | 3 | `████████████████████` 100% |
| W6 — Cashier & Transaction | 15 | `█████████████████░░░` 87% |
| W7 — Transaction ↔ Stock | 10 | `██████████████░░░░░░` 70% |
| W8 — History & Reporting | 9 | `███████████████░░░░░` 78% |
| W9 — Hardening & Feature Freeze | 8 | `███░░░░░░░░░░░░░░░░░` 13% |
| W10 — System Testing | 12 | `░░░░░░░░░░░░░░░░░░░░` 0% |
| W11 — UAT & Deployment | 10 | `░░░░░░░░░░░░░░░░░░░░` 0% |
| W12 — Final Release | 14 | `░░░░░░░░░░░░░░░░░░░░` 0% |

**Jumlah per status:** diperbarui dari bukti kode dan tes pada 24 Nov 2026

**Test scenario:** status rinci tersedia di bagian bawah dokumen

**Test otomatis:** 77 test, 477 assertion, seluruhnya lulus (`php artisan test`)

---

## Keterangan Status

| Penanda | Status | Arti | Bobot progress |
|---|---|---|---:|
| 🗂️ | BACKLOG | Belum masuk pengerjaan | 0% |
| 📋 | TODO | Siap dikerjakan | 0% |
| 🔄 | IN PROGRESS | Sedang dikerjakan | 50% |
| 🔍 | REVIEW | Menunggu review | 75% |
| 🧪 | TESTING | Sedang diuji | 75% |
| ⛔ | BLOCKED | Terhambat dependency/masalah | 0% |
| ✅ | DONE | Acceptance criteria dan Definition of Done terpenuhi | 100% |
| ⏸️ | DEFERRED | Ditunda | tidak dihitung |
| ❌ | REJECTED | Tidak sesuai scope | tidak dihitung |

**Rumus progress:** jumlah bobot semua task ÷ jumlah task (task DEFERRED dan REJECTED tidak dihitung).

**Bar progress:** 20 kotak, 1 kotak = 5%.

### Cara Update

1. Ubah penanda status task yang dikerjakan.
2. Isi kolom **Reviewer** saat task masuk 🔍 REVIEW.
3. Task baru boleh ✅ DONE jika memenuhi Definition of Done (bagian 5 Implementation Plan), termasuk **sudah direview anggota lain**.
4. Hitung ulang progress di bagian Ringkasan, lalu ubah tanggal "Terakhir diperbarui".

---

## Minggu 1 — Requirement Validation & Business Process

> Status W1–W3 belum diketahui dari kode. **Tim perlu mengisi sesuai kondisi sebenarnya.**

| ID | Task | Owner | Support | Status | Catatan |
|---|---|---|---|---|---|
| W1-01 | Persiapan Observasi | Alexander | All | 📋 TODO | |
| W1-02 | Observasi Inventaris | Samuel | Roman | 📋 TODO | |
| W1-03 | Observasi Kasir | Pieter | Alexander | 📋 TODO | |
| W1-04 | Validasi Data & Access Scope | Alexander | Pieter | 📋 TODO | Menentukan hubungan akun–apotek |
| W1-05 | Validasi Laporan | Samuel | All | 📋 TODO | |
| W1-06 | Validasi Member/Recommendation | Roman | Alexander | 📋 TODO | |
| W1-07 | As-Is Business Process | Pieter | All | 📋 TODO | |
| W1-08 | Requirement Gap List | Alexander | All | 📋 TODO | |

## Minggu 2 — Requirement Baseline & Scope Lock

| ID | Task | Owner | Support | Status | Catatan |
|---|---|---|---|---|---|
| W2-01 | Functional Requirement Finalization | Alexander | Pieter | 📋 TODO | Critical |
| W2-02 | Non-Functional Requirement | Alexander | Roman | 📋 TODO | |
| W2-03 | Use Case List | Pieter | — | 📋 TODO | |
| W2-04 | Business Rules | Alexander | All | 📋 TODO | Critical |
| W2-05 | MoSCoW Prioritization | Alexander | All | 📋 TODO | |
| W2-06 | Acceptance Criteria | Pieter | Samuel | 📋 TODO | |
| W2-07 | Traceability Matrix | Samuel | Alexander | 📋 TODO | |
| W2-08 | SRS/PRD Baseline Review | All | — | 📋 TODO | |

## Minggu 3 — System Analysis & Design

| ID | Task | Owner | Support | Status | Catatan |
|---|---|---|---|---|---|
| W3-01 | Use Case Diagram | Pieter | — | 📋 TODO | |
| W3-02 | Activity Diagram | Pieter | — | 📋 TODO | |
| W3-03 | Sequence Diagram | Pieter | Alexander | 📋 TODO | |
| W3-04 | Class Diagram | Pieter | Alexander | 📋 TODO | |
| W3-05 | ERD | Alexander | — | 📋 TODO | Critical. Belum ada entitas Apotek dan Transaksi Penjualan (lihat GAP-01, GAP-02) |
| W3-06 | Database Design | Alexander | — | 📋 TODO | Critical |
| W3-07 | User Flow | Roman | — | 📋 TODO | |
| W3-08 | Wireframe | Roman | Samuel | 📋 TODO | |
| W3-09 | UI/UX Review | Samuel | Roman | 📋 TODO | |
| W3-10 | Architecture Design | Alexander | — | 📋 TODO | |

## Minggu 4 — Technical Foundation

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W4-01 | Repository Setup | Alexander | | ✅ DONE | Repo GitHub `Noctissinnit/apotek-capstone`, branch main/development/feature |
| W4-02 | Git Branching Strategy | Alexander | | 🔄 IN PROGRESS | Alur branch jalan, tapi penamaan masih campur (`CRUD_Obat` vs `feature/kasir`) dan belum ada aturan tertulis |
| W4-03 | Project Structure | Alexander | | ✅ DONE | Laravel 12 + Spatie Permission + Tailwind v4, dipakai seluruh anggota |
| W4-04 | Database Initialization | Alexander | | ✅ DONE | Critical. 11 migrasi jalan. Perlu penyesuaian saat entitas Apotek masuk (GAP-01) |
| W4-05 | Database Connection | Alexander | | ✅ DONE | MySQL `apotek_capstone` |
| W4-06 | Base Frontend Layout | Pieter + Roman | | ✅ DONE | Layout, sidebar sesuai hak akses, navbar, flash message, responsif |
| W4-07 | UI Component Foundation | Roman + Samuel | | ✅ DONE | Class komponen di `app.css`: `form-*`, `stat-card`, `panel-*`, `badge-*`, `btn-*`, `table-*`, `empty-state` |
| W4-08 | Authentication Skeleton | Alexander | | ✅ DONE | Critical. Login penuh + 11 test |
| W4-09 | Dummy/Test Data | Samuel | | ✅ DONE | Seeder role, user, kategori, obat, supplier, pembelian. Perlu data 2 apotek nanti (GAP-04) |
| W4-10 | Coding Convention | Alexander + All | | 📋 TODO | Belum ada dokumen. Termasuk aturan wajib `npm run build` sebelum push (EX-03) |
| W4-11 | Issue/Bug Board | Samuel | | 📋 TODO | |

**Acceptance Gate W4 — TERPENUHI**
- [x] Semua anggota dapat menjalankan project
- [x] Database dapat digunakan
- [x] Repository dan branching berjalan — *aturan penamaan branch belum ditulis (W4-02)*
- [x] Base application dapat dibuka
- [x] Login skeleton tersedia

## Minggu 5 — Authentication, Pharmacy & Inventory

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W5-01 | User/Account Data | Alexander | | ✅ DONE | CRUD user + kolom alamat/kontak + role admin & kasir. Relasi ke apotek menyusul di W5-03 |
| W5-02 | Pharmacy Data | Alexander | | 📋 TODO | Bergantung pada GAP-01 |
| W5-03 | Account → Pharmacy Relationship | Alexander | | 📋 TODO | Critical |
| W5-04 | Login Implementation | Alexander + Pieter | | ✅ DONE | Pengalihan sesuai role, batas 5 kali percobaan, logout. Teruji |
| W5-05 | Session Protection | Alexander | | ✅ DONE | Middleware `auth`/`role`/`permission`, session diganti saat login dan dihapus saat logout |
| W5-06 | Pharmacy Data Isolation Backend | Alexander | | ✅ DONE | Critical. Obat, cart, checkout, riwayat, PDF, dashboard kasir, dan user management sudah memiliki scoping; tes lintas apotek ditambahkan |
| W5-07 | Inventory List UI | Pieter | | ✅ DONE | Tabel obat + urutkan semua kolom + 10 data per halaman. Teruji |
| W5-08 | Add/Edit Item UI | Roman + Samuel | | ✅ DONE | Form tambah, ubah, detail, hapus |
| W5-09 | CRUD Item Backend | Alexander | | ✅ DONE | Critical. `ObatController` + `KategoriController`. Teruji |
| W5-10 | Search Item | Pieter | | ✅ DONE | Search, filter kategori/satuan, serta sort/pagination sudah diuji |
| W5-11 | Inventory Validation | Alexander | | ✅ DONE | Validasi form + kode obat unik. Teruji |
| W5-12 | Inventory Test | All | | ✅ DONE | `ObatTest`, `KategoriTest`, dan API inventory semua teruji |

## Temuan Gap Analysis (Tambahan)

Task yang muncul dari pengecekan kode terhadap Implementation Plan.

| ID | Task | Owner | Dependency | Status | Catatan |
|---|---|---|---|---|---|
| GAP-01 | Tambah entitas Apotek ke ERD & migrasi (`apotek`, `users.apotek_id`) | Alexander | W3-05 | 📋 TODO | Syarat untuk W5-02, W5-03, W5-06 |
| GAP-02 | Putuskan model stok per apotek (`obat.apotek_id` atau tabel stok obat × apotek) | Alexander + All | W2-04, W3-05 | 📋 TODO | Syarat untuk TC-STK-05 |
| GAP-03 | Validasi ke mitra: modul supplier & pembelian tetap dikerjakan atau masuk backlog | Alexander | W1-08 | 📋 TODO | Belum ada di Core MVP, tapi tabelnya sudah dibuat |
| GAP-04 | Sesuaikan seeder dengan data 2 apotek (Badan Sehat & Salam Sehat) | Samuel | GAP-01 | 📋 TODO | |
| GAP-05 | Lengkapi test TC-AUTH-05 (halaman yang dilindungi tidak bisa dibuka setelah logout) | Alexander | — | 📋 TODO | |
| GAP-06 | Hapus atau perbaiki `resources/views/kasir/obat/index.blade.php` | Pieter | — | 📋 TODO | View rusak: memanggil route `kasir.obat.index` yang tidak ada, dan tidak dipakai controller mana pun |

## Fitur Tambahan di Luar Rencana Awal

Sudah dikerjakan tetapi tidak ada di daftar task Implementation Plan.

| ID | Task | Owner | Status | Catatan |
|---|---|---|---|---|
| EX-01 | CRUD Kategori Obat | Alexander | ✅ DONE | Tabel `kategori` + relasi ke obat, kategori yang masih dipakai tidak bisa dihapus. Teruji (`KategoriTest`) |
| EX-02 | Menu sidebar mengikuti role & permission | Alexander | ✅ DONE | Menu yang tidak boleh diakses disembunyikan. Teruji (`SidebarTest`), termasuk test yang membuka semua menu untuk memastikan tidak ada yang berujung 403 |
| EX-03 | Deploy tanpa npm | Alexander | ✅ DONE | Hasil build CSS/JS ikut disimpan di repo, hosting cukup upload. Langkah hosting ditulis di `README.md`. Mendukung W11-07 dan W11-09 |

## Minggu 6 — Cashier & Sales Transaction

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W6-01 | Cashier Page | Pieter + Roman | | ✅ DONE | Layar POS dua kolom terhubung ke backend |
| W6-02 | Product Search in Cashier | Pieter | | ✅ DONE | Pencarian katalog tersedia |
| W6-03 | Add Item to Cart | Pieter + Alexander | | ✅ DONE | Terhubung ke cart/keranjang dan teruji |
| W6-04 | Quantity Input | Pieter | | ✅ DONE | Quantity dapat diubah di UI dan API |
| W6-05 | Quantity Validation | Alexander | | ✅ DONE | Stok dan quantity divalidasi saat checkout |
| W6-06 | Multi-Item Cart | Pieter + Samuel | | ✅ DONE | Payload multi-item didukung |
| W6-07 | Subtotal Calculation | Alexander + Pieter | | ✅ DONE | Subtotal item dan grand total dihitung |
| W6-08 | Tax/Transaction Formula | Alexander + All | | ✅ DONE | Aturan transaksi mengikuti implementasi tanpa pajak |
| W6-09 | Transaction Header | Alexander | | ✅ DONE | Model dan tabel `penjualan` tersedia |
| W6-10 | Transaction Detail | Alexander | | ✅ DONE | Detail transaksi tersimpan pada `detail_penjualan` |
| W6-11 | Transaction Number | Alexander | | ✅ DONE | Nomor faktur dibuat saat transaksi |
| W6-12 | Date/Time Transaction | Alexander | | ✅ DONE | Tanggal transaksi tersimpan dan ditampilkan |
| W6-13 | Checkout UI | Roman + Pieter | | ✅ DONE | Checkout mengirim data ke backend dan menampilkan struk |
| W6-14 | Transaction Result | Pieter | | ✅ DONE | Respons checkout dan struk tersedia |
| W6-15 | Transaction Testing | All | | ✅ DONE | Checkout sukses/gagal dan isolasi lintas apotek teruji |

## Minggu 7 — Transaction ↔ Stock Integration

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W7-01 | Transaction Success Handler | Alexander | | ✅ DONE | Checkout sukses mengembalikan transaksi dan memperbarui katalog |
| W7-02 | Stock Deduction | Alexander | | ✅ DONE | Stok berkurang melalui checkout teruji |
| W7-03 | Transaction Failure Handling | Alexander | | ✅ DONE | Stok tidak berubah saat transaksi gagal |
| W7-04 | Stock Consistency Check | Alexander | | ✅ DONE | Stok dicek sebelum pengurangan |
| W7-05 | Multi-Item Stock Update | Alexander | | ✅ DONE | Checkout multi-item diproses dalam transaksi database |
| W7-06 | Pharmacy-Specific Transaction | Alexander | | ✅ DONE | Penjualan dibuat untuk apotek user |
| W7-07 | Pharmacy-Specific Stock Update | Alexander | | ✅ DONE | Query dan checkout melakukan scoping; edge case lintas apotek teruji |
| W7-08 | Cross-Pharmacy Access Testing | All | | ✅ DONE | Obat, cart, checkout, riwayat, PDF, dan user management lintas apotek sudah diuji |
| W7-09 | End-to-End Testing | All | | 🔄 IN PROGRESS | Tes API dan web ada; belum ada browser test terintegrasi |
| W7-10 | Core Flow Review | Alexander + All | | 🔍 REVIEW | Menunggu penyelesaian audit isolasi dan edge case |

## Minggu 8 — History & Reporting

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W8-01 | Transaction History Backend | Alexander | | ✅ DONE | API dan web menampilkan riwayat dari database |
| W8-02 | Transaction History UI | Pieter | | ✅ DONE | Halaman riwayat terhubung ke data backend |
| W8-03 | Transaction Detail View | Pieter | | ✅ DONE | Detail transaksi tersedia |
| W8-04 | Inventory Report | Alexander + Pieter | | 🔄 IN PROGRESS | Dashboard monitoring tersedia; laporan inventori formal belum lengkap |
| W8-05 | Transaction Report | Alexander + Pieter | | ✅ DONE | PDF struk dan laporan rentang tanggal tersedia |
| W8-06 | Report Filter | Pieter | | ✅ DONE | Filter pencarian dan tanggal tersedia |
| W8-07 | Report UI/UX | Roman + Samuel | | 🔍 REVIEW | UI sudah ada dan perlu review UX/UAT |
| W8-08 | Report Data Isolation | Alexander | | ✅ DONE | Riwayat, detail, dan PDF terisolasi serta diuji lintas apotek |
| W8-09 | History/Report Testing | All | | ✅ DONE | Riwayat, PDF struk, dan PDF rentang teruji |

## Minggu 9 — Hardening, Optional Feature & Feature Freeze

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W9-01 | MVP Gap Analysis | Alexander + All | | 🗂️ BACKLOG | |
| W9-02 | Requirement Traceability Review | Samuel | | 🗂️ BACKLOG | |
| W9-03 | Security Review | Alexander + All | | ✅ DONE | Temuan P0 pada riwayat, PDF, dashboard kasir, dan user management sudah diperbaiki serta diuji |
| W9-04 | UX Review | Roman + Samuel | | 🔄 IN PROGRESS | Frontend lint sudah bersih; UI review/UAT masih diperlukan |
| W9-05 | Validation/Error Handling Review | Alexander + Pieter | | 🔄 IN PROGRESS | Validasi backend teruji sebagian; perlu review konsistensi API/UI |
| W9-06 | Bug Fix Sprint | All | | 🔄 IN PROGRESS | Bug lint React Hook sudah diperbaiki |
| W9-07 | Member/Recommendation Decision | Alexander + All | | 🗂️ BACKLOG | |
| W9-08 | Feature Freeze | Alexander | | 🗂️ BACKLOG | |

## Minggu 10 — System Testing & UAT Preparation

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W10-01 | Test Plan Final | Samuel + All | | 🗂️ BACKLOG | |
| W10-02 | Functional Testing | All | | ✅ DONE | 77 test Laravel, 477 assertion, seluruhnya lulus |
| W10-03 | Integration Testing | All | | 🔄 IN PROGRESS | API/backend teruji; browser integration masih diperlukan |
| W10-04 | Authentication Testing | Alexander + All | | ✅ DONE | Login, logout, role, permission, dan API auth teruji |
| W10-05 | Pharmacy Isolation Testing | Alexander + All | | ✅ DONE | Critical. Obat, cart, checkout, riwayat, PDF, dashboard, dan user management lintas apotek teruji |
| W10-06 | Inventory Testing | Pieter + Samuel | | ✅ DONE | CRUD, filter, sort, pagination, dan permission teruji |
| W10-07 | Transaction Testing | Pieter + Alexander | | ✅ DONE | Checkout sukses/gagal dan riwayat teruji |
| W10-08 | Stock Consistency Testing | Alexander + All | | ✅ DONE | Pengurangan, kegagalan, dan isolation lintas apotek teruji |
| W10-09 | Error Handling Testing | Samuel + All | | 🗂️ BACKLOG | |
| W10-10 | Regression Testing | All | | 🗂️ BACKLOG | |
| W10-11 | UAT Scenario Preparation | Samuel + Pieter | | 🗂️ BACKLOG | |
| W10-12 | UAT Environment Preparation | Alexander | | 🗂️ BACKLOG | |

## Minggu 11 — UAT, Bug Fixing & Deployment

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W11-01 | UAT | All | | 🗂️ BACKLOG | Critical |
| W11-02 | Record UAT Feedback | Samuel | | 🗂️ BACKLOG | |
| W11-03 | Critical Bug Fix | Alexander + All | | 🗂️ BACKLOG | Critical |
| W11-04 | Frontend Bug Fix | Pieter | | ✅ DONE | Lint React Hook dan import tidak terpakai sudah diperbaiki |
| W11-05 | UI/UX Fix | Roman + Samuel | | 🗂️ BACKLOG | |
| W11-06 | Regression Testing | All | | 🗂️ BACKLOG | |
| W11-07 | Production/Hosting Setup | Alexander | | 🗂️ BACKLOG | |
| W11-08 | Deployment Trial | Alexander + Samuel | | 🗂️ BACKLOG | Critical |
| W11-09 | Deployment Documentation | Samuel + Alexander | | 🗂️ BACKLOG | |
| W11-10 | User Guide Draft | Samuel + Roman | | 🗂️ BACKLOG | |

## Minggu 12 — Final Release, Documentation & Presentation

| ID | Task | Owner | Reviewer | Status | Catatan |
|---|---|---|---|---|---|
| W12-01 | Final Regression Test | All | | 🗂️ BACKLOG | Critical |
| W12-02 | Final Acceptance Checklist | Alexander | | 🗂️ BACKLOG | |
| W12-03 | Final Deployment | Alexander | | 🗂️ BACKLOG | Critical |
| W12-04 | Database Backup | Alexander | | 🗂️ BACKLOG | |
| W12-05 | Source Code Finalization | All | | 🗂️ BACKLOG | |
| W12-06 | Technical Documentation | Alexander + Pieter | | 🗂️ BACKLOG | |
| W12-07 | User Documentation | Samuel + Roman | | 🗂️ BACKLOG | |
| W12-08 | Final UML/ERD Update | Pieter | | 🗂️ BACKLOG | |
| W12-09 | Final UI/UX Documentation | Roman | | 🗂️ BACKLOG | |
| W12-10 | Test Report | Samuel + All | | 🗂️ BACKLOG | |
| W12-11 | Presentation Slides | All | | 🗂️ BACKLOG | |
| W12-12 | Demo Script | Pieter + Roman | | 🗂️ BACKLOG | |
| W12-13 | Final Presentation Rehearsal | All | | 🗂️ BACKLOG | |
| W12-14 | Final Project Archive | Alexander | | 🗂️ BACKLOG | |

---

## Pengembangan CRUD Produk — Branch `data-produk`

| Item | Status | Catatan |
|---|---|---|
| Keputusan MVP dan ruang lingkup | ✅ DONE | Tetap menggunakan tabel/API lama; jenis produk dan kelompok kategori mengikuti `TASKS_PRODUK.md` |
| Baseline CRUD obat dan kategori | ✅ DONE | 23 tests passed, 181 assertions; PHPUnit memakai SQLite `:memory:` |
| Pemetaan kontrak dan dependensi lama | ✅ DONE | Route, field, relasi, permission, dan scoping apotek dicatat di `TASKS_PRODUK.md` |
| Snapshot data baseline | ✅ DONE | JSON, consistent read pada MySQL lokal; obat 19, kategori 10, penjualan 12, pembelian 2; file tidak masuk repository |
| Migration skema produk | ✅ DONE | Tiga migration diterapkan pada MySQL lokal; 80 backend tests lulus (497 assertions) |
| Model, API, dan backend CRUD produk | ✅ DONE | Validasi jenis/kategori, pencarian barcode/merek, snapshot transaksi; 86 tests passed (552 assertions) |
| Kategori, Manajemen Produk, Kasir, Dashboard, Laporan, dan Testing Produk | 🔄 IN PROGRESS | Implementasi Tahap 4–8 selesai; backend 107 tests lulus (704 assertions), frontend lint/type-check/build lulus; menunggu review anggota lain sebelum DONE |

> Belum ditemukan file changelog sprint terpisah; hasil baseline dicatat pada `TASKS_PRODUK.md`.

---

## Status Test Scenario

Penanda: ✅ PASS · ❌ FAIL · 🟡 SEBAGIAN · ⬜ BELUM DIJALANKAN

### Authentication — 4/5
| ID | Skenario | Status | Bukti |
|---|---|---|---|
| TC-AUTH-01 | Login valid | ✅ PASS | `LoginTest`: admin & kasir login diarahkan ke dashboard |
| TC-AUTH-02 | Login invalid | ✅ PASS | `LoginTest`: password salah ditolak |
| TC-AUTH-03 | Access without login | ✅ PASS | `LoginTest`: tamu diarahkan ke login |
| TC-AUTH-04 | Logout | ✅ PASS | `LoginTest::test_logout` |
| TC-AUTH-05 | Session after logout | 🟡 SEBAGIAN | Baru cek user keluar, belum cek akses halaman setelah logout (GAP-05) |

### Pharmacy Isolation — 6/6 pass
| ID | Skenario | Status |
|---|---|---|
| TC-PHARM-01 | User A melihat data A | ✅ PASS |
| TC-PHARM-02 | User B melihat data B | ✅ PASS |
| TC-PHARM-03 | User A mencoba URL/data B | ✅ PASS |
| TC-PHARM-04 | User B mencoba URL/data A | ✅ PASS |
| TC-PHARM-05 | Transaction A tidak muncul pada User B | ✅ PASS |
| TC-PHARM-06 | Stock A tidak berubah akibat transaction B | ✅ PASS |

### Inventory — 3/5
| ID | Skenario | Status | Bukti |
|---|---|---|---|
| TC-INV-01 | Add item | ✅ PASS | `ObatTest::test_admin_dapat_menjalankan_crud_obat` |
| TC-INV-02 | Edit item | ✅ PASS | `ObatTest::test_admin_dapat_menjalankan_crud_obat` |
| TC-INV-03 | Delete item | ✅ PASS | `ObatTest::test_admin_dapat_menjalankan_crud_obat` |
| TC-INV-04 | Search item | 🟡 SEBAGIAN | Fitur jalan di `ObatController@index`, belum ada test (W5-10) |
| TC-INV-05 | Invalid input | 🟡 SEBAGIAN | Baru kode obat duplikat yang diuji, validasi lain belum (W5-12) |

> Di luar daftar Implementation Plan, sudah ada juga test untuk CRUD kategori
> (`KategoriTest`) dan untuk menu sidebar sesuai hak akses (`SidebarTest`).

### Cashier — 2/9 tervalidasi
| ID | Skenario | Status |
|---|---|---|
| TC-SAL-01 | One item | ⬜ |
| TC-SAL-02 | Multiple items | ⬜ |
| TC-SAL-03 | Quantity > 1 | ⬜ |
| TC-SAL-04 | Quantity > stock | ⬜ |
| TC-SAL-05 | Invalid quantity | ⬜ |
| TC-SAL-06 | Item unavailable | ⬜ |
| TC-SAL-07 | Cancel transaction | ⬜ |
| TC-SAL-08 | Successful checkout | ✅ PASS |
| TC-SAL-09 | Duplicate submit | ⬜ |

### Stock — 3/5 tervalidasi
| ID | Skenario | Status |
|---|---|---|
| TC-STK-01 | Stock decreases after success | ✅ PASS |
| TC-STK-02 | Stock unchanged after failed transaction | ✅ PASS |
| TC-STK-03 | Stock cannot become negative | ✅ PASS |
| TC-STK-04 | Multi-item stock update | ⬜ |
| TC-STK-05 | Pharmacy-specific stock update | ⬜ |

### Report — 4/5
| ID | Skenario | Status |
|---|---|---|
| TC-REP-01 | Transaction history | ✅ PASS |
| TC-REP-02 | Transaction detail | ✅ PASS |
| TC-REP-03 | Inventory report | ⬜ |
| TC-REP-04 | Transaction report | ✅ PASS |
| TC-REP-05 | Pharmacy-specific report | ✅ PASS |

---

## Milestone Gate

| Gate | Waktu | Syarat | Status |
|---|---|---|---|
| G1 | End W1 | Proses dan masalah tervalidasi | ⬜ |
| G2 | End W2 | Requirement + scope baseline | ⬜ |
| G3 | End W3 | UML + ERD + UI/UX siap | ⬜ |
| G4 | End W4 | Development environment siap | ✅ TERPENUHI |
| G5 | End W7 | Core transaction-stock flow stabil | ⬜ |
| G6 | End W9 | Feature freeze | ⬜ |
| G7 | End W10 | System testing selesai | ⬜ |
| G8 | End W11 | Release candidate + UAT feedback | ⬜ |
| G9 | End W12 | Final release | ⬜ |
