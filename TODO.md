# 📋 TODO List - Q-SOFT Pengarsipan Setwan

**Project:** Sistem Pengarsipan Sekretariat DPRD Provinsi DKI Jakarta  
**Framework:** Laravel 10  
**Database:** MySQL 8  
**Started:** 2024

---

## ✅ PHASE 0: Project Setup & Planning

- [x] Definisikan nama project & repo
- [x] Buat project Laravel 10
- [x] Setup Git repository
- [x] Buat dokumentasi database design (`database-design.md`)
- [x] Buat TODO list (`TODO.md`)
- [x] Konfigurasi `.env` untuk database
  - Database: `qsoft_arsip_setwan`
  - Username: `root`
  - Password: (kosong)
- [x] Test koneksi database
- [x] Setup Git ignore untuk file sensitif

---

## 🎨 PHASE 1: Laravel Initialization & Mazer Integration

### 1.1 Authentication Setup
- [x] Install Laravel Breeze
  ```bash
  composer require laravel/breeze --dev
  php artisan breeze:install blade
  ```
- [x] Modifikasi migration `users` table
  - [x] Tambah field `username` (unique)
  - [x] Tambah field `role` (enum: admin, petugas, viewer)
- [x] Run migration
  ```bash
  php artisan migrate
  ```
- [x] Buat seeder untuk user default (admin)

### 1.2 Mazer Template Integration
- [ ] Download Mazer Admin Template
  - Source: https://github.com/zuramai/mazer
- [ ] Extract template ke folder `public/mazer/`
- [ ] Buat layout structure:
  - [ ] `resources/views/layouts/app.blade.php` (main layout)
  - [ ] `resources/views/layouts/auth.blade.php` (login layout)
  - [ ] `resources/views/layouts/partials/sidebar.blade.php`
  - [ ] `resources/views/layouts/partials/navbar.blade.php`
- [ ] Setup asset management
  - [ ] Copy CSS files
  - [ ] Copy JS files
  - [ ] Copy images & icons
- [ ] Test layout rendering

---

## 🔐 PHASE 2: Authentication & Dashboard UI

### 2.1 Login Page Design
- [x] Override default Breeze login view
- [x] Design animated login page
  - [x] Background gradient dengan powerful colors
  - [x] Logo Q-SOFT
  - [x] Branding: "Pengarsipan Sekretariat DPRD Provinsi DKI Jakarta"
  - [x] Animasi CSS (transition/animate.css)
  - [x] Form login (username/email + password)
- [x] Implement login logic dengan username atau email
- [x] Redirect berdasarkan role setelah login

### 2.2 Dashboard Implementation
- [x] Buat `DashboardController`
- [x] Route `/dashboard` (protected by auth middleware)
- [x] Design dashboard view dengan Mazer
  - [x] Statistics Cards:
    - [x] Total Berkas
    - [x] Total Arsip
    - [x] Arsip Vital
    - [x] Arsip Dipinjam
  - [x] Charts:
    - [x] Grafik arsip per tahun (Chart.js)
    - [x] Grafik berkas per kategori
  - [x] Recent Activities
  - [x] Quick Actions

### 2.3 Sidebar Navigation
- [x] Setup menu structure:
  ```
  Dashboard
  Master Data
    ├── Instrument Klasifikasi
    ├── Jenis Naskah Dinas
    ├── Lokasi Penyimpanan
    │   ├── Gudang
    │   ├── Rak
    │   └── Subrak
    └── Pencipta Arsip
  Transaksi
    ├── Daftar Berkas
    ├── Isi Berkas (Arsip)
    └── Peminjaman Arsip
  Laporan
    ├── Laporan Berkas
    ├── Laporan Arsip
    ├── Laporan Retensi & JRA
    └── Laporan Peminjaman
  User Management (Admin only)
  ```
- [x] Implement role-based menu visibility

### 2.4 Middleware & Authorization
- [x] Buat middleware `EnsureRole`
- [x] Setup role permissions:
  - [x] Admin: Full access
  - [x] Petugas: Master + Transaksi
  - [x] Viewer: Read only
- [x] Apply middleware ke routes

---

## 📊 PHASE 3: Master Data Implementation

### 3.1 Master Instrument Klasifikasi

#### Migration & Model
- [x] Buat migration `create_instrument_klasifikasi_table`
- [x] Buat model `InstrumentKlasifikasi`
- [x] Buat seeder dengan data sample

#### Controller & Routes
- [x] Buat `InstrumentKlasifikasiController` (resource)
- [x] Setup routes:
  ```php
  Route::resource('instrument-klasifikasi', InstrumentKlasifikasiController::class);
  Route::get('instrument-klasifikasi-data', [InstrumentKlasifikasiController::class, 'data']);
  ```

#### Views
- [x] `index.blade.php` - List dengan DataTables
  - [x] Kolom: Urusan, Kode, Hak Akses, Retensi Aktif, Retensi Inaktif, Keterangan Akhir, Aksi
  - [x] Tombol: Tambah Data, Export Excel/PDF
  - [x] Search & Filter
- [x] `create.blade.php` - Form tambah
- [x] `edit.blade.php` - Form edit
- [x] Form validation

#### Features
- [x] CRUD operations
- [x] Server-side DataTables
- [x] Export Excel (opsional)
- [x] Export PDF (opsional)

---

### 3.2 Master Jenis Naskah Dinas

#### Migration & Model
- [x] Buat migration `create_jenis_naskah_dinas_table`
- [x] Buat model `JenisNaskahDinas`
- [x] Buat seeder dengan 17 jenis naskah:
  ```
  1. Surat
  2. Surat Internal
  3. Nota Dinas
  4. Nota Dinas Internal
  5. Laporan
  6. Surat Tugas
  7. Edaran
  8. Instruksi
  9. Notulen
  10. Keputusan
  11. Surat Keputusan
  12. Surat Perintah Kerja (SPK)
  13. Surat Perintah Perjalanan Dinas (SPPD)
  14. Berita Acara
  15. Foto
  16. Video
  17. Lain-lain
  ```

#### Controller & Routes
- [x] Buat `JenisNaskahDinasController` (resource)
- [x] Setup routes

#### Views
- [x] `index.blade.php` - List dengan DataTables
- [x] `create.blade.php` - Form tambah
- [x] `edit.blade.php` - Form edit

#### Features
- [x] CRUD operations
- [x] Server-side DataTables

---

### 3.3 Master Penyimpanan (Gudang, Rak, Subrak)

#### 3.3.1 Master Gudang

##### Migration & Model
- [x] Buat migration `create_gudang_table`
- [x] Buat model `Gudang`
- [x] Setup relasi: `hasMany` ke Rak

##### Controller & Routes
- [x] Buat `GudangController` (resource)
- [x] Setup routes

##### Views
- [x] `index.blade.php` - List dengan DataTables
- [x] `create.blade.php` - Form tambah
- [x] `edit.blade.php` - Form edit

##### Features
- [x] CRUD operations
- [x] Prevent delete jika masih ada rak

---

#### 3.3.2 Master Rak

##### Migration & Model
- [x] Buat migration `create_rak_table`
- [x] Buat model `Rak`
- [x] Setup relasi:
  - [x] `belongsTo` Gudang
  - [x] `hasMany` Subrak

##### Controller & Routes
- [x] Buat `RakController` (resource)
- [x] Setup routes

##### Views
- [x] `index.blade.php` - List dengan DataTables
  - [x] Tampilkan nama gudang
- [x] `create.blade.php` - Form dengan dropdown gudang
- [x] `edit.blade.php` - Form edit

##### Features
- [x] CRUD operations
- [x] Cascading delete dari gudang
- [x] Prevent delete jika masih ada subrak

---

#### 3.3.3 Master Subrak

##### Migration & Model
- [x] Buat migration `create_subrak_table`
- [x] Buat model `Subrak`
- [x] Setup relasi: `belongsTo` Rak

##### Controller & Routes
- [x] Buat `SubrakController` (resource)
- [x] Setup routes
- [x] AJAX route untuk cascading dropdown

##### Views
- [x] `index.blade.php` - List dengan DataTables
  - [x] Tampilkan: Gudang > Rak > Subrak
- [x] `create.blade.php` - Form dengan cascading dropdown
  - [x] Pilih Gudang → load Rak
  - [x] Pilih Rak → ready
- [x] `edit.blade.php` - Form edit

##### Features
- [x] CRUD operations
- [x] AJAX cascading dropdown (Gudang → Rak)
- [x] Cascading delete dari rak

---

### 3.4 Master Pencipta Arsip

#### Migration & Model
- [x] Buat migration `create_pencipta_arsip_table`
- [x] Buat model `PenciptaArsip`
- [x] Buat seeder dengan data bagian:
  ```
  - Bagian Umum
  - Bagian Humas
  - Bagian Persidangan
  - Bagian Keuangan
  - Bagian Kepegawaian
  ```

#### Controller & Routes
- [x] Buat `PenciptaArsipController` (resource)
- [x] Setup routes

#### Views
- [x] `index.blade.php` - List dengan DataTables
- [x] `create.blade.php` - Form tambah
- [x] `edit.blade.php` - Form edit

#### Features
- [x] CRUD operations
- [x] Server-side DataTables

---

## 📁 PHASE 4: Transaksi Daftar Berkas ✅ COMPLETED

### Tujuan & Ringkasan Phase 4 (MVP)
- Fokus: Implementasi modul "Daftar Berkas" (master transaksi berkas) sebagai MVP yang stabil dan teruji.
- Target deliverables:
  - Migration & Model `Berkas`
  - `BerkasController` dengan endpoint data untuk DataTables
  - Views: index, create, edit, show (Blade + JS untuk UX)
  - Server-side DataTables + filter dasar
  - Validation, Seeder sample, dan PHPUnit feature tests

### 4.1 Migration & Model (detil)
- [x] Buat migration `create_berkas_table` (sesuai `database-design.md`)
  - Kolom lengkap (25 fields):
    - `id`, `nama_berkas`, `pencipta_arsip_id`, `nomor_berkas`, `instrument_id`
    - `uraian_informasi`, `kurun_waktu`, `tahun_closed_file`, `jumlah_arsip`
    - `tingkat_perkembangan`, `hak_akses`, `retensi_aktif`, `retensi_inaktif`, `ket_jra`
    - `kategori_arsip`, `keterangan`, `status_berkas`
    - `waktu_pemindahan`, `tujuan_uk`, `waktu_penilaian`
    - `subrak_id`, `alih_media`
    - `created_by`, `updated_by`, `timestamps`, `softDeletes`
- [x] Tambahkan foreign keys dengan cascade on delete sesuai kebijakan
- [x] Buat model `Berkas` dengan relasi:
  - `belongsTo` PenciptaArsip, InstrumentKlasifikasi, Subrak
  - `hasMany` Arsip
  - `belongsTo` User (creator, updater)

### Acceptance Criteria (Migration & Model)
- [x] Migration berjalan tanpa error: `php artisan migrate`
- [x] Relasi Eloquent bekerja di tinker: bisa memanggil `$berkas->arsip()`

### 4.2 Controller, Routes & API
- [x] Buat `BerkasController` (resource) dengan method:
  - `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`, `data` (JSON untuk DataTables)
  - AJAX methods: `getRakByGudang`, `getSubrakByRak`, `getInstrumentDetails`
- [x] Routes web (resource) dan route AJAX `berkas-data`
- [x] Routes AJAX untuk cascading dropdown dan auto-fill

### Acceptance Criteria (Controller & Routes)
- [x] `GET /berkas` menampilkan view dengan DataTables
- [x] `GET /berkas-data` mengembalikan JSON DataTables yang dapat difilter
- [x] `POST /berkas` menyimpan data valid dan redirect ke index

### 4.3 Views & UX (Index/Create/Edit/Show)
- [x] Index (`index.blade.php`):
  - Server-side DataTables via AJAX (Yajra)
  - Kolom lengkap: `nomor_berkas`, `nama_berkas`, `pencipta`, `kode_klasifikasi`, `kategori`, `status`, `tahun_closed_file`, `jumlah_arsip`, `lokasi`, `aksi`
  - Filter: `tahun_closed_file`, `kategori_arsip`, `status_berkas`, `pencipta_arsip_id`
- [x] Form Create/Edit:
  - Validasi client & server (23 fields)
  - Cascading dropdown lokasi (Gudang → Rak → Subrak) via AJAX
  - Auto-fill field dari `instrument_klasifikasi` ketika dipilih
  - 4 section: Informasi Dasar, Klasifikasi & Retensi, Detail Berkas, Lokasi Penyimpanan, Informasi Tambahan
- [x] Show:
  - Ringkasan metadata berkas lengkap
  - Tabel list arsip dalam berkas
  - Badge untuk status & kategori

### UX Acceptance Criteria
- [x] Form menolak input invalid dan menampilkan pesan validation
- [x] Cascading dropdown bekerja responsif tanpa reload halaman
- [x] Auto-fill dari instrument klasifikasi berfungsi

### 4.4 Seeder & Sample Data
- [x] Buat seeder `BerkasSeeder` dengan 30 sample berkas yang mengcover berbagai kategori/status
- [x] Update `DatabaseSeeder` untuk menjalankan seeder ini di environment development

### 4.5 Testing
- [ ] Buat PHPUnit Feature Tests untuk `BerkasController`:
  - Test: `index` mengembalikan status 200 untuk user yang terotorisasi
  - Test: `store` menyimpan data valid dan redirect
  - Test: `data` mengembalikan JSON dengan struktur DataTables
- [ ] Buat unit test untuk model relasi `Berkas` ↔ `Arsip`

### 4.6 Acceptance & QA Checklist
- [x] Manual QA: Tambah, Edit, Hapus berkas di UI (admin) - READY FOR TESTING
- [ ] Verifikasi bahwa `jumlah_arsip` terupdate saat arsip ditambah (integrasi dengan Phase 5)
- [ ] Cek export Excel/PDF (belum diimplementasikan - optional)
- [x] Pastikan soft delete tidak menghilangkan relasi penting

### 4.7 Deployment & DB Migration Notes
- [x] Migration berhasil: `php artisan migrate:fresh --seed`
- [x] Rollback plan: `php artisan migrate:rollback`
- [x] Seeder berjalan di development

### 4.8 Status & Completion
- ✅ **COMPLETED** - 25 November 2025
- ✅ Migration lengkap (25 fields)
- ✅ Model lengkap (23 fillable, 6 relations)
- ✅ Controller lengkap (13 methods)
- ✅ Views lengkap (4 views: index, create, edit, show)
- ✅ DataTables server-side dengan filter
- ✅ Cascading dropdown & auto-fill
- ✅ Seeder dengan 30 data realistis
- ✅ Server running & ready for testing

**Lihat:** `PHASE-4-COMPLETION-REPORT.md` untuk detail lengkap

---

---

## 📄 PHASE 5: Transaksi Isi Berkas (Arsip) ✅ COMPLETED

### Tujuan & Ringkasan Phase 5
- Fokus: Implementasi modul "Arsip" untuk mengelola dokumen arsip dalam berkas
- Target deliverables:
  - Migration & Model `Arsip` dengan relasi lengkap
  - `ArsipController` dengan CRUD operations & DataTables
  - Views: index, create, edit, show
  - Server-side DataTables dengan filter
  - Seeder dengan 50 data sample
  - Auto-update jumlah_arsip di tabel berkas

### 5.1 Migration & Model
- [x] Migration `create_arsips_table` (sudah ada sebelumnya)
  - [x] 17 fields lengkap
  - [x] Foreign keys ke: berkas, jenis_naskah_dinas, pencipta_arsip, users
  - [x] Soft deletes enabled
- [x] Model `Arsip` (sudah ada sebelumnya)
  - [x] 15 fillable fields
  - [x] 5 relasi: berkas, jenisNaskahDinas, pencipta, creator, updater
  - [x] Date & integer casting

### 5.2 Controller & Routes
- [x] `ArsipController` (sudah ada sebelumnya)
  - [x] 8 methods: index, data, create, store, show, edit, update, destroy
  - [x] Server-side validation
  - [x] Auto-update jumlah_arsip di berkas
- [x] Routes resource & custom route `arsip-data`

### 5.3 Views ✅ (BARU DIBUAT - 25 Nov 2024)
- [x] `index.blade.php` - List dengan DataTables
  - [x] 9 kolom: Nomor, Nama, Berkas, Jenis Naskah, Pencipta, Tanggal, Media, Jumlah, Aksi
  - [x] 3 filter: Berkas, Jenis Naskah, Pencipta Arsip
  - [x] Server-side DataTables dengan AJAX
  - [x] SweetAlert notifications
  - [x] Responsive design

- [x] `create.blade.php` - Form tambah arsip
  - [x] 4 section: Berkas, Informasi Dasar, Klasifikasi, Detail
  - [x] 15 input fields
  - [x] Dropdown: Berkas, Jenis Naskah, Pencipta, Tingkat Perkembangan, Media
  - [x] Client & server validation
  - [x] Error handling

- [x] `edit.blade.php` - Form edit
  - [x] Pre-filled dengan data existing
  - [x] Sama dengan create form
  - [x] Method PUT untuk update

- [x] `show.blade.php` - Detail arsip
  - [x] 4 card sections dengan informasi lengkap
  - [x] Link ke berkas induk
  - [x] Badge berwarna untuk status & media
  - [x] Info creator & updater
  - [x] Timestamp display

### 5.4 Seeder ✅ (BARU DIBUAT - 25 Nov 2024)
- [x] `ArsipSeeder.php`
  - [x] Generate 50 sample arsip
  - [x] Data realistis dengan template nama per jenis
  - [x] Relasi ke Berkas, Jenis Naskah, Pencipta
  - [x] Auto-update jumlah_arsip di berkas
  - [x] Helper methods untuk generate data
- [x] Update `DatabaseSeeder` untuk call ArsipSeeder

### 5.5 Features Implemented
- [x] CRUD operations lengkap
- [x] Server-side DataTables dengan filter
- [x] Auto-update jumlah_arsip di tabel berkas (create, update, delete)
- [x] Soft delete support
- [x] Form validation (client & server)
- [x] Responsive UI dengan Bootstrap 5
- [x] Badge color coding untuk status
- [x] Breadcrumb navigation
- [x] Error handling & notifications

### 5.6 Status & Completion
- ✅ **COMPLETED** - 25 November 2024
- ✅ Migration & Model (existing, verified)
- ✅ Controller (existing, verified)
- ✅ 4 Views created (index, create, edit, show)
- ✅ Seeder created (50 sample data)
- ✅ DatabaseSeeder updated
- ✅ Auto-update mechanism working
- ✅ Ready for testing

**Lihat:** `PHASE-5-COMPLETION-REPORT.md` untuk detail lengkap

### 5.7 File Upload Feature ✅ COMPLETED - 27 November 2024
- [x] FileUploadService untuk handle upload/delete
- [x] Form upload di create & edit arsip  
- [x] Validasi file type & size (max 10MB)
- [x] Download & preview functionality
- [x] Auto-delete file lama saat replace/delete
- [x] File organization by year/month
- [x] Error handling & user feedback
- [x] Routes & authentication
- [x] Alert messages di layout
- [x] File preview untuk PDF & images
- [x] Thumbnail display untuk images

**Lihat:** `FILE-UPLOAD-GUIDE.md` untuk panduan lengkap

### 5.8 Future Enhancements (Optional)
- [ ] Export to Excel/PDF
- [ ] Advanced search & filters
- [ ] Bulk operations
- [ ] Virus scanning untuk uploaded files
- [ ] Cloud storage integration (AWS S3)

---

## 🔄 PHASE 6: Modul Peminjaman Arsip

### 6.1 Migration & Model
- [ ] Buat migration `create_peminjaman_arsip_table`
- [ ] Buat model `PeminjamanArsip`
- [ ] Setup relasi:
  - [ ] `belongsTo` Arsip
  - [ ] `belongsTo` User (created_by)

### 6.2 Controller & Routes
- [ ] Buat `PeminjamanArsipController`
- [ ] Setup routes:
  ```php
  Route::get('peminjaman', [PeminjamanArsipController::class, 'index']);
  Route::get('peminjaman-data', [PeminjamanArsipController::class, 'data']);
  Route::post('peminjaman/pinjam', [PeminjamanArsipController::class, 'pinjam']);
  Route::post('peminjaman/kembalikan', [PeminjamanArsipController::class, 'kembalikan']);
  ```

### 6.3 Views
- [ ] `index.blade.php` - List peminjaman
  - [ ] Kolom:
    - [ ] Nomor Arsip
    - [ ] Nama Arsip/Uraian
    - [ ] Peminjam
    - [ ] Unit
    - [ ] Tanggal Pinjam
    - [ ] Tanggal Kembali
    - [ ] Status
    - [ ] Aksi (Kembalikan, Detail)
  - [ ] Filter:
    - [ ] Status (Dipinjam/Dikembalikan/Hilang)
    - [ ] Periode tanggal
    - [ ] Peminjam
  - [ ] Tab:
    - [ ] Sedang Dipinjam
    - [ ] History
- [ ] Modal form pinjam arsip
- [ ] Modal form kembalikan arsip

### 6.4 Integration dengan Arsip
- [ ] Tambah tombol "Pinjam" di detail arsip
- [ ] Tambah tombol "Kembalikan" di detail arsip (jika dipinjam)
- [ ] Update status_peminjaman di tabel arsip otomatis

### 6.5 Features
- [ ] Pinjam arsip:
  - [ ] Input: peminjam_nama, peminjam_unit, tanggal_pinjam, keterangan
  - [ ] Update status_peminjaman arsip → 'Dipinjam'
  - [ ] Create record di peminjaman_arsip
- [ ] Kembalikan arsip:
  - [ ] Input: tanggal_kembali, keterangan
  - [ ] Update status_peminjaman arsip → 'Tersedia'
  - [ ] Update record peminjaman_arsip
- [ ] Validasi:
  - [ ] Arsip harus tersedia untuk dipinjam
  - [ ] Tanggal kembali >= tanggal pinjam
- [ ] Notifikasi (opsional):
  - [ ] Email reminder jika lewat batas waktu
- [ ] Export Excel/PDF

---

## 📈 PHASE 7: Reporting & Export

### 7.1 Install Export Libraries
- [ ] Install maatwebsite/excel
  ```bash
  composer require maatwebsite/excel
  ```
- [ ] Install barryvdh/laravel-dompdf
  ```bash
  composer require barryvdh/laravel-dompdf
  ```
- [ ] Install phpoffice/phpword
  ```bash
  composer require phpoffice/phpword
  ```
- [ ] Publish config files

### 7.2 Report Controller
- [ ] Buat `ReportController`
- [ ] Setup routes:
  ```php
  Route::prefix('laporan')->group(function () {
      Route::get('berkas', [ReportController::class, 'berkas']);
      Route::get('arsip', [ReportController::class, 'arsip']);
      Route::get('retensi', [ReportController::class, 'retensi']);
      Route::get('peminjaman', [ReportController::class, 'peminjaman']);
      
      Route::post('berkas/export-excel', [ReportController::class, 'berkasExportExcel']);
      Route::post('berkas/export-pdf', [ReportController::class, 'berkasExportPdf']);
      Route::post('berkas/export-word', [ReportController::class, 'berkasExportWord']);
      // ... dst untuk report lain
  });
  ```

### 7.3 Report Daftar Berkas
- [ ] View `laporan/berkas.blade.php`
  - [ ] Form filter:
    - [ ] Tahun Closed File (range)
    - [ ] Kategori Arsip
    - [ ] Status Berkas
    - [ ] Pencipta Arsip
  - [ ] Tombol:
    - [ ] Tampilkan
    - [ ] Export Excel
    - [ ] Export PDF
    - [ ] Export Word
  - [ ] Tabel hasil (DataTables)
- [ ] Export Excel:
  - [ ] Buat class `BerkasExport` implements `FromCollection`
  - [ ] Format: Header + Data
  - [ ] Styling: Bold header, borders
- [ ] Export PDF:
  - [ ] Buat view `laporan/pdf/berkas.blade.php`
  - [ ] Layout: Header (logo + judul), tabel, footer
  - [ ] Orientation: Landscape
- [ ] Export Word:
  - [ ] Buat template DOCX
  - [ ] Populate data ke template
  - [ ] Format tabel

### 7.4 Report Isi Berkas / Arsip
- [ ] View `laporan/arsip.blade.php`
  - [ ] Form filter:
    - [ ] Tahun Dokumen (range)
    - [ ] Jenis Naskah Dinas
    - [ ] Pencipta Arsip
    - [ ] Media Arsip
    - [ ] Status Peminjaman
  - [ ] Tombol export (Excel, PDF, Word)
  - [ ] Tabel hasil
- [ ] Export Excel (class `ArsipExport`)
- [ ] Export PDF (view `laporan/pdf/arsip.blade.php`)
- [ ] Export Word

### 7.5 Report Retensi & JRA
- [ ] View `laporan/retensi.blade.php`
  - [ ] Form filter:
    - [ ] Tahun evaluasi
    - [ ] Kategori arsip
    - [ ] Keterangan JRA (Permanen/Musnah)
  - [ ] Tabel hasil:
    - [ ] Nomor Arsip
    - [ ] Nama Arsip
    - [ ] Tanggal Dokumen
    - [ ] Retensi Aktif
    - [ ] Retensi Inaktif
    - [ ] Tanggal Jatuh Tempo
    - [ ] Status (Aktif/Inaktif/Kadaluarsa)
    - [ ] Rekomendasi (Pindah/Musnahkan/Permanenkan)
  - [ ] Tombol export
- [ ] Logic perhitungan retensi:
  ```php
  $tanggal_jatuh_tempo = $tanggal_dokumen + $retensi_aktif + $retensi_inaktif;
  if ($tanggal_jatuh_tempo <= now()) {
      // Kadaluarsa, perlu penilaian
  }
  ```
- [ ] Export Excel/PDF/Word

### 7.6 Report Peminjaman
- [ ] View `laporan/peminjaman.blade.php`
  - [ ] Form filter:
    - [ ] Periode (tanggal mulai - tanggal akhir)
    - [ ] Status (Dipinjam/Dikembalikan/Hilang)
    - [ ] Peminjam
    - [ ] Unit
  - [ ] Tabel hasil:
    - [ ] Nomor Arsip
    - [ ] Nama Arsip
    - [ ] Peminjam
    - [ ] Unit
    - [ ] Tanggal Pinjam
    - [ ] Tanggal Kembali
    - [ ] Lama Pinjam (hari)
    - [ ] Status
  - [ ] Tombol export
- [ ] Export Excel/PDF/Word

### 7.7 Report Templates
- [ ] Buat template PDF dengan header:
  - [ ] Logo DPRD DKI Jakarta
  - [ ] Judul: "SEKRETARIAT DPRD PROVINSI DKI JAKARTA"
  - [ ] Sub judul: "SISTEM PENGARSIPAN Q-SOFT"
  - [ ] Judul laporan
  - [ ] Tanggal cetak
- [ ] Buat template Word dengan format sama
- [ ] Footer: Halaman x dari y, tanggal cetak

---

## 🔍 PHASE 8: DataTables Integration

### 8.1 Install Yajra DataTables
- [ ] Install package
  ```bash
  composer require yajra/laravel-datatables-oracle
  ```
- [ ] Publish config (opsional)
  ```bash
  php artisan vendor:publish --provider="Yajra\DataTables\DataTablesServiceProvider"
  ```

### 8.2 Implement Server-side DataTables

#### Instrument Klasifikasi
- [ ] Buat method `data()` di controller
- [ ] Return DataTables JSON
- [ ] Setup di view dengan AJAX

#### Jenis Naskah Dinas
- [ ] Implement server-side DataTables

#### Gudang, Rak, Subrak
- [ ] Implement server-side DataTables
- [ ] Tampilkan relasi (nama gudang di rak, dll)

#### Pencipta Arsip
- [ ] Implement server-side DataTables

#### Berkas
- [ ] Implement server-side DataTables
- [ ] Custom column rendering untuk relasi
- [ ] Filter server-side

#### Arsip
- [ ] Implement server-side DataTables
- [ ] Custom column rendering
- [ ] Filter server-side

#### Peminjaman
- [ ] Implement server-side DataTables

### 8.3 DataTables Features
- [ ] Search global
- [ ] Search per column (opsional)
- [ ] Sorting
- [ ] Pagination
- [ ] Custom buttons (Edit, Delete, View)
- [ ] Export buttons (Excel, PDF) - built-in DataTables
- [ ] Responsive design

---

## 👥 PHASE 6: User Management ✅ COMPLETED - 27 November 2024

### 6.1 Controller & Routes
- [x] Buat `UserController` dengan CRUD operations
- [x] Middleware untuk restrict ke admin only
- [x] Setup routes resource & data endpoint
- [x] Prevent self-deletion
- [x] Prevent deletion if user has created records

### 6.2 Views
- [x] `index.blade.php` - List users dengan DataTables
- [x] `create.blade.php` - Form tambah user
- [x] `edit.blade.php` - Form edit user
- [x] Role badges dengan warna berbeda
- [x] Password confirmation validation

### 6.3 Features
- [x] CRUD operations lengkap
- [x] Server-side DataTables
- [x] Role management (admin, petugas, viewer)
- [x] Password hashing
- [x] Email & username uniqueness validation
- [x] Soft delete support
- [x] SweetAlert confirmation untuk delete

**Status:** User Management siap digunakan untuk mengelola akun pengguna sistem

---

## 🛡️ PHASE 7: Security, Validation & Logging

### 7.1 Middleware & Authorization

#### Role Middleware
- [x] Middleware untuk User Management (admin only)
- [ ] Buat `app/Http/Middleware/Ens
