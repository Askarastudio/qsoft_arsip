# 🚀 Setup Instructions - Q-SOFT Pengarsipan Setwan

## Prerequisites

Pastikan sistem Anda sudah terinstall:
- ✅ PHP 8.1+ (Terdeteksi: PHP 8.1.10)
- ✅ Composer
- ✅ MySQL 8.0+
- ✅ Node.js & NPM (untuk compile assets)
- ✅ Git

---

## 📦 Step 1: Database Setup

### 1.1 Buat Database MySQL

Buka MySQL client (phpMyAdmin, MySQL Workbench, atau command line):

```sql
CREATE DATABASE qsoft_arsip_setwan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau via command line:
```bash
mysql -u root -p
CREATE DATABASE qsoft_arsip_setwan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 1.2 Konfigurasi File .env

Edit file `.env` di root project dan update konfigurasi database:

```env
APP_NAME="Q-SOFT Pengarsipan Setwan"
APP_ENV=local
APP_KEY=base64:xxxxx (sudah di-generate otomatis)
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=qsoft_arsip_setwan
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="${APP_NAME}"
VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

**Penting:** Pastikan `DB_PASSWORD=` kosong (tanpa password) sesuai konfigurasi Anda.

### 1.3 Test Koneksi Database

```bash
php artisan migrate:status
```

Jika berhasil, akan muncul list migrations (meskipun belum ada yang dijalankan).

---

## 📝 Step 2: Install Dependencies

### 2.1 Install PHP Dependencies

```bash
composer install
```

### 2.2 Install Node Dependencies

```bash
npm install
```

### 2.3 Build Assets

```bash
npm run dev
```

Atau untuk production:
```bash
npm run build
```

---

## 🔐 Step 3: Setup Authentication (Laravel Breeze)

### 3.1 Install Laravel Breeze

```bash
composer require laravel/breeze --dev
```

### 3.2 Install Breeze dengan Blade

```bash
php artisan breeze:install blade
```

Pilih opsi:
- Testing framework: PHPUnit (default)
- Dark mode: yes (opsional)

### 3.3 Install Dependencies & Build

```bash
npm install
npm run dev
```

### 3.4 Modifikasi Migration Users

Edit file `database/migrations/xxxx_xx_xx_xxxxxx_create_users_table.php`:

```php
public function up(): void
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('username', 100)->unique(); // TAMBAHKAN INI
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->enum('role', ['admin', 'petugas', 'viewer'])->default('viewer'); // TAMBAHKAN INI
        $table->rememberToken();
        $table->timestamps();
        
        // TAMBAHKAN INDEX
        $table->index('role');
        $table->index('username');
    });
}
```

### 3.5 Run Migration

```bash
php artisan migrate
```

---

## 👤 Step 4: Create Admin User

### 4.1 Buat Seeder untuk Admin

Buat file `database/seeders/AdminUserSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@qsoft.com',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Petugas Arsip',
            'email' => 'petugas@qsoft.com',
            'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Viewer',
            'email' => 'viewer@qsoft.com',
            'username' => 'viewer',
            'password' => Hash::make('viewer123'),
            'role' => 'viewer',
            'email_verified_at' => now(),
        ]);
    }
}
```

### 4.2 Update DatabaseSeeder

Edit `database/seeders/DatabaseSeeder.php`:

```php
public function run(): void
{
    $this->call([
        AdminUserSeeder::class,
    ]);
}
```

### 4.3 Run Seeder

```bash
php artisan db:seed
```

---

## 🎨 Step 5: Download Mazer Template

### 5.1 Download Template

Download Mazer Admin Template dari:
- GitHub: https://github.com/zuramai/mazer
- Atau: https://zuramai.github.io/mazer/

### 5.2 Extract Template

Extract file ZIP dan copy folder berikut ke project:

```
mazer/dist/assets/  →  public/mazer/
```

Struktur folder:
```
public/
└── mazer/
    ├── compiled/
    │   ├── css/
    │   └── js/
    ├── extensions/
    ├── static/
    └── ...
```

---

## 🔧 Step 6: Storage Setup

### 6.1 Create Storage Link

```bash
php artisan storage:link
```

### 6.2 Create Arsip Folder

```bash
mkdir storage/app/public/arsip
```

Atau buat manual folder:
```
storage/
└── app/
    └── public/
        └── arsip/
            ├── 2018/
            ├── 2019/
            ├── 2020/
            └── ...
```

---

## 🚀 Step 7: Run Development Server

### 7.1 Start Laravel Server

```bash
php artisan serve
```

Server akan berjalan di: http://localhost:8000

### 7.2 Start Vite Dev Server (Terminal baru)

```bash
npm run dev
```

---

## 🧪 Step 8: Test Installation

### 8.1 Akses Aplikasi

Buka browser dan akses: http://localhost:8000

### 8.2 Login

Gunakan kredensial berikut:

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

## 📚 Step 9: Install Additional Packages (Nanti)

Packages yang akan diinstall di fase selanjutnya:

### DataTables
```bash
composer require yajra/laravel-datatables-oracle
```

### Export Excel
```bash
composer require maatwebsite/excel
```

### Export PDF
```bash
composer require barryvdh/laravel-dompdf
```

### Export Word
```bash
composer require phpoffice/phpword
```

### Select2 (via NPM)
```bash
npm install select2
```

---

## 🔍 Troubleshooting

### Error: SQLSTATE[HY000] [1045] Access denied

**Solusi:**
- Pastikan MySQL service berjalan
- Cek username dan password di `.env`
- Test koneksi: `mysql -u root -p`

### Error: Class 'PDO' not found

**Solusi:**
- Enable extension `php_pdo_mysql` di `php.ini`
- Restart web server

### Error: Permission denied (storage)

**Solusi:**
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Error: Vite manifest not found

**Solusi:**
```bash
npm install
npm run build
```

---

## 📖 Next Steps

Setelah setup selesai, lanjutkan ke:

1. ✅ **PHASE 1**: Integrasi Mazer Template
2. ✅ **PHASE 2**: Design Login & Dashboard
3. ✅ **PHASE 3**: Implementasi Master Data
4. ✅ **PHASE 4-10**: Sesuai TODO.md

Lihat file `TODO.md` untuk checklist lengkap.

---

## 📞 Support

Jika ada kendala, dokumentasikan error message dan screenshot untuk troubleshooting.

---

**Happy Coding! 🚀**

*Last Updated: 2024*
