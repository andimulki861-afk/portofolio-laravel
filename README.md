# Portofolio — Andi Mulki (Laravel 12)

Ini project Laravel 12 yang lengkap — bukan cuma file custom-nya. Yang
tidak disertakan cuma folder `vendor/` (dependency PHP), karena itu harus
di-download lewat Composer dan butuh koneksi internet yang tidak tersedia
di lingkungan saya.

## Cara jalanin

```bash
# 1. Masuk ke folder project
cd laravel-app

# 2. Install dependency PHP
composer install

# 3. Siapkan file environment
cp .env.example .env
php artisan key:generate

# 4. Siapkan database (pakai SQLite bawaan, paling simpel)
touch database/database.sqlite
php artisan migrate

# 5. Jalankan
php artisan serve
```

Lalu buka `http://127.0.0.1:8000`.

> Kalau `composer install` gagal karena versi PHP di komputermu di bawah
> 8.2, install PHP 8.2+ dulu, atau turunkan syarat versi di `composer.json`.

## Struktur

```
app/Http/Controllers/HomeController.php   → data profil, stack, & proyek
resources/views/home.blade.php            → tampilan halaman utama
resources/views/layouts/app.blade.php     → layout dasar (head, font, script)
public/css/style.css                      → semua styling (tanpa Tailwind/Vite)
public/js/main.js                         → efek ketik di panel terminal hero
routes/web.php                            → rute "/"
```

## Yang perlu kamu ganti

Semua ada di `app/Http/Controllers/HomeController.php`:
- Email, GitHub, LinkedIn, lokasi → array `$profile`
- Stack teknologi → array `$stack`
- Daftar proyek → array `$projects`

Tidak perlu sentuh Blade sama sekali untuk update konten.

## Catatan

- Database default SQLite biar tidak perlu setup MySQL — ganti di `.env`
  kalau mau pakai MySQL/PostgreSQL.
- Tidak ada build step Tailwind/Vite, jadi tidak perlu `npm install` untuk
  lihat hasilnya — CSS murni sudah jadi di `public/css/style.css`.
