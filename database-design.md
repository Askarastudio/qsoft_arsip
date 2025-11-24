# 📊 Database Design - Q-SOFT Pengarsipan Setwan

## Gambaran Umum Database

Database untuk sistem pengarsipan Sekretariat DPRD Provinsi DKI Jakarta yang mengelola arsip fisik dan digital.

**Database Name:** `qsoft_arsip_setwan`  
**DBMS:** MySQL 8.0+  
**Charset:** utf8mb4_unicode_ci

---

## 📋 Daftar Tabel

### 1. Tabel Autentikasi & User Management

#### `users`
Tabel untuk manajemen user dan autentikasi sistem.

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas', 'viewer') DEFAULT 'viewer',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_role (role),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Deskripsi Field:**
- `id`: Primary key
- `name`: Nama lengkap user
- `email`: Email untuk login dan notifikasi
- `username`: Username untuk login
- `password`: Password terenkripsi (bcrypt)
- `role`: Hak akses user
  - `admin`: Akses penuh (kelola user, master, transaksi, laporan)
  - `petugas`: Kelola berkas, arsip, peminjaman
  - `viewer`: Hanya melihat data sesuai hak akses

---

### 2. Master Data Tables

#### `instrument_klasifikasi`
Master data klasifikasi arsip berdasarkan instrumen kearsipan.

```sql
CREATE TABLE instrument_klasifikasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    urusan VARCHAR(255) NOT NULL COMMENT 'Contoh: Kearsipan, Kepegawaian',
    kode_klasifikasi VARCHAR(50) NOT NULL UNIQUE COMMENT 'Contoh: KA.02.04',
    hak_akses VARCHAR(50) NOT NULL COMMENT 'Terbatas, Umum, Rahasia',
    retensi_aktif INT NOT NULL COMMENT 'Tahun retensi aktif',
    retensi_inaktif INT NOT NULL COMMENT 'Tahun retensi inaktif',
    keterangan_akhir VARCHAR(100) NOT NULL COMMENT 'Permanen, Musnah',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_kode (kode_klasifikasi),
    INDEX idx_urusan (urusan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Contoh Data:**
```
Urusan: Kearsipan
Kode: KA.02.04
Hak Akses: Terbatas
Retensi Aktif: 5 tahun
Retensi Inaktif: 10 tahun
Keterangan Akhir: Permanen
```

---

#### `jenis_naskah_dinas`
Master jenis dokumen/naskah dinas.

```sql
CREATE TABLE jenis_naskah_dinas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(100) NOT NULL UNIQUE COMMENT 'Surat, Nota Dinas, SPK, dll',
    deskripsi TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_nama (nama_jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Data Awal (Seeder):**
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

---

#### `gudang`
Master lokasi gudang penyimpanan arsip.

```sql
CREATE TABLE gudang (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_gudang VARCHAR(255) NOT NULL COMMENT 'Office Lantai 8, Gudang Arsip Utama',
    lokasi VARCHAR(255) NULL COMMENT 'Alamat/lokasi detail',
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_nama (nama_gudang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

#### `rak`
Master rak penyimpanan dalam gudang.

```sql
CREATE TABLE rak (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    gudang_id BIGINT UNSIGNED NOT NULL,
    nama_rak VARCHAR(100) NOT NULL COMMENT 'Rak A, Rak B1',
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (gudang_id) REFERENCES gudang(id) ON DELETE CASCADE,
    INDEX idx_gudang (gudang_id),
    INDEX idx_nama (nama_rak)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

#### `subrak`
Master subrak/boks dalam rak.

```sql
CREATE TABLE subrak (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rak_id BIGINT UNSIGNED NOT NULL,
    nama_subrak VARCHAR(100) NOT NULL COMMENT 'Subrak 1, Boks No. 1',
    kode_label VARCHAR(50) NULL COMMENT 'Label fisik pada boks',
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (rak_id) REFERENCES rak(id) ON DELETE CASCADE,
    INDEX idx_rak (rak_id),
    INDEX idx_nama (nama_subrak),
    INDEX idx_label (kode_label)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Hierarki Penyimpanan:**
```
Gudang (Office Lantai 8)
  └── Rak (Rak A)
      └── Subrak (Subrak 1, Boks No. 1)
```

---

#### `pencipta_arsip`
Master bagian/unit yang menciptakan arsip.

```sql
CREATE TABLE pencipta_arsip (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_bagian VARCHAR(255) NOT NULL COMMENT 'Bagian Umum, Bagian Humas, dll',
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_nama (nama_bagian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Contoh Data:**
- Bagian Umum
- Bagian Humas
- Bagian Persidangan
- Bagian Keuangan
- Bagian Kepegawaian

---

### 3. Transaksi Tables

#### `berkas`
Tabel utama untuk daftar berkas (file induk/closed file).

```sql
CREATE TABLE berkas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_berkas VARCHAR(500) NOT NULL COMMENT '(2018) Penyusutan Arsip Sekretariat DPRD',
    pencipta_arsip_id BIGINT UNSIGNED NOT NULL COMMENT 'FK ke pencipta_arsip (Nama Bidang)',
    nomor_berkas VARCHAR(100) NOT NULL COMMENT '(2018) 1 - Vital',
    instrument_id BIGINT UNSIGNED NOT NULL COMMENT 'FK ke instrument_klasifikasi',
    uraian_informasi TEXT NOT NULL COMMENT 'Deskripsi isi berkas',
    kurun_waktu VARCHAR(50) NULL COMMENT '2018-2022 atau 2018',
    tahun_closed_file YEAR NULL COMMENT 'Tahun penutupan berkas',
    jumlah_arsip INT DEFAULT 0 COMMENT 'Jumlah dokumen dalam berkas',
    tingkat_perkembangan VARCHAR(50) NULL COMMENT 'Asli, Copy, dll',
    hak_akses VARCHAR(50) NULL COMMENT 'Redundansi dari instrument untuk fleksibilitas',
    retensi_aktif INT NULL COMMENT 'Tahun retensi aktif',
    retensi_inaktif INT NULL COMMENT 'Tahun retensi inaktif',
    ket_jra VARCHAR(100) NULL COMMENT 'Permanen, Musnah',
    kategori_arsip VARCHAR(50) NULL COMMENT 'Vital, Umum, Terjaga, Berguna',
    keterangan TEXT NULL,
    status_berkas ENUM('Open', 'Closed', 'Dipindahkan', 'Dimusnahkan') DEFAULT 'Open',
    waktu_pemindahan DATE NULL COMMENT 'Tanggal pemindahan ke unit kearsipan',
    tujuan_uk VARCHAR(255) NULL COMMENT 'UK I OPD, UK II, dll',
    waktu_penilaian DATE NULL COMMENT 'Tanggal penilaian arsip',
    subrak_id BIGINT UNSIGNED NULL COMMENT 'FK ke subrak (Lokasi penyimpanan fisik)',
    alih_media VARCHAR(100) NULL COMMENT 'Digital, Belum, Proses',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (pencipta_arsip_id) REFERENCES pencipta_arsip(id) ON DELETE RESTRICT,
    FOREIGN KEY (instrument_id) REFERENCES instrument_klasifikasi(id) ON DELETE RESTRICT,
    FOREIGN KEY (subrak_id) REFERENCES subrak(id) ON DELETE SET NULL,
    INDEX idx_nomor (nomor_berkas),
    INDEX idx_tahun (tahun_closed_file),
    INDEX idx_kategori (kategori_arsip),
    INDEX idx_status (status_berkas),
    INDEX idx_pencipta (pencipta_arsip_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Contoh Data:**
```
Nama Berkas: (2018) Penyusutan Arsip Sekretariat DPRD Provinsi DKI Jakarta
Nomor Berkas: (2018) 1 - Vital
Kode Klasifikasi: KA.02.04
Kategori Arsip: Vital
Status Berkas: Closed
Tahun Closed File: 2022
Jumlah Arsip: 18
```

---

#### `arsip`
Tabel detail isi berkas (dokumen per item).

```sql
CREATE TABLE arsip (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    berkas_id BIGINT UNSIGNED NOT NULL COMMENT 'FK ke berkas',
    nomor_berkas VARCHAR(100) NULL COMMENT 'Redundansi untuk kemudahan',
    pencipta_arsip_id BIGINT UNSIGNED NOT NULL COMMENT 'FK ke pencipta_arsip',
    nama_berkas VARCHAR(500) NULL COMMENT 'Redundansi dari berkas',
    nomor_arsip VARCHAR(100) NOT NULL COMMENT 'e-0148/KA.02.04',
    jenis_naskah_id BIGINT UNSIGNED NOT NULL COMMENT 'FK ke jenis_naskah_dinas',
    uraian_informasi TEXT NOT NULL COMMENT 'Deskripsi dokumen',
    tanggal_dokumen DATE NOT NULL COMMENT 'Tanggal dokumen dibuat',
    tahun_dokumen YEAR NOT NULL COMMENT 'Tahun dokumen',
    tingkat_perkembangan VARCHAR(50) NULL COMMENT 'Asli, Copy',
    jumlah INT DEFAULT 1 COMMENT 'Jumlah halaman/item',
    media_arsip VARCHAR(50) NULL COMMENT 'Kertas, Video, Digital, dll',
    keterangan TEXT NULL,
    status_alih_media ENUM('Belum', 'Proses', 'Sudah') DEFAULT 'Belum',
    status_peminjaman ENUM('Tersedia', 'Dipinjam', 'Hilang') DEFAULT 'Tersedia',
    status_pemberkasan ENUM('Belum Memberkas', 'Sudah Memberkas') DEFAULT 'Belum Memberkas',
    subrak_id BIGINT UNSIGNED NULL COMMENT 'FK ke subrak (Lokasi penyimpanan)',
    file_path VARCHAR(500) NULL COMMENT 'Path file lokal (storage/app/public/arsip/...)',
    file_url VARCHAR(500) NULL COMMENT 'Link Google Drive atau URL eksternal',
    created_by BIGINT UNSIGNED NULL COMMENT 'FK ke users',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (berkas_id) REFERENCES berkas(id) ON DELETE CASCADE,
    FOREIGN KEY (pencipta_arsip_id) REFERENCES pencipta_arsip(id) ON DELETE RESTRICT,
    FOREIGN KEY (jenis_naskah_id) REFERENCES jenis_naskah_dinas(id) ON DELETE RESTRICT,
    FOREIGN KEY (subrak_id) REFERENCES subrak(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_berkas (berkas_id),
    INDEX idx_nomor (nomor_arsip),
    INDEX idx_tanggal (tanggal_dokumen),
    INDEX idx_tahun (tahun_dokumen),
    INDEX idx_jenis (jenis_naskah_id),
    INDEX idx_status_pinjam (status_peminjaman),
    INDEX idx_pencipta (pencipta_arsip_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Contoh Data:**
```
Nomor Arsip: e-0148/KA.02.04
Jenis Naskah: Surat
Tanggal: 2018-03-15
Media Arsip: Kertas
Status Peminjaman: Tersedia
File: storage/app/public/arsip/2018/03/dokumen.pdf
```

---

#### `peminjaman_arsip`
Tabel tracking peminjaman arsip.

```sql
CREATE TABLE peminjaman_arsip (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    arsip_id BIGINT UNSIGNED NOT NULL COMMENT 'FK ke arsip',
    peminjam_nama VARCHAR(255) NOT NULL COMMENT 'Nama peminjam',
    peminjam_unit VARCHAR(255) NOT NULL COMMENT 'Unit/OPD peminjam',
    tanggal_pinjam DATE NOT NULL COMMENT 'Tanggal peminjaman',
    tanggal_kembali DATE NULL COMMENT 'Tanggal pengembalian (NULL jika belum kembali)',
    status ENUM('Dipinjam', 'Dikembalikan', 'Hilang') DEFAULT 'Dipinjam',
    keterangan TEXT NULL,
    created_by BIGINT UNSIGNED NULL COMMENT 'FK ke users (petugas yang mencatat)',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (arsip_id) REFERENCES arsip(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_arsip (arsip_id),
    INDEX idx_status (status),
    INDEX idx_tanggal_pinjam (tanggal_pinjam),
    INDEX idx_peminjam (peminjam_nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

#### `log_aktivitas`
Tabel logging aktivitas user (opsional tapi disarankan).

```sql
CREATE TABLE log_aktivitas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL COMMENT 'FK ke users',
    aksi VARCHAR(100) NOT NULL COMMENT 'CREATE_BERKAS, UPDATE_ARSIP, EXPORT_REPORT, dll',
    keterangan TEXT NULL COMMENT 'Detail aktivitas',
    ip_address VARCHAR(45) NULL COMMENT 'IP address user',
    user_agent TEXT NULL COMMENT 'Browser/device info',
    created_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_aksi (aksi),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 🔗 Relasi Antar Tabel

### Diagram Relasi

```
users (1) ----< (N) log_aktivitas
users (1) ----< (N) arsip (created_by)
users (1) ----< (N) peminjaman_arsip (created_by)

instrument_klasifikasi (1) ----< (N) berkas
jenis_naskah_dinas (1) ----< (N) arsip
pencipta_arsip (1) ----< (N) berkas
pencipta_arsip (1) ----< (N) arsip

gudang (1) ----< (N) rak
rak (1) ----< (N) subrak
subrak (1) ----< (N) berkas (lokasi penyimpanan)
subrak (1) ----< (N) arsip (lokasi penyimpanan)

berkas (1) ----< (N) arsip
arsip (1) ----< (N) peminjaman_arsip
```

### Penjelasan Relasi

1. **Hierarki Penyimpanan (Cascade)**
   - `gudang` → `rak` → `subrak`
   - Jika gudang dihapus, semua rak dan subrak ikut terhapus

2. **Berkas & Arsip (Parent-Child)**
   - Satu `berkas` memiliki banyak `arsip`
   - Jika berkas dihapus, semua arsip di dalamnya ikut terhapus (CASCADE)

3. **Master Data (Reference)**
   - `instrument_klasifikasi`, `jenis_naskah_dinas`, `pencipta_arsip` tidak boleh dihapus jika masih digunakan (RESTRICT)

4. **Peminjaman (Tracking)**
   - Satu `arsip` bisa dipinjam berkali-kali (history)
   - Status peminjaman di tabel `arsip` di-update otomatis

---

## 📊 Indeks & Optimasi

### Indeks yang Dibuat

1. **Primary Keys**: Semua tabel menggunakan `id` sebagai PK
2. **Foreign Keys**: Semua relasi memiliki FK constraint
3. **Search Indexes**: 
   - Kode klasifikasi
   - Nomor berkas/arsip
   - Tanggal dokumen
   - Status (berkas, peminjaman, alih media)
4. **Filter Indexes**:
   - Tahun (closed file, dokumen)
   - Kategori arsip
   - Role user

### Optimasi Query

1. **Eager Loading**: Gunakan `with()` untuk relasi
2. **Pagination**: Semua list menggunakan pagination
3. **Server-side DataTables**: Untuk performa tabel besar
4. **Soft Deletes**: Opsional untuk data penting

---

## 🔒 Constraint & Validasi

### Database Level

1. **UNIQUE Constraints**:
   - `users.email`
   - `users.username`
   - `instrument_klasifikasi.kode_klasifikasi`
   - `jenis_naskah_dinas.nama_jenis`

2. **NOT NULL Constraints**:
   - Field wajib diisi sesuai requirement

3. **ENUM Constraints**:
   - `users.role`: admin, petugas, viewer
   - `berkas.status_berkas`: Open, Closed, Dipindahkan, Dimusnahkan
   - `arsip.status_alih_media`: Belum, Proses, Sudah
   - `arsip.status_peminjaman`: Tersedia, Dipinjam, Hilang
   - `arsip.status_pemberkasan`: Belum Memberkas, Sudah Memberkas
   - `peminjaman_arsip.status`: Dipinjam, Dikembalikan, Hilang

### Application Level (Laravel Validation)

1. **Unique Validation**:
   - Nomor berkas per tahun
   - Nomor arsip per berkas

2. **Required Fields**:
   - Sesuai business logic

3. **Date Validation**:
   - Tanggal kembali >= tanggal pinjam
   - Tahun closed file >= tahun dokumen

---

## 📈 Estimasi Kapasitas

### Asumsi Data

- **Users**: ~50 user
- **Berkas**: ~10,000 berkas
- **Arsip**: ~100,000 dokumen (rata-rata 10 dokumen per berkas)
- **Peminjaman**: ~5,000 transaksi per tahun
- **Log Aktivitas**: ~50,000 log per tahun

### Storage Estimation

- **Database**: ~500 MB - 1 GB
- **File Storage**: Tergantung upload (estimasi 10-50 GB untuk PDF)

---

## 🚀 Migration Order

Urutan pembuatan migration (penting untuk foreign key):

1. `users` (sudah ada dari Laravel)
2. `instrument_klasifikasi`
3. `jenis_naskah_dinas`
4. `pencipta_arsip`
5. `gudang`
6. `rak`
7. `subrak`
8. `berkas`
9. `arsip`
10. `peminjaman_arsip`
11. `log_aktivitas`

---

## 📝 Catatan Implementasi

### File Upload Strategy

**Opsi 1: Local Storage (Recommended untuk awal)**
```
storage/app/public/arsip/
  ├── 2018/
  │   ├── 01/
  │   │   └── dokumen_001.pdf
  │   └── 02/
  └── 2019/
```

**Opsi 2: Google Drive**
- Simpan hanya URL di field `file_url`
- Tidak perlu storage lokal

**Opsi 3: Hybrid**
- File penting: local storage
- File besar: Google Drive

### Backup Strategy

1. **Daily Backup**: Database dump
2. **Weekly Backup**: Full backup (DB + files)
3. **Monthly Archive**: Long-term storage

### Security Considerations

1. **Hak Akses File**: Sesuai role user
2. **Encryption**: Password di-hash dengan bcrypt
3. **SQL Injection**: Gunakan Eloquent ORM
4. **XSS Protection**: Escape output di Blade
5. **CSRF Protection**: Token di semua form

---

**Dokumen ini akan di-update seiring perkembangan project.**

*Last Updated: 2024*
