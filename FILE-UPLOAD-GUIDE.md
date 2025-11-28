# Panduan Fitur Upload File Arsip

## Fitur Baru yang Ditambahkan

Sistem Q-SOFT Pengarsipan sekarang sudah dilengkapi dengan fitur upload file dokumen untuk arsip. Anda dapat mengupload file fisik dokumen (PDF, Office documents, gambar) langsung ke server.

## Cara Menggunakan

### 1. Upload File Saat Membuat Arsip Baru

1. Buka menu **Transaksi > Isi Berkas (Arsip)**
2. Klik tombol **Tambah Arsip**
3. Isi form data arsip
4. Di bagian **Detail Arsip**, klik tombol **Choose File** pada field **Upload File Dokumen**
5. Pilih file yang ingin diupload (max 10MB)
6. File yang dipilih akan ditampilkan dengan nama dan ukurannya
7. Klik **Simpan** untuk menyimpan arsip beserta filenya

### 2. Upload File Saat Edit Arsip

1. Buka detail arsip atau list arsip
2. Klik tombol **Edit** pada arsip yang ingin diupdate
3. Jika arsip sudah memiliki file, akan ditampilkan informasi file saat ini
4. Untuk mengganti file, pilih file baru pada field **Upload File Dokumen**
5. File lama akan otomatis dihapus dan diganti dengan file baru
6. Klik **Update** untuk menyimpan perubahan

### 3. Download File Arsip

1. Buka detail arsip
2. Di bagian **Detail Arsip**, akan ditampilkan informasi file yang diupload
3. Klik tombol **Download** untuk mengunduh file
4. File akan terdownload ke komputer Anda

### 4. Preview File Arsip

1. Buka detail arsip
2. Jika file adalah PDF atau gambar, akan ada tombol **Preview**
3. Klik tombol **Preview** untuk melihat file di browser
4. Untuk gambar, thumbnail preview akan langsung ditampilkan di halaman detail

## Jenis File yang Didukung

- **Dokumen:** PDF, DOC, DOCX, XLS, XLSX
- **Gambar:** JPG, JPEG, PNG, GIF

## Batasan

- Ukuran file maksimal: **10MB**
- File disimpan di: `storage/app/public/arsip/{tahun}/{bulan}/`
- File diberi nama unik otomatis untuk keamanan

## Organisasi File

File yang diupload akan diorganisir secara otomatis berdasarkan tanggal upload:

```
storage/app/public/arsip/
├── 2024/
│   ├── 11/
│   │   ├── 1732512345_a1b2c3.pdf
│   │   └── 1732598745_d4e5f6.docx
│   └── 12/
└── 2025/
```

## Keamanan

- Semua file upload memerlukan autentikasi
- File diberi nama unik untuk mencegah overwrite
- Validasi tipe file dan ukuran dilakukan di server
- File lama otomatis dihapus saat diganti atau arsip dihapus

## Troubleshooting

### File tidak bisa diupload
- Pastikan ukuran file tidak melebihi 10MB
- Pastikan tipe file sesuai dengan yang didukung
- Pastikan koneksi internet stabil

### File tidak muncul setelah upload
- Refresh halaman browser
- Cek apakah ada pesan error
- Hubungi administrator jika masalah berlanjut

### Preview tidak berfungsi
- Preview hanya tersedia untuk file PDF dan gambar
- Pastikan browser mendukung preview PDF
- Coba download file jika preview tidak berfungsi

## Catatan Teknis

- Storage symlink sudah dibuat: `public/storage -> storage/app/public`
- File service: `App\Services\FileUploadService`
- Controller methods: `store()`, `update()`, `destroy()`, `download()`, `preview()`
- Routes: `arsip.download`, `arsip.preview`

## Update TODO.md

Fitur ini melengkapi **Phase 5.7: File Upload Feature** yang merupakan enhancement dari Phase 5 (Transaksi Isi Berkas/Arsip).

Silakan update TODO.md dengan menambahkan:

```markdown
### 5.7 File Upload Feature ✅ COMPLETED
- [x] FileUploadService untuk handle upload/delete
- [x] Form upload di create & edit arsip
- [x] Validasi file type & size (max 10MB)
- [x] Download & preview functionality
- [x] Auto-delete file lama saat replace/delete
- [x] File organization by year/month
- [x] Error handling & user feedback
```
