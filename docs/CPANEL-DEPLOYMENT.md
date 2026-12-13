# Panduan Hosting SIPEKMA di cPanel

**Panduan Lengkap Deploy Laravel 11 ke Shared Hosting dengan cPanel**

---

## 📋 Daftar Isi

1. [Persiapan](#1-persiapan)
2. [Persyaratan Server](#2-persyaratan-server)
3. [Persiapan File di Lokal](#3-persiapan-file-di-lokal)
4. [Upload File ke cPanel](#4-upload-file-ke-cpanel)
5. [Konfigurasi Database](#5-konfigurasi-database)
6. [Konfigurasi Environment](#6-konfigurasi-environment)
7. [Setup Composer](#7-setup-composer)
8. [Konfigurasi Public Folder](#8-konfigurasi-public-folder)
9. [Permission & Optimasi](#9-permission--optimasi)
10. [Testing & Verifikasi](#10-testing--verifikasi)
11. [Troubleshooting](#11-troubleshooting)

---

## 1. Persiapan

### Checklist Sebelum Mulai

- [ ] Akses cPanel tersedia
- [ ] PHP versi 8.2 atau lebih tinggi
- [ ] MySQL database tersedia
- [ ] Domain/subdomain sudah disiapkan
- [ ] File manager atau FTP access
- [ ] SSH access (opsional, tapi sangat membantu)

### File yang Perlu Disiapkan

```
sipekma.zip (hasil compress dari project Laravel)
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── vendor/ (opsional, bisa install via composer di server)
├── .env.example
├── artisan
├── composer.json
├── composer.lock
└── package.json
```

---

## 2. Persyaratan Server

### Minimum Requirements cPanel

| Item | Requirement |
|------|-------------|
| **PHP** | 8.2 atau lebih tinggi |
| **MySQL** | 5.7+ atau MariaDB 10.3+ |
| **Disk Space** | Minimal 500 MB |
| **Memory Limit** | Minimal 256 MB (Rekomendasi: 512 MB) |
| **Max Execution Time** | 300 seconds |
| **Composer** | 2.x |

### PHP Extensions yang Diperlukan

Pastikan extensions berikut aktif di cPanel:

```
✅ OpenSSL PHP Extension
✅ PDO PHP Extension
✅ Mbstring PHP Extension
✅ Tokenizer PHP Extension
✅ XML PHP Extension
✅ Ctype PHP Extension
✅ JSON PHP Extension
✅ BCMath PHP Extension
✅ Fileinfo PHP Extension
✅ GD PHP Extension (untuk manipulasi gambar)
✅ ZIP PHP Extension
```

### Cara Cek & Aktifkan PHP Extensions di cPanel

1. Login ke cPanel
2. Cari menu **"Select PHP Version"** atau **"MultiPHP Manager"**
3. Klik **"PHP Extensions"** atau **"Extensions"**
4. Centang semua extensions yang diperlukan di atas
5. Klik **"Save"**

---

## 3. Persiapan File di Lokal

### Step 1: Build Production Assets

Buka terminal di folder project lokal:

```powershell
# Build assets untuk production
npm run build
```

Ini akan mengcompile semua CSS & JS ke folder `public/build/`

### Step 2: Optimize Configuration

```powershell
# Clear semua cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Optimize (opsional untuk testing)
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 3: Update Composer Dependencies (Production)

```powershell
composer install --optimize-autoloader --no-dev
```

⚠️ **Catatan**: `--no-dev` akan exclude package development (testing, debugging) untuk production.

### Step 4: Compress Project

**PENTING**: Jangan include folder berikut saat compress:

- ❌ `node_modules/` (ukuran besar, install ulang di server)
- ❌ `.git/` (tidak diperlukan di production)
- ❌ `tests/` (tidak diperlukan di production)
- ❌ `storage/logs/*.log` (file log lokal)
- ✅ `vendor/` **WAJIB di-include** (kebanyakan shared hosting tidak support composer)

**Cara Compress:**

**Opsi A: Include vendor (RECOMMENDED untuk shared hosting)** ⭐

```powershell
# Compress semua termasuk vendor
Compress-Archive -Path app,bootstrap,config,database,public,resources,routes,storage,vendor,.env.example,artisan,composer.json,composer.lock -DestinationPath sipekma.zip -Force
```

**Kenapa Include Vendor?**
- ✅ Shared hosting sering disable `proc_open` sehingga Composer tidak bisa jalan
- ✅ Upload 1x selesai, tidak perlu install dependencies di server
- ✅ Lebih cepat dan pasti berhasil
- ⚠️ File zip lebih besar (~50-100MB), tapi worth it

**Opsi B: Exclude vendor (hanya jika SSH & Composer tersedia)**

```powershell
# Compress tanpa vendor (install composer di server nanti)
Compress-Archive -Path app,bootstrap,config,database,public,resources,routes,storage,.env.example,artisan,composer.json,composer.lock -DestinationPath sipekma.zip -Force
```

⚠️ **Gunakan Opsi B hanya jika:**
- Server memiliki SSH access
- Composer tersedia di server
- Fungsi `proc_open` tidak diblokir
- Koneksi internet server cepat

**Rekomendasi**: **Gunakan Opsi A** untuk menghindari masalah Composer error di shared hosting.

---

## 4. Upload File ke cPanel

### Struktur Folder di cPanel

cPanel biasanya memiliki struktur:

```
/home/username/
├── public_html/          ← Root domain (diakses public)
│   └── (file Laravel public/ akan ditaruh di sini)
├── sipekma/              ← Folder aplikasi Laravel (dibuat manual)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── public/          ← Folder ini TIDAK diakses langsung
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   └── vendor/
```

### Step 1: Upload File via cPanel File Manager

1. **Login ke cPanel**
2. **Buka "File Manager"**
3. **Navigasi ke folder home** (biasanya `/home/username/`)
4. **Buat folder baru**: Klik **"+ Folder"**, beri nama `sipekma`
5. **Masuk ke folder sipekma**
6. **Upload file**: Klik **"Upload"**, pilih `sipekma.zip`
7. **Extract file**: 
   - Klik kanan pada `sipekma.zip`
   - Pilih **"Extract"**
   - Pilih lokasi extract ke folder `sipekma`
   - Klik **"Extract Files"**
8. **Hapus file zip** setelah extract selesai

### Step 2: Pindahkan File Public ke public_html

Laravel harus diakses dari folder `public/`, tapi di cPanel root web adalah `public_html/`.

**Cara 1: Via File Manager (GUI)**

1. Buka folder `/home/username/sipekma/public/`
2. **Select All** (centang semua file)
3. Klik **"Move"**
4. Masukkan path: `/home/username/public_html/`
5. Klik **"Move File(s)"**

**Cara 2: Via Terminal SSH (lebih cepat)**

```bash
# Login SSH, lalu jalankan:
cd /home/username/sipekma/public
mv * /home/username/public_html/
mv .htaccess /home/username/public_html/
```

### Step 3: Update Path di index.php

**PENTING**: Karena file `public/index.php` dipindah ke `public_html/`, kita harus update path-nya.

1. Buka file `/home/username/public_html/index.php` di File Manager
2. Klik **"Edit"**
3. Ubah baris berikut:

**SEBELUM:**
```php
require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
```

**SESUDAH:**
```php
require __DIR__.'/../sipekma/vendor/autoload.php';

$app = require_once __DIR__.'/../sipekma/bootstrap/app.php';
```

4. **Save Changes**

---

## 5. Konfigurasi Database

### Step 1: Buat Database di cPanel

1. Login cPanel
2. Cari menu **"MySQL® Databases"**
3. **Buat Database Baru**:
   - Database Name: `username_sipekma` (prefix otomatis ditambahkan)
   - Klik **"Create Database"**
4. **Buat User Database**:
   - Username: `username_sipekma_user`
   - Password: (generate strong password)
   - Klik **"Create User"**
5. **Link User ke Database**:
   - Scroll ke **"Add User To Database"**
   - Pilih user: `username_sipekma_user`
   - Pilih database: `username_sipekma`
   - Klik **"Add"**
6. **Set Privileges**:
   - Centang **"ALL PRIVILEGES"**
   - Klik **"Make Changes"**

### Step 2: Catat Informasi Database

Simpan informasi ini untuk konfigurasi `.env`:

```
Database Name: username_sipekma
Database User: username_sipekma_user
Database Password: [password yang dibuat]
Database Host: localhost (biasanya)
Database Port: 3306 (default)
```

---

## 6. Konfigurasi Environment

### Step 1: Buat File .env

1. Buka File Manager
2. Navigasi ke `/home/username/sipekma/`
3. Copy file `.env.example` dan rename jadi `.env`
   - Opsi A: Klik kanan `.env.example` → **"Copy"** → Rename jadi `.env`
   - Opsi B: Via SSH: `cp .env.example .env`

### Step 2: Edit File .env

Buka file `.env` dan update konfigurasi:

```env
# === Application ===
APP_NAME=SIPEKMA
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://yourdomain.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

# === Logging ===
LOG_CHANNEL=stack
LOG_STACK=daily
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

# === Database ===
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=username_sipekma
DB_USERNAME=username_sipekma_user
DB_PASSWORD=your_strong_password_here

# === Session ===
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

# === Cache ===
CACHE_STORE=file
CACHE_PREFIX=sipekma_cache

# === Queue (untuk production bisa pakai database) ===
QUEUE_CONNECTION=database

# === Filesystem ===
FILESYSTEM_DISK=local

# === Mail (konfigurasi sesuai SMTP server Anda) ===
MAIL_MAILER=smtp
MAIL_HOST=smtp.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_mail_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"
```

**⚠️ PENTING**:
- `APP_ENV` = `production` (bukan `local`)
- `APP_DEBUG` = `false` (jangan `true` di production)
- `APP_URL` = URL domain Anda yang sebenarnya
- `DB_*` = sesuaikan dengan database yang dibuat tadi
- `APP_KEY` = akan di-generate di step berikutnya

### Step 3: Generate APP_KEY

APP_KEY adalah encryption key yang sangat penting untuk keamanan.

**Cara Generate:**

**Opsi A: Via SSH (recommended)**
```bash
cd /home/username/sipekma

# Generate APP_KEY
php artisan key:generate --force

# Verify key ter-generate
grep "^APP_KEY=" .env
```

**Troubleshooting: Key Tidak Ter-generate**

Jika setelah `php artisan key:generate` key masih kosong:

```bash
# 1. Cek permission file .env
chmod 644 .env

# 2. Generate dengan output ke screen
php artisan key:generate --show
# Output: base64:xxxxxxxxxxxxx

# 3. Copy output dan edit .env manual
nano .env
# Paste key ke baris APP_KEY=

# 4. Clear cache lalu verify
php artisan config:clear
grep "^APP_KEY=" .env
```

**Opsi B: Manual (jika tidak ada SSH)**
1. Buka website: https://generate-random.org/laravel-key-generator
2. Klik **Generate Laravel Key**
3. Copy key yang di-generate (contoh: `base64:xxxxxxxxxxxx`)
4. Edit file `.env` via cPanel File Manager:
   - Navigate ke `/home/username/sipekma/`
   - Klik kanan `.env` → **Edit**
   - Cari baris `APP_KEY=`
   - Paste key: `APP_KEY=base64:xxxxxxxxxxxx`
   - **Save Changes**

**Verifikasi Key Berhasil Ter-set:**

```bash
cd /home/username/sipekma

# Cek di file .env
grep "^APP_KEY=" .env

# Test via Laravel
php artisan tinker
config('app.key');  # Harus return key, bukan null
exit
```

---

## 7. Setup Composer

### ⚠️ Rekomendasi untuk Shared Hosting

**Sebagian besar shared hosting menonaktifkan `proc_open`**, sehingga Composer tidak bisa berjalan. **Solusi terbaik: Upload vendor dari lokal.**

### Opsi A: Upload Vendor dari Lokal (RECOMMENDED) ⭐

**Langkah di Komputer Lokal:**

```powershell
# Pastikan dependencies sudah ter-install
cd "C:\My File\Skripsi\Web_SiPeKMa"
composer install --optimize-autoloader --no-dev

# Compress vendor folder
Compress-Archive -Path vendor -DestinationPath vendor.zip -Force
```

**Upload ke cPanel:**

1. **Login cPanel** → **File Manager**
2. Navigasi ke `/home/username/sipekma/`
3. **Upload** `vendor.zip`
4. **Klik kanan** pada `vendor.zip` → **Extract**
5. Pastikan extract ke folder `/home/username/sipekma/vendor/`
6. **Hapus** `vendor.zip` setelah selesai

**Verifikasi via SSH:**

```bash
cd /home/siph7282/siPekma
ls -la vendor/
# Harus ada: autoload.php, bin/, laravel/, yajra/, dll
```

---

### Opsi B: Upload via FTP (untuk file besar >100MB)

Jika `vendor.zip` terlalu besar untuk di-upload via cPanel:

1. Install **FileZilla** atau **WinSCP**
2. Login dengan credentials FTP dari cPanel
3. Navigate ke `/home/username/sipekma/`
4. Upload **seluruh folder `vendor`** dari lokal
5. Tunggu sampai proses upload selesai

---

### Opsi C: Install Composer di Server (Jika Didukung)

**Cek apakah `proc_open` aktif:**

```bash
php -r "echo function_exists('proc_open') ? 'Enabled' : 'Disabled';"
```

**Jika Output: `Enabled`**, maka bisa install via Composer:

**Via SSH:**
```bash
cd /home/username/sipekma
composer install --optimize-autoloader --no-dev
```

**Jika Composer Belum Terinstall di Server:**

Beberapa shared hosting tidak menyediakan composer. Solusi:

**Solusi 1: Install Composer via SSH**
```bash
cd /home/username/sipekma
curl -sS https://getcomposer.org/installer | php
php composer.phar install --optimize-autoloader --no-dev
```

**Jika Error `proc_open is disabled`:**

Kembali ke **Opsi A** (Upload Vendor dari Lokal).

---

### Troubleshooting Composer

**Error: `proc_open is disabled`**

```
The Process class relies on proc_open, which is not available
```

→ **Solusi:** Gunakan Opsi A (Upload vendor dari lokal)

**Error: Composer Memory Limit**

```bash
php -d memory_limit=-1 composer.phar install --no-dev --optimize-autoloader
```

**Error: Composer not found**

```bash
# Install composer.phar lokal
curl -sS https://getcomposer.org/installer | php
# Gunakan php composer.phar instead of composer
```

---

## 8. Konfigurasi Public Folder

### Update .htaccess (Jika Diperlukan)

File `.htaccess` di `public_html/` biasanya sudah benar dari Laravel, tapi pastikan isinya:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### Force HTTPS (Rekomendasi)

Tambahkan baris ini di atas `RewriteEngine On` untuk redirect HTTP ke HTTPS:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On
    
    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # ... (sisanya sama seperti di atas)
</IfModule>
```

---

## 9. Permission & Optimasi

### Step 1: Set Permission yang Benar

**Via SSH:**
```bash
cd /home/username/sipekma

# Set permission untuk storage dan cache
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Set ownership (sesuaikan dengan user cPanel Anda)
chown -R username:username storage
chown -R username:username bootstrap/cache
```

**Via File Manager:**
1. Klik kanan folder `storage/`
2. Pilih **"Change Permissions"**
3. Set menjadi `775` atau centang:
   - Owner: Read, Write, Execute
   - Group: Read, Write, Execute
   - World: Read, Execute
4. Centang **"Recurse into subdirectories"**
5. Klik **"Change Permissions"**
6. Ulangi untuk folder `bootstrap/cache/`

### Step 2: Migrasi Database

**Via SSH:**
```bash
cd /home/username/sipekma
php artisan migrate --force
```

**⚠️ Catatan**: Flag `--force` diperlukan karena `APP_ENV=production`

### Step 3: Seed Database (Opsional)

Jika perlu data awal:

```bash
php artisan db:seed --class=UserSeeder --force
php artisan db:seed --class=SistemInformasiTestSeeder --force
```

Atau seed semua:
```bash
php artisan db:seed --force
```

### Step 4: Optimasi Laravel

```bash
cd /home/username/sipekma

# Clear semua cache lama
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Cache untuk production (performance boost)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
php artisan optimize
```

### Step 5: Create Storage Link

Laravel menyimpan file upload di `storage/app/public/` tapi harus accessible dari web:

```bash
cd /home/username/sipekma
php artisan storage:link
```

Ini akan membuat symbolic link dari `public/storage` → `storage/app/public`

**Jika Symbolic Link Gagal:**

Beberapa shared hosting tidak support symbolic link. Solusi manual:

```bash
cd /home/username/public_html
mkdir storage
cp -r /home/siph7282/sipekma/storage/app/public/* storage/
```

**ATAU** ubah di `config/filesystems.php`:
```php
'root' => storage_path('app/public'),
// ubah menjadi:
'root' => public_path('storage'),
```

---

## 10. Testing & Verifikasi

### Checklist Testing

1. **Akses Website**
   - Buka browser: `https://yourdomain.com`
   - ✅ Halaman home muncul tanpa error
   - ✅ CSS dan JS ter-load dengan benar

2. **Test Database Connection**
   - Coba login ke sistem (jika ada fitur login)
   - ✅ Koneksi database berhasil
   - ✅ Data ditampilkan dengan benar

3. **Test Upload File**
   - Coba upload file di usulan kegiatan
   - ✅ File ter-upload ke `storage/`
   - ✅ File bisa diakses/download

4. **Test Route & Navigation**
   - Klik semua menu navigasi
   - ✅ Semua halaman accessible
   - ✅ Tidak ada 404 error

5. **Check Logs**
   - Buka `/home/username/sipekma/storage/logs/laravel.log`
   - ✅ Tidak ada error critical

### Debugging Tools

**Check PHP Version:**
```bash
php -v
```

**Check PHP Extensions:**
```bash
php -m
```

**Check Laravel Info:**
```bash
cd /home/username/sipekma
php artisan about
```

**Clear All Cache (jika ada masalah):**
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
php artisan optimize:clear
```

---

## 11. Troubleshooting

### Error: 500 Internal Server Error

**Kemungkinan Penyebab:**

1. **Permission salah**
   ```bash
   chmod -R 775 storage
   chmod -R 775 bootstrap/cache
   ```

2. **APP_KEY belum di-set**
   ```bash
   php artisan key:generate --force
   
   # Jika tidak ter-generate, set manual:
   chmod 644 .env
   php artisan key:generate --show
   # Copy output dan paste ke .env
   ```

3. **Path di index.php salah**
   - Cek `/home/username/public_html/index.php`
   - Pastikan path menuju `../sipekma/vendor/autoload.php`

4. **PHP Version terlalu rendah**
   - Cek di cPanel → "Select PHP Version"
   - Set ke PHP 8.2 atau lebih tinggi

5. **Lihat Error Log**
   ```bash
   tail -f /home/username/sipekma/storage/logs/laravel.log
   ```

### Error: No application encryption key has been specified

**Error Message:**
```
RuntimeException: No application encryption key has been specified.
```

**Penyebab:**
- File `.env` tidak memiliki `APP_KEY` atau key kosong
- Config cache masih menggunakan key lama (kosong)
- Permission `.env` tidak readable

**Solusi:**

```bash
cd /home/siph7282/siPekma

# 1. Clear config cache
php artisan config:clear
php artisan cache:clear

# 2. Cek apakah APP_KEY ada
grep "^APP_KEY=" .env

# 3. Jika kosong, cek permission
ls -la .env
chmod 644 .env

# 4. Generate key
php artisan key:generate --force

# 5. Verify
grep "^APP_KEY=" .env

# 6. Jika masih kosong, generate manual
php artisan key:generate --show
# Copy output dan edit .env:
nano .env
# Set: APP_KEY=base64:xxxxxxxxxx

# 7. Clear cache lagi
php artisan config:clear
php artisan config:cache
```

**Alternative: Set via PHP Script**

```bash
cd /home/siph7282/siPekma

# Generate key programmatically
php -r "require 'vendor/autoload.php'; echo 'base64:'.base64_encode(Illuminate\Encryption\Encrypter::generateKey('AES-256-CBC')).PHP_EOL;"

# Copy output dan paste ke .env
```

### Error: SQLSTATE Connection Refused

**Solusi:**

1. **Cek kredensial database di .env**
   - DB_HOST biasanya `localhost`
   - DB_USERNAME & DB_PASSWORD harus sesuai dengan yang dibuat di cPanel

2. **Test koneksi database via PHP**
   Buat file test di `public_html/test-db.php`:
   ```php
   <?php
   $host = 'localhost';
   $db = 'username_sipekma';
   $user = 'username_sipekma_user';
   $pass = 'password';

   try {
       $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
       echo "Koneksi database BERHASIL!";
   } catch (PDOException $e) {
       echo "Koneksi database GAGAL: " . $e->getMessage();
   }
   ?>
   ```
   Akses: `https://yourdomain.com/test-db.php`

   **⚠️ Hapus file ini setelah testing!**

### Error: CSS/JS Tidak Load

**Kemungkinan Penyebab:**

1. **Asset belum di-build**
   ```powershell
   # Di lokal
   npm run build
   # Upload ulang folder public/build/
   ```

2. **APP_URL salah di .env**
   ```env
   APP_URL=https://yourdomain.com  # Pastikan sesuai domain
   ```

3. **Mixed Content (HTTP vs HTTPS)**
   - Pastikan `APP_URL` menggunakan `https://`
   - Tambah force HTTPS di `.htaccess`

### Error: Symbolic Link Gagal

**Solusi Manual:**

```bash
# Hapus link lama (jika ada)
rm -rf /home/username/public_html/storage

# Copy manual
mkdir /home/username/public_html/storage
cp -r /home/username/sipekma/storage/app/public/* /home/username/public_html/storage/
```

**Atau** update `config/filesystems.php`:
```php
'public' => [
    'driver' => 'local',
    'root' => public_path('storage'),  // Ubah dari storage_path('app/public')
    'url' => env('APP_URL').'/storage',
    'visibility' => 'public',
],
```

### Error: Composer Memory Limit

```bash
# Increase memory limit temporarily
php -d memory_limit=-1 /usr/local/bin/composer install --no-dev --optimize-autoloader
```

### Error: proc_open is disabled (Composer gagal)

**Error Message:**
```
proc_open is disabled so 'unzip' and '7z' commands cannot be used
The Process class relies on proc_open, which is not available
Failed to download packages from dist
```

**Penyebab:**
Shared hosting menonaktifkan fungsi `proc_open` untuk keamanan, sehingga Composer tidak bisa extract packages.

**Solusi 1: Upload Vendor dari Lokal (RECOMMENDED)** ⭐

```powershell
# Di komputer lokal
cd "C:\My File\Skripsi\Web_SiPeKMa"
composer install --optimize-autoloader --no-dev
Compress-Archive -Path vendor -DestinationPath vendor.zip
```

Upload `vendor.zip` ke cPanel:
1. cPanel File Manager → `/home/username/sipekma/`
2. Upload `vendor.zip`
3. Klik kanan → **Extract**
4. Hapus `vendor.zip` setelah selesai

Verify:
```bash
cd /home/siph7282/siPekma
ls -la vendor/
# Harus ada folder autoload, bin, laravel, dll
```

**Solusi 2: Upload via FTP (untuk file besar)**

Gunakan FileZilla atau WinSCP untuk upload folder `vendor` langsung tanpa compress.

**Solusi 3: Request Enable proc_open**

Hubungi hosting support:
> "Saya perlu mengaktifkan PHP function `proc_open` untuk menjalankan Composer. Apakah bisa diaktifkan atau ada alternatif lain?"

Beberapa provider akan mengaktifkannya untuk request yang valid.

**Solusi 4: Composer dengan PHP Phar (tanpa proc_open)**

Jika harus tetap pakai composer:
```bash
cd /home/siph7282/siPekma
php -d disable_functions="" composer.phar install --no-dev --optimize-autoloader
```

⚠️ Ini mungkin tetap tidak work jika server benar-benar restrict function tersebut.

### Error: Class Not Found

```bash
# Regenerate autoload
composer dump-autoload
php artisan optimize
```

---

## 📌 Quick Commands Reference

### Terminal SSH Commands (Copy-Paste Ready)

```bash
# === SETUP AWAL ===
cd /home/username/sipekma
cp .env.example .env
nano .env  # Edit konfigurasi

# === GENERATE KEY ===
php artisan key:generate --force

# Jika key tidak ter-generate (verify):
grep "^APP_KEY=" .env

# Jika masih kosong, generate manual:
php artisan key:generate --show
# Copy output, lalu:
nano .env
# Paste key ke baris APP_KEY=

# === INSTALL DEPENDENCIES ===
composer install --optimize-autoloader --no-dev

# === PERMISSION ===
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# === MIGRASI DATABASE ===
php artisan migrate --force

# === SEED DATABASE ===
php artisan db:seed --force

# === OPTIMASI ===
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# === STORAGE LINK ===
php artisan storage:link

# === CLEAR CACHE (jika ada masalah) ===
php artisan optimize:clear
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## 🎯 Final Checklist

- [ ] File Laravel ter-upload ke `/home/username/sipekma/`
- [ ] File public ter-copy ke `/home/username/public_html/`
- [ ] `index.php` sudah update path ke `../sipekma/`
- [ ] Database MySQL sudah dibuat dan dikonfigurasi
- [ ] File `.env` sudah dikonfigurasi dengan benar
- [ ] `APP_KEY` sudah di-generate
- [ ] `APP_ENV` = `production` dan `APP_DEBUG` = `false`
- [ ] PHP extensions yang diperlukan sudah aktif
- [ ] Permission `storage/` dan `bootstrap/cache/` = 775
- [ ] Migration database sudah dijalankan
- [ ] Seeder database sudah dijalankan (jika perlu)
- [ ] Cache Laravel sudah di-optimize
- [ ] Storage link sudah dibuat
- [ ] Website bisa diakses tanpa error
- [ ] CSS dan JS ter-load dengan benar
- [ ] Fitur upload file berfungsi
- [ ] SSL certificate sudah aktif (HTTPS)
- [ ] `.htaccess` force HTTPS sudah ditambahkan

---

## 📞 Support

Jika masih ada error setelah mengikuti panduan ini:

1. **Check Laravel Log**
   ```bash
   tail -50 /home/username/sipekma/storage/logs/laravel.log
   ```

2. **Check Web Server Error Log di cPanel**
   - cPanel → "Errors" atau "Error Log"

3. **Enable Debug Temporarily (HATI-HATI!)**
   ```env
   # Hanya untuk debugging, matikan setelah selesai
   APP_DEBUG=true
   APP_ENV=local
   ```
   
   Refresh website untuk lihat error detail.
   
   **⚠️ WAJIB matikan setelah debugging:**
   ```env
   APP_DEBUG=false
   APP_ENV=production
   ```

4. **Contact Hosting Support**
   - Tanyakan PHP version & extensions
   - Tanyakan cara enable mod_rewrite (untuk .htaccess)
   - Tanyakan cara increase memory_limit PHP

---

## 🔐 Keamanan Production

### Checklist Keamanan

- [ ] `APP_DEBUG=false` di production
- [ ] `APP_ENV=production` di production
- [ ] File `.env` tidak accessible dari web (by default protected)
- [ ] Folder `storage/` tidak accessible dari web
- [ ] Database password menggunakan password kuat
- [ ] SSL certificate aktif (HTTPS)
- [ ] Force HTTPS di `.htaccess`
- [ ] Hapus file testing (seperti `test-db.php`)
- [ ] Disable directory listing

### File .htaccess Security (Tambahan)

Tambahkan di `/home/username/public_html/.htaccess`:

```apache
# Disable directory listing
Options -Indexes

# Protect .env file (extra protection)
<Files .env>
    Order allow,deny
    Deny from all
</Files>

# Protect sensitive files
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>
```

---

## 🚀 Maintenance Mode

### Aktifkan Maintenance Mode

Jika perlu maintenance/update:

```bash
cd /home/username/sipekma
php artisan down
```

User akan melihat halaman maintenance.

### Matikan Maintenance Mode

```bash
php artisan up
```

### Maintenance Mode dengan Secret

Agar tim developer masih bisa akses:

```bash
php artisan down --secret="sipekma2024"
```

Akses dengan: `https://yourdomain.com/sipekma2024`

---

**Selamat! SIPEKMA sudah berhasil di-deploy ke cPanel! 🎉**

Jika ada pertanyaan atau error, silakan refer ke section [Troubleshooting](#11-troubleshooting).
