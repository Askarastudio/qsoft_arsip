# 📁 Q-SOFT Pengarsipan Setwan

**Sistem Pengarsipan Sekretariat DPRD Provinsi DKI Jakarta**

![Laravel](https://img.shields.io/badge/Laravel-10.x-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange?style=flat-square&logo=mysql)
![License](https://img.shields.io/badge/License-Proprietary-green?style=flat-square)

---

## 📋 Deskripsi

Q-SOFT Pengarsipan Setwan adalah sistem informasi manajemen arsip yang dirancang khusus untuk mengelola arsip fisik dan digital di Sekretariat DPRD Provinsi DKI Jakarta. Sistem ini membantu dalam:

- ✅ Pengelolaan daftar berkas (file induk)
- ✅ Pencatatan isi berkas (arsip per dokumen)
- ✅ Manajemen lokasi penyimpanan (gudang → rak → subrak)
- ✅ Tracking peminjaman arsip
- ✅ Perhitungan retensi dan JRA
- ✅ Pelaporan lengkap dengan export Excel, PDF, Word

---

## 🎯 Fitur Utama

### 1. Master Data Management
- **Instrument Klasifikasi**: Kode klasifikasi, retensi, hak akses
- **Jenis Naskah Dinas**: Surat, Nota Dinas, SPK, Video, dll
- **Lokasi Penyimpanan**: Hierarki Gudang → Rak → Subrak
- **Pencipta Arsip**: Bagian/unit di Sekretariat DPRD

### 2. Transaksi
- **Daftar Berkas**: Manajemen file induk (closed/open file)
- **Isi Berkas**: Detail arsip per dokumen dengan upload file
- **Peminjaman Arsip**: Tracking peminjaman dan pengembalian

### 3. Reporting
- Laporan Daftar Berkas
- Laporan Isi Berkas/Arsip
- Laporan Retensi & JRA
- Laporan Peminjaman
- Export: Excel, PDF, Word

### 4. User Management
- **Role-based Access Control**:
  - Admin: Full access
  - Petugas: Master data + Transaksi
  - Viewer: Read only

### 5. UI/UX
- Animated login page dengan powerful colors
- Dashboard dengan statistik dan grafik
- DataTables dengan server-side processing
- Responsive design (Mazer Admin Template)

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 10.x
- **Language**: PHP 8.1+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Breeze

### Frontend
- **Template**: Mazer Admin Template
- **CSS Framework**: Bootstrap 5
- **JavaScript**: jQuery
- **DataTables**: Yajra DataTables (server-side)
- **Charts**: Chart.js

### Export Libraries
- **Excel**: maatwebsite/excel
- **PDF**: barryvdh/laravel-dompdf
- **Word**: phpoffice/phpword

### Additional Tools
- **Select2**: Advanced select boxes
- **SweetAlert2**: Beautiful alerts
- **Moment.js**: Date manipulation

---

## 📦 Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 8.0 or higher
- Node.js & NPM
- Git

### Quick Start

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd qsoft_pengarsipan_setwan
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**
   
   Edit `.env`:
   ```env
   DB_DATABASE=qsoft_arsip_setwan
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Create database:
   ```sql
   CREATE DATABASE qsoft_arsip_setwan;
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Storage Setup**
   ```bash
   php artisan storage:link
   mkdir storage/app/public/arsip
   ```

7. **Build Assets**
   ```bash
   npm run dev
   ```

8. **Run Development Server**
   ```bash
   php artisan serve
   ```

9. **Access Application**
   
   Open browser: http://localhost:8000

### Default Login Credentials

**Admin:**
- Username: `admin`
- Password: `admin123`

**Petugas:**
- Username: `petugas`
- Password: `petugas123`

**Viewer:**
- Username: `viewer`
- Password: `viewer123`

---

## 📚 Documentation

- **[Setup Instructions](SETUP-INSTRUCTIONS.md)**: Panduan instalasi lengkap
- **[Database Design](database-design.md)**: Dokumentasi struktur database
- **[TODO List](TODO.md)**: Checklist development progress

---

## 🗂️ Project Structure

```
qsoft_pengarsipan_setwan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── Master/
│   │   │   │   ├── InstrumentKlasifikasiController.php
│   │   │   │   ├── JenisNaskahDinasController.php
│   │   │   │   ├── GudangController.php
│   │   │   │   ├── RakController.php
│   │   │   │   ├── SubrakController.php
│   │   │   │   └── PenciptaArsipController.php
│   │   │   ├── Transaksi/
│   │   │   │   ├── BerkasController.php
│   │   │   │   ├── ArsipController.php
│   │   │   │   └── PeminjamanArsipController.php
│   │   │   ├── ReportController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       └── EnsureRole.php
│   └── Models/
│       ├── User.php
│       ├── InstrumentKlasifikasi.php
│       ├── JenisNaskahDinas.php
│       ├── Gudang.php
│       ├── Rak.php
│       ├── Subrak.php
│       ├── PenciptaArsip.php
│       ├── Berkas.php
│       ├── Arsip.php
│       ├── PeminjamanArsip.php
│       └── LogAktivitas.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── mazer/
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   ├── auth.blade.php
│       │   └── partials/
│       ├── auth/
│       ├── dashboard/
│       ├── master/
│       ├── transaksi/
│       └── laporan/
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       └── public/
│           └── arsip/
├── database-design.md
├── TODO.md
├── SETUP-INSTRUCTIONS.md
└── README.md
```

---

## 🔐 Security

- ✅ Password hashing dengan bcrypt
- ✅ CSRF protection pada semua form
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Blade escaping)
- ✅ Role-based access control
- ✅ File upload validation
- ✅ Activity logging

---

## 🚀 Development Roadmap

### Phase 0: Setup ✅
- [x] Laravel installation
- [x] Database design
- [x] Documentation

### Phase 1: Authentication & Template
- [ ] Laravel Breeze integration
- [ ] Mazer template integration
- [ ] User management

### Phase 2: Dashboard
- [ ] Statistics cards
- [ ] Charts
- [ ] Recent activities

### Phase 3: Master Data
- [ ] Instrument Klasifikasi
- [ ] Jenis Naskah Dinas
- [ ] Lokasi Penyimpanan (Gudang, Rak, Subrak)
- [ ] Pencipta Arsip

### Phase 4: Daftar Berkas
- [ ] CRUD operations
- [ ] DataTables integration
- [ ] File management

### Phase 5: Isi Berkas (Arsip)
- [ ] CRUD operations
- [ ] File upload
- [ ] GDrive integration

### Phase 6: Peminjaman
- [ ] Borrowing system
- [ ] Return tracking
- [ ] History

### Phase 7: Reporting
- [ ] Report generation
- [ ] Excel export
- [ ] PDF export
- [ ] Word export

### Phase 8: DataTables
- [ ] Server-side processing
- [ ] Advanced filtering
- [ ] Custom rendering

### Phase 9: Security & Validation
- [ ] Role middleware
- [ ] Form validation
- [ ] Activity logging

### Phase 10: Testing & Deployment
- [ ] Unit testing
- [ ] Integration testing
- [ ] UAT
- [ ] Production deployment

Lihat [TODO.md](TODO.md) untuk detail lengkap.

---

## 📊 Database Schema

### Main Tables
- `users` - User authentication & authorization
- `instrument_klasifikasi` - Classification instruments
- `jenis_naskah_dinas` - Document types
- `gudang` - Warehouses
- `rak` - Shelves
- `subrak` - Sub-shelves/boxes
- `pencipta_arsip` - Archive creators (departments)
- `berkas` - Main files (closed files)
- `arsip` - Archive documents
- `peminjaman_arsip` - Borrowing records
- `log_aktivitas` - Activity logs

### Relationships
```
gudang (1) → (N) rak → (N) subrak
berkas (1) → (N) arsip
arsip (1) → (N) peminjaman_arsip
```

Lihat [database-design.md](database-design.md) untuk detail lengkap.

---

## 🤝 Contributing

Project ini dikembangkan untuk internal Sekretariat DPRD Provinsi DKI Jakarta.

### Development Guidelines
1. Follow PSR-12 coding standards
2. Write meaningful commit messages
3. Create feature branches
4. Test before commit
5. Update documentation

---

## 📝 License

Proprietary - © 2024 Sekretariat DPRD Provinsi DKI Jakarta

All rights reserved. Unauthorized copying, modification, distribution, or use of this software is strictly prohibited.

---

## 👥 Team

**Developer**: [Your Name]  
**Organization**: Sekretariat DPRD Provinsi DKI Jakarta  
**Contact**: [Contact Information]

---

## 📞 Support

Untuk bantuan teknis atau pertanyaan:
- Email: support@qsoft.com
- Phone: [Phone Number]
- Documentation: [Link to docs]

---

## 🔄 Changelog

### Version 1.0.0 (In Development)
- Initial project setup
- Database design
- Documentation

---

## 🙏 Acknowledgments

- Laravel Framework
- Mazer Admin Template
- Yajra DataTables
- All open-source contributors

---

**Built with ❤️ for Sekretariat DPRD Provinsi DKI Jakarta**

*Last Updated: 2024*
