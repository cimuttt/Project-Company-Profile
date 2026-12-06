# Company Profile PT Pundi Puri Sejahtera (PUNDI Group)

Website company profile berbasis **Laravel 13** dengan halaman administrator untuk mengelola konten.
Tugas Project Sebelum UAS – Rekayasa Web.

## Fitur

| Fitur wajib | Implementasi |
|---|---|
| **Authentication manual** | `app/Http/Controllers/Admin/AuthController.php`: login dicek dengan `Hash::check()`, ID admin disimpan di **Session Laravel** (`admin_id`). Tidak memakai Breeze, Laravel UI, Jetstream, atau Fortify. |
| **Middleware** | `app/Http/Middleware/AdminAuthenticated.php` (alias `admin.auth`) melindungi semua halaman `/admin/*`. `RedirectIfAdmin` (alias `admin.guest`) untuk halaman login. Didaftarkan di `bootstrap/app.php`. |
| **Password hash** | Password admin disimpan sebagai hash bcrypt (`Hash::make`) di `DatabaseSeeder`. |
| **CRUD** | Berita/Artikel, Profil Perusahaan, Layanan (Produk/Layanan), Galeri: `app/Http/Controllers/Admin/*Controller.php`. |
| **Report PDF** | DomPDF (`barryvdh/laravel-dompdf`) di `ReportController`: laporan Layanan (filter sektor), Berita (filter status & periode), dan Galeri (dengan thumbnail). Bisa dilihat/dicetak atau diunduh. |
| **Dashboard admin** | Ringkasan jumlah data, jumlah layanan per sektor, berita terbaru, dan menu pengelolaan. |
| **Validasi form** | Semua form memakai `$request->validate()` dengan pesan Bahasa Indonesia (`lang/id/validation.php`). |
| **Upload gambar** | Berita, Layanan, Galeri, dan logo Profil. File disimpan di `public/uploads/...`. Gambar lama dihapus saat diganti atau datanya dihapus. |

Halaman publik: Beranda, Tentang Kami (data dari Profil Perusahaan aktif), Layanan, **Berita**, **Galeri**, dan Kontak.

## Akun Admin

- URL: `http://localhost:8000/admin/login` (atau link **Admin** di footer)
- Email: `admin@pundigroup.co.id`
- Password: `admin123`

## Instalasi

Butuh **PHP 8.4+** (sesuai `composer.lock`), Composer, dan Node.js.

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

### Opsi A: SQLite (paling cepat)

```bash
# buat file database kosong (Windows: type nul > database\database.sqlite)
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

### Opsi B: MySQL / MariaDB (XAMPP / Laragon)

1. Buat database `pundi_group` di phpMyAdmin, lalu **Import** file `database/pundi_group.sql`
   (atau jalankan `php artisan migrate --seed` setelah langkah 2).
2. Ubah `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pundi_group
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. `php artisan serve`

Aset CSS/JS sudah di-build di `public/build`. Jika mengubah file di `resources/scss` atau `resources/js`,
jalankan `npm install` lalu `npm run build`.

## Struktur Penting

```
app/Http/Controllers/Admin/      AuthController, DashboardController, ArticleController,
                                 ServiceController, GalleryController, CompanyProfileController,
                                 ReportController, Concerns/HandlesImageUpload.php
app/Http/Middleware/             AdminAuthenticated.php, RedirectIfAdmin.php
app/Models/                      Article, CompanyProfile, Gallery, Service, User
database/migrations/             tabel articles, company_profiles, galleries, services
database/seeders/                data awal + akun admin
database/pundi_group.sql         dump database MySQL
resources/views/admin/           layout, login, dashboard, CRUD, template PDF
routes/web.php                   route publik + grup /admin
tests/Feature/AdminTest.php      pengujian login, CRUD, upload, PDF
```

## Pengujian

```bash
php artisan test
```

## Deploy ke Wasmer (bonus)

1. Upload project ke GitHub dengan repository **Public**.
2. Login ke [wasmer.io](https://wasmer.io), buat aplikasi Laravel, lalu hubungkan repository GitHub
   (panduan resmi: <https://docs.wasmer.io/edge/guides/laravel> dan <https://docs.wasmer.io/edge/git/wasmer-for-github>).
3. Atur environment variable di dashboard Wasmer (minimal `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`,
   `APP_URL`, dan koneksi database), lalu jalankan migrasi & seeder.
4. Cantumkan URL `https://<nama-app>.wasmer.app` di lembar identitas.
