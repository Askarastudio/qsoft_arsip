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
- [ ] Konfigurasi `.env` untuk database
  - Database: `qsoft_arsip_setwan`
  - Username: `root`
  - Password: (kosong)
- [ ] Test koneksi database
- [ ] Setup Git ignore untuk file sensitif

---

## 🎨 PHASE 1: Laravel Initialization & Mazer Integration

### 1.1 Authentication Setup
- [ ] Install Laravel Breeze
  ```bash
  composer require laravel/breeze --dev
  php artisan breeze:install blade
  ```
- [ ] Modifikasi migration `users` table
  - [ ] Tambah field `username` (unique)
  - [ ] Tambah field `role` (enum: admin, petugas, viewer)
- [ ] Run migration
  ```bash
  php artisan migrate
  ```
- [ ] Buat seeder untuk user default (admin)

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
- [ ] Override default Breeze login view
- [ ] Design animated login page
  - [ ] Background gradient dengan powerful colors
  - [ ] Logo Q-SOFT
  - [ ] Branding: "Pengarsipan Sekretariat DPRD Provinsi DKI Jakarta"
  - [ ] Animasi CSS (transition/animate.css)
  - [ ] Form login (username/email + password)
- [ ] Implement login logic dengan username atau email
- [ ] Redirect berdasarkan role setelah login

### 2.2 Dashboard Implementation
- [ ] Buat `DashboardController`
- [ ] Route `/dashboard` (protected by auth middleware)
- [ ] Design dashboard view dengan Mazer
  - [ ] Statistics Cards:
    - [ ] Total Berkas
    - [ ] Total Arsip
    - [ ] Arsip Vital
    - [ ] Arsip Dipinjam
  - [ ] Charts:
    - [ ] Grafik arsip per tahun (Chart.js)
    - [ ] Grafik berkas per kategori
  - [ ] Recent Activities
  - [ ] Quick Actions

### 2.3 Sidebar Navigation
- [ ] Setup menu structure:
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
- [ ] Implement role-based menu visibility

### 2.4 Middleware & Authorization
- [ ] Buat middleware `EnsureRole`
- [ ] Setup role permissions:
  - [ ] Admin: Full access
  - [ ] Petugas: Master + Transaksi
  - [ ] Viewer: Read only
- [ ] Apply middleware ke routes

---

## 📊 PHASE 3: Master Data Implementation

### 3.1 Master Instrument Klasifikasi

#### Migration & Model
- [ ] Buat migration `create_instrument_klasifikasi_table`
- [ ] Buat model `InstrumentKlasifikasi`
- [ ] Buat seeder dengan data sample

#### Controller & Routes
- [ ] Buat `InstrumentKlasifikasiController` (resource)
- [ ] Setup routes:
  ```php
  Route::resource('instrument-klasifikasi', InstrumentKlasifikasiController::class);
  Route::get('instrument-klasifikasi-data', [InstrumentKlasifikasiController::class, 'data']);
  ```

#### Views
- [ ] `index.blade.php` - List dengan DataTables
  - [ ] Kolom: Urusan, Kode, Hak Akses, Retensi Aktif, Retensi Inaktif, Keterangan Akhir, Aksi
  - [ ] Tombol: Tambah Data, Export Excel/PDF
  - [ ] Search & Filter
- [ ] `create.blade.php` - Form tambah
- [ ] `edit.blade.php` - Form edit
- [ ] Form validation

#### Features
- [ ] CRUD operations
- [ ] Server-side DataTables
- [ ] Export Excel (opsional)
- [ ] Export PDF (opsional)

---

### 3.2 Master Jenis Naskah Dinas

#### Migration & Model
- [ ] Buat migration `create_jenis_naskah_dinas_table`
- [ ] Buat model `JenisNaskahDinas`
- [ ] Buat seeder dengan 17 jenis naskah:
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
- [ ] Buat `JenisNaskahDinasController` (resource)
- [ ] Setup routes

#### Views
- [ ] `index.blade.php` - List dengan DataTables
- [ ] `create.blade.php` - Form tambah
- [ ] `edit.blade.php` - Form edit

#### Features
- [ ] CRUD operations
- [ ] Server-side DataTables

---

### 3.3 Master Penyimpanan (Gudang, Rak, Subrak)

#### 3.3.1 Master Gudang

##### Migration & Model
- [ ] Buat migration `create_gudang_table`
- [ ] Buat model `Gudang`
- [ ] Setup relasi: `hasMany` ke Rak

##### Controller & Routes
- [ ] Buat `GudangController` (resource)
- [ ] Setup routes

##### Views
- [ ] `index.blade.php` - List dengan DataTables
- [ ] `create.blade.php` - Form tambah
- [ ] `edit.blade.php` - Form edit

##### Features
- [ ] CRUD operations
- [ ] Prevent delete jika masih ada rak

---

#### 3.3.2 Master Rak

##### Migration & Model
- [ ] Buat migration `create_rak_table`
- [ ] Buat model `Rak`
- [ ] Setup relasi:
  - [ ] `belongsTo` Gudang
  - [ ] `hasMany` Subrak

##### Controller & Routes
- [ ] Buat `RakController` (resource)
- [ ] Setup routes

##### Views
- [ ] `index.blade.php` - List dengan DataTables
  - [ ] Tampilkan nama gudang
- [ ] `create.blade.php` - Form dengan dropdown gudang
- [ ] `edit.blade.php` - Form edit

##### Features
- [ ] CRUD operations
- [ ] Cascading delete dari gudang
- [ ] Prevent delete jika masih ada subrak

---

#### 3.3.3 Master Subrak

##### Migration & Model
- [ ] Buat migration `create_subrak_table`
- [ ] Buat model `Subrak`
- [ ] Setup relasi: `belongsTo` Rak

##### Controller & Routes
- [ ] Buat `SubrakController` (resource)
- [ ] Setup routes
- [ ] AJAX route untuk cascading dropdown

##### Views
- [ ] `index.blade.php` - List dengan DataTables
  - [ ] Tampilkan: Gudang > Rak > Subrak
- [ ] `create.blade.php` - Form dengan cascading dropdown
  - [ ] Pilih Gudang → load Rak
  - [ ] Pilih Rak → ready
- [ ] `edit.blade.php` - Form edit

##### Features
- [ ] CRUD operations
- [ ] AJAX cascading dropdown (Gudang → Rak)
- [ ] Cascading delete dari rak

---

### 3.4 Master Pencipta Arsip

#### Migration & Model
- [ ] Buat migration `create_pencipta_arsip_table`
- [ ] Buat model `PenciptaArsip`
- [ ] Buat seeder dengan data bagian:
  ```
  - Bagian Umum
  - Bagian Humas
  - Bagian Persidangan
  - Bagian Keuangan
  - Bagian Kepegawaian
  ```

#### Controller & Routes
- [ ] Buat `PenciptaArsipController` (resource)
- [ ] Setup routes

#### Views
- [ ] `index.blade.php` - List dengan DataTables
- [ ] `create.blade.php` - Form tambah
- [ ] `edit.blade.php` - Form edit

#### Features
- [ ] CRUD operations
- [ ] Server-side DataTables

---

## 📁 PHASE 4: Transaksi Daftar Berkas

### 4.1 Migration & Model
- [ ] Buat migration `create_berkas_table`
  - [ ] Semua field sesuai `database-design.md`
  - [ ] Foreign keys ke: pencipta_arsip, instrument_klasifikasi, subrak
- [ ] Buat model `Berkas`
- [ ] Setup relasi:
  - [ ] `belongsTo` PenciptaArsip
  - [ ] `belongsTo` InstrumentKlasifikasi
  - [ ] `belongsTo` Subrak
  - [ ] `hasMany` Arsip

### 4.2 Controller & Routes
- [ ] Buat `BerkasController` (resource)
- [ ] Setup routes:
  ```php
  Route::resource('berkas', BerkasController::class);
  Route::get('berkas-data', [BerkasController::class, 'data']);
  ```

### 4.3 Views - Index
- [ ] `index.blade.php` - List dengan DataTables
  - [ ] Kolom:
    - [ ] Nomor Berkas
    - [ ] Nama Berkas
    - [ ] Nama Bidang (Pencipta Arsip)
    - [ ] Kode Klasifikasi
    - [ ] Kategori Arsip
    - [ ] Status Berkas
    - [ ] Tahun Closed File
    - [ ] Jumlah Arsip
    - [ ] Aksi (View, Edit, Delete)
  - [ ] Filter:
    - [ ] Tahun Closed File
    - [ ] Kategori Arsip (Vital, Umum, Terjaga, Berguna)
    - [ ] Status Berkas (Open, Closed, Dipindahkan, Dimusnahkan)
    - [ ] Pencipta Arsip
  - [ ] Search global
  - [ ] Tombol: Tambah Berkas, Export Excel/PDF

### 4.4 Views - Create/Edit Form
- [ ] `create.blade.php` - Form tambah berkas
  - [ ] Field Nama Berkas (text)
  - [ ] Dropdown Nama Bidang (pencipta_arsip)
  - [ ] Field Nomor Berkas (text)
  - [ ] Dropdown Kode Klasifikasi (instrument_klasifikasi)
    - [ ] Auto-fill: Hak Akses, Retensi Aktif/Inaktif, Ket. JRA
  - [ ] Textarea Uraian Informasi
  - [ ] Field Kurun Waktu (text)
  - [ ] Field Tahun Closed File (year picker)
  - [ ] Field Jumlah Arsip (number, default 0)
  - [ ] Field Tingkat Perkembangan (text/dropdown)
  - [ ] Field Hak Akses (text, editable)
  - [ ] Field Retensi Aktif (number, editable)
  - [ ] Field Retensi Inaktif (number, editable)
  - [ ] Field Ket. JRA (text, editable)
  - [ ] Dropdown Kategori Arsip (Vital, Umum, Terjaga, Berguna)
  - [ ] Textarea Keterangan
  - [ ] Dropdown Status Berkas (Open, Closed, Dipindahkan, Dimusnahkan)
  - [ ] Date Waktu Pemindahan (conditional)
  - [ ] Field Tujuan UK (conditional)
  - [ ] Date Waktu Penilaian
  - [ ] Cascading Dropdown Penyimpanan:
    - [ ] Pilih Gudang → load Rak
    - [ ] Pilih Rak → load Subrak
    - [ ] Pilih Subrak
  - [ ] Field Alih Media (text/dropdown)
- [ ] `edit.blade.php` - Form edit (sama dengan create)
- [ ] JavaScript untuk:
  - [ ] Auto-fill dari instrument klasifikasi
  - [ ] Cascading dropdown penyimpanan
  - [ ] Conditional fields

### 4.5 Views - Detail
- [ ] `show.blade.php` - Detail berkas
  - [ ] Tampilkan semua informasi berkas
  - [ ] Card/section untuk info utama
  - [ ] Tabel list arsip dalam berkas ini
    - [ ] Link ke detail arsip
    - [ ] Tombol tambah arsip baru
  - [ ] Tombol: Edit, Kembali, Print

### 4.6 Features
- [ ] CRUD operations dengan validation
- [ ] Server-side DataTables
- [ ] Auto-increment jumlah_arsip saat arsip ditambah
- [ ] Export Excel/PDF
- [ ] Soft delete (opsional)

---

## 📄 PHASE 5: Transaksi Isi Berkas (Arsip)

### 5.1 Migration & Model
- [ ] Buat migration `create_arsip_table`
  - [ ] Semua field sesuai `database-design.md`
  - [ ] Foreign keys ke: berkas, pencipta_arsip, jenis_naskah_dinas, subrak, users
- [ ] Buat model `Arsip`
- [ ] Setup relasi:
  - [ ] `belongsTo` Berkas
  - [ ] `belongsTo` PenciptaArsip
  - [ ] `belongsTo` JenisNaskahDinas
  - [ ] `belongsTo` Subrak
  - [ ] `belongsTo` User (created_by)
  - [ ] `hasMany` PeminjamanArsip

### 5.2 Storage Setup
- [ ] Buat symbolic link storage
  ```bash
  php artisan storage:link
  ```
- [ ] Buat folder structure:
  ```
  storage/app/public/arsip/
    ├── 2018/
    ├── 2019/
    └── ...
  ```

### 5.3 Controller & Routes
- [ ] Buat `ArsipController` (resource)
- [ ] Setup routes:
  ```php
  Route::resource('arsip', ArsipController::class);
  Route::get('arsip-data', [ArsipController::class, 'data']);
  Route::get('arsip/{id}/download', [ArsipController::class, 'download']);
  ```

### 5.4 Views - Index
- [ ] `index.blade.php` - List dengan DataTables
  - [ ] Kolom:
    - [ ] Nomor Arsip
    - [ ] Jenis Naskah
    - [ ] Nama Berkas
    - [ ] Nama Bidang
    - [ ] Tanggal Dokumen
    - [ ] Media Arsip
    - [ ] Status Peminjaman
    - [ ] Status Alih Media
    - [ ] Aksi (View, Edit, Delete, Download)
  - [ ] Filter:
    - [ ] Tahun Dokumen
    - [ ] Jenis Naskah Dinas
    - [ ] Pencipta Arsip
    - [ ] Media Arsip
    - [ ] Status Peminjaman
    - [ ] Status Alih Media
  - [ ] Search global
  - [ ] Tombol: Tambah Arsip, Export Excel/PDF

### 5.5 Views - Create/Edit Form
- [ ] `create.blade.php` - Form tambah arsip
  - [ ] Dropdown/Search Berkas (Select2)
    - [ ] Auto-fill: Nomor Berkas, Nama Berkas
  - [ ] Dropdown Nama Bidang (pencipta_arsip)
  - [ ] Field Nomor Arsip (text)
  - [ ] Dropdown Jenis Naskah Dinas
  - [ ] Textarea Uraian Informasi Arsip
  - [ ] Date Tanggal Dokumen
  - [ ] Field Tahun (auto-fill dari tanggal, editable)
  - [ ] Field Tingkat Perkembangan (Asli/Copy)
  - [ ] Field Jumlah (number)
  - [ ] Field Media Arsip (Kertas/Video/Digital)
  - [ ] Textarea Keterangan
  - [ ] Dropdown Status Alih Media (Belum/Proses/Sudah)
  - [ ] Dropdown Status Peminjaman (Tersedia/Dipinjam/Hilang)
  - [ ] Dropdown Status Pemberkasan (Belum Memberkas/Sudah Memberkas)
  - [ ] Cascading Dropdown Lokasi Penyimpanan (Gudang → Rak → Subrak)
  - [ ] Upload File PDF:
    - [ ] File input
    - [ ] Preview (jika edit)
    - [ ] Max size validation
  - [ ] Field URL GDrive (text)
- [ ] `edit.blade.php` - Form edit (sama dengan create)
- [ ] JavaScript untuk:
  - [ ] Select2 untuk berkas
  - [ ] Auto-fill dari berkas
  - [ ] Auto-fill tahun dari tanggal
  - [ ] Cascading dropdown
  - [ ] File upload preview

### 5.6 Views - Detail
- [ ] `show.blade.php` - Detail arsip
  - [ ] Tampilkan semua informasi arsip
  - [ ] Info berkas induk (link ke detail berkas)
  - [ ] Preview file (jika PDF)
  - [ ] Tombol:
    - [ ] Download File (jika ada file_path)
    - [ ] Buka GDrive (jika ada file_url)
    - [ ] Pinjam Arsip
    - [ ] Edit
    - [ ] Kembali
    - [ ] Print
  - [ ] History peminjaman (jika ada)

### 5.7 Features
- [ ] CRUD operations dengan validation
- [ ] Server-side DataTables
- [ ] File upload dengan validation:
  - [ ] Max size: 10MB
  - [ ] Allowed types: PDF, JPG, PNG
  - [ ] Rename file: `{tahun}_{nomor_arsip}_{timestamp}.pdf`
- [ ] File download dengan authorization
- [ ] Auto-increment jumlah_arsip di tabel berkas
- [ ] Export Excel/PDF
- [ ] Soft delete (opsional)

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

## 🛡️ PHASE 9: Security, Validation & Logging

### 9.1 Middleware & Authorization

#### Role Middleware
- [ ] Buat `app/Http/Middleware/Ens
