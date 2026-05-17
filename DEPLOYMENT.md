# Deployment Website Sekolah

Panduan ini menjelaskan langkah deploy aplikasi Laravel Website Profil Sekolah + Admin CMS ke server production.

## 1. Requirement Server

- PHP 8.2 atau lebih baru
- Composer 2
- Node.js dan npm
- MySQL atau MariaDB
- Web server Apache/Nginx
- Extension PHP umum Laravel: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `curl`, `zip`
- Akses terminal/SSH disarankan

Document root web server harus diarahkan ke folder:

```bash
public
```

Jangan arahkan document root ke root project Laravel.

## 2. Upload Project

Upload semua file project ke server, kecuali file lokal yang tidak perlu seperti:

- `.env`
- `node_modules`
- folder cache lokal

Contoh struktur:

```bash
/home/user/website-sekolah
```

Pastikan file `.env` production dibuat langsung di server dari `.env.example`.

## 3. Konfigurasi `.env` Production

Salin `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Atur minimal konfigurasi berikut:

```env
APP_NAME="Website Sekolah"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-sekolah.example

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_production
DB_USERNAME=user_database_production
DB_PASSWORD=password_database_production

FILESYSTEM_DISK=local
```

Catatan penting:

- Jangan upload atau commit file `.env`.
- Gunakan database production yang berbeda dari database lokal.
- Jalankan `php artisan key:generate` jika `APP_KEY` masih kosong.
- Gunakan domain asli untuk `APP_URL`.
- Pastikan `APP_DEBUG=false` di production.

## 4. Setup Database

Buat database production di MySQL/MariaDB, lalu pastikan user database memiliki akses yang cukup untuk migration.

Contoh:

```sql
CREATE DATABASE website_sekolah_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan nama database, user, dan password di `.env`.

## 5. Install Dependency Composer

Di server production:

```bash
composer install --optimize-autoloader --no-dev
```

Jika deploy pertama kali dan `APP_KEY` belum ada:

```bash
php artisan key:generate
```

## 6. Migration

Jalankan migration production:

```bash
php artisan migrate --force
```

Flag `--force` wajib untuk menjalankan migration di environment production.

## 7. Storage Link

File upload disimpan di storage public. Buat symbolic link:

```bash
php artisan storage:link
```

Upload berita, pengumuman, guru, galeri, dan profil sekolah akan memakai folder di:

```bash
storage/app/public
```

File publik diakses melalui:

```bash
public/storage
```

## 8. Build Asset

Install dependency Node dan build asset Vite:

```bash
npm install
npm run build
```

Folder hasil build berada di:

```bash
public/build
```

## 9. Cache Optimization

Setelah `.env`, migration, storage, dan build asset selesai, jalankan:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Jika ada perubahan `.env`, route, atau view, clear cache terlebih dahulu:

```bash
php artisan optimize:clear
```

Lalu jalankan ulang cache command di atas.

## 10. Membuat Admin Awal

Seeder admin tersedia untuk membuat akun awal:

```bash
php artisan db:seed --class=AdminUserSeeder --force
```

Akun default:

```text
Email: admin@sekolah.test
Password: password
```

Setelah login pertama di production, segera ubah email/password admin melalui database atau fitur manajemen user jika nanti ditambahkan.

Jika ingin mengisi data demo lengkap:

```bash
php artisan db:seed --force
```

Seeder dibuat idempotent dan aman dijalankan berulang.

## 11. Checklist Permission Folder

Pastikan folder berikut writable oleh user web server:

```bash
storage
bootstrap/cache
```

Contoh Linux:

```bash
chmod -R 775 storage bootstrap/cache
```

Jika memakai shared hosting, sesuaikan permission melalui panel hosting.

## 12. Checklist Keamanan Production

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` memakai domain asli dan HTTPS
- File `.env` tidak masuk git dan tidak bisa diakses publik
- Document root mengarah ke folder `public`
- Database production berbeda dari lokal
- Route `/register` publik nonaktif dan redirect ke `/login`
- Semua route `/admin/*` memakai middleware `auth` dan `admin`
- Akun admin memiliki `role=admin`
- User biasa memiliki `role=user`
- Password admin default diganti setelah deploy
- Folder upload hanya melalui `storage/app/public`
- Jalankan cache optimization setelah konfigurasi final

## 13. Troubleshooting Umum

### Halaman 500 Setelah Deploy

Jalankan:

```bash
php artisan optimize:clear
php artisan config:cache
```

Cek juga `.env`, koneksi database, dan permission folder `storage`.

### Gambar Upload Tidak Muncul

Pastikan symbolic link sudah ada:

```bash
php artisan storage:link
```

Pastikan folder `storage/app/public` writable.

### Route Tidak Berubah Setelah Deploy

Clear cache:

```bash
php artisan route:clear
php artisan route:cache
```

### Perubahan `.env` Tidak Terbaca

Clear dan cache ulang config:

```bash
php artisan config:clear
php artisan config:cache
```

### Asset CSS/JS Tidak Muncul

Jalankan:

```bash
npm install
npm run build
```

Pastikan folder `public/build` ikut tersedia di server.

## Contoh Urutan Command Production

```bash
composer install --optimize-autoloader --no-dev
php artisan key:generate
php artisan migrate --force
php artisan storage:link
npm install
npm run build
php artisan db:seed --class=AdminUserSeeder --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
