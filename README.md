# MicroVest / RantauHub

Proyek ini adalah aplikasi **Laravel 12** dengan **Livewire, Volt, Fortify, Vite, Tailwind CSS, dan DaisyUI**.

Fitur utama aplikasi ini dibangun sebagai platform yang menghubungkan diaspora Minangkabau, UMKM, mentor, dan funder.

## Requirement

Sebelum menjalankan project, pastikan sudah terpasang:

1. PHP **8.2+**
2. Composer
3. Node.js **20+** dan npm
4. MySQL
5. phpMyAdmin

## Struktur Singkat Project

- `app/` berisi model, controller, middleware, action, dan provider
- `routes/web.php` berisi route web utama
- `resources/views/livewire/` adalah lokasi utama view Livewire/Volt
- `database/migrations/` berisi struktur tabel database

## Cara Menjalankan di Local

### 1) Clone project

```bash
git clone <url-repository>
cd microvest
```

### 2) Install dependency PHP

```bash
composer install
```

### 3) Install dependency frontend

```bash
npm install
```

### 4) Buat file environment

Kalau file `.env` belum ada, salin dari `.env.example`:

```bash
copy .env.example .env
```

Lalu generate application key:

```bash
php artisan key:generate
```

### 5) Atur database ke MySQL

Buka file `.env`, lalu ubah bagian database menjadi seperti ini:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=microvest
DB_USERNAME=root
DB_PASSWORD=
```

## Cara Setup Database di phpMyAdmin

1. Buka XAMPP/WAMP/Laragon atau MySQL server yang kamu pakai.
2. Pastikan service **MySQL** berjalan.
3. Buka phpMyAdmin di browser, biasanya:
	- `http://localhost/phpmyadmin`
4. Klik tab **Databases**.
5. Buat database baru dengan nama yang sama seperti di `.env`, misalnya `microvest`.
6. Pilih collation default yang aman seperti `utf8mb4_unicode_ci`.

Kalau nama database di phpMyAdmin berbeda, sesuaikan juga nilai `DB_DATABASE` di `.env`.

## 6) Jalankan migrasi

Setelah database sudah siap, jalankan migrasi:

```bash
php artisan migrate
```

Kalau ingin sekalian isi data awal dari seeder:

```bash
php artisan db:seed
```

Kalau kamu ingin reset total database lalu isi ulang:

```bash
php artisan migrate:fresh --seed
```

## 7) Jalankan frontend assets

Untuk mode development:

```bash
npm run dev
```

## 8) Jalankan aplikasi Laravel

Di terminal terpisah, jalankan:

```bash
php artisan serve
```

Setelah itu buka browser ke:

```text
http://127.0.0.1:8000
```

## Opsi Cara Jalan Paling Cepat

Kalau kamu ingin menjalankan semuanya sekaligus, project ini juga sudah menyiapkan script:

```bash
composer run dev
```

Script ini akan menjalankan:

- Laravel server
- queue listener
- log stream via Pail
- Vite dev server

## Build Production

Kalau hanya ingin build asset frontend:

```bash
npm run build
```

## Testing

Untuk menjalankan test:

```bash
php artisan test
```

## Catatan Penting

- Default `.env.example` masih memakai `sqlite`, jadi kalau kamu mau pakai phpMyAdmin, wajib ubah ke `mysql`.
- Kalau muncul error koneksi database, cek lagi nama database, username, password, dan pastikan MySQL sedang aktif.
- Kalau ada perubahan di route atau tampilan, ingat bahwa view Livewire/Volt ada di `resources/views/livewire/`.

## Ringkasan Alur Cepat

1. `composer install`
2. `npm install`
3. copy `.env.example` ke `.env`
4. ubah `.env` ke MySQL
5. buat database di phpMyAdmin
6. `php artisan key:generate`
7. `php artisan migrate`
8. `npm run dev`
9. `php artisan serve`
10. buka `http://127.0.0.1:8000`
