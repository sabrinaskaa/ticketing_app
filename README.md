# WBK 2025 – Ticketing App (Module 1–5)

Project Laravel untuk **tahap Module 1 sampai Module 5** sesuai PDF yang diberikan:

1. **Setup Laravel Project:** Laravel 12, konfigurasi database MySQL, migrate, serve.
2. **Migration dan Model:** User, Kategori, Event, Tiket, Order, DetailOrder sesuai nama kolom dan relasi pada Module 2.
3. **Seeder:** UserSeeder, CategorySeeder, EventSeeder, TicketSeeder, OrderSeeder dan DatabaseSeeder, mengikuti contoh data pada Module 3.
4. **Authentication System:** pola controller dan route Laravel Breeze untuk register, login, logout; proteksi sesi dan peran admin/pembeli.
5. **Layout Admin:** Blade component `resources/views/components/layouts/admin.blade.php` dan `resources/views/components/admin/sidebar.blade.php`, Tailwind browser v4 dan DaisyUI v5 CDN sesuai kode pengguna.

## Cara menjalankan

**Syarat:** PHP 8.2+, Composer, MySQL/MariaDB, Node.js dan npm.

```bash
# Jalankan di folder ticketing_app
composer install
cp .env.example .env            # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

1. Buat database MySQL bernama `ticketing_app` (atau ganti `DB_DATABASE` di `.env`).
2. Pastikan nilai `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` pada `.env` benar.
3. Jalankan:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

Buka `http://127.0.0.1:8000` (atau URL yang muncul pada terminal).

**Catatan frontend:** Layout sesuai Module 5 menggunakan Tailwind CSS dan DaisyUI **melalui CDN**. Karena itu build npm **tidak wajib untuk halaman yang tersedia saat ini**. Untuk mengikuti langkah Module 4 secara lengkap atau menyiapkan asset Vite, dapat menjalankan `npm install && npm run build`. Jangan menjalankan `php artisan breeze:install` lagi tanpa sengaja: struktur autentikasi yang dibutuhkan telah tersedia dan perintah tersebut dapat menimpa view/rute yang diberikan.

## Akun seeder (KHUSUS DEVELOPMENT)

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `password` |
| User | `user@gmail.com` | `password` |

> Akun seed contoh mengikuti Module 3, **jangan dipakai di production**. Ubah/hapus sebelum deploy. Halaman Register hanya dapat membuat role `user`.

## Isi dan cakupan

- `GET /` – katalog contoh (baca saja).
- `GET/POST /login`, `GET/POST /register`, `POST /logout` – autentikasi.
- `GET /dashboard` – pengalihan sesuai role.
- `GET /admin/dashboard` – dashboard Module 5.
- `GET /admin/kategori`, `GET /admin/events`, `GET /admin/history` – **view data seeder**, tidak mengubah data.
- `GET /user/dashboard`, `GET /user/history` – view data user.

**Pembatasan yang disengaja:** Modul 1–5 **belum** mengajarkan CRUD kategori/event/tiket, transaksi pembelian tiket, pencarian dan filter, atau manajemen transaksi interaktif. Oleh karena itu fungsi tersebut **belum dibuat** dan menu yang sudah terlihat hanya menampilkan data. Fitur itu merupakan cakupan Module 6–14 dalam PDF awal. Ini bukan project full-stack checkout production-ready.

Event contoh dari PDF memiliki tanggal **2024** dan file gambar `events/*.jpg` adalah referensi path, bukan berkas gambar yang disertakan. Tampilan katalog memakai placeholder agar tidak ada gambar rusak. Tanggal sengaja dipertahankan mengikuti modul.

`vendor/`, `node_modules/`, `.env` dan database MySQL tidak dikemas di ZIP. Saat membuat database ulang untuk pengujian, `php artisan migrate:fresh --seed` **menghapus semua data sebelumnya**; hanya jalankan di lingkungan development.

## Struktur inti

```text
app/
  Http/Controllers/Auth/
  Http/Middleware/EnsureAdmin.php
  Models/{User,Kategori,Event,Tiket,Order,DetailOrder}.php
database/
  migrations/{users,kategoris,events,tikets,orders,detail_orders}
  seeders/{DatabaseSeeder,UserSeeder,CategorySeeder,EventSeeder,TicketSeeder,OrderSeeder}.php
resources/views/
  auth/{login,register}.blade.php
  components/layouts/{admin,guest}.blade.php
  components/admin/sidebar.blade.php
  admin/{dashboard,kategori,events,history}.blade.php
  user/{dashboard,history}.blade.php
routes/{web,auth}.php
```
