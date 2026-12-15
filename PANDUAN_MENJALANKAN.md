# Panduan Menjalankan PurwoRasa (Laravel 13)

## 1. Siapkan database

1. Jalankan MySQL dari XAMPP atau Laragon.
2. Buka phpMyAdmin (`http://localhost/phpmyadmin`).
3. Buat database baru dengan nama **purworasa** dan collation `utf8mb4_unicode_ci`.

## 2. Buka proyek

Ekstrak ZIP, lalu buka folder **PurwoRasa_Laravel13** di VS Code. Pastikan folder yang dibuka memiliki file `artisan` dan `composer.json` di dalamnya.

Buka Terminal > New Terminal. Pastikan terminal berada di folder proyek.

## 3. Siapkan konfigurasi dan dependensi

Salin file konfigurasi contoh:

```bash
copy .env.example .env
```

Pada Windows PowerShell juga dapat menggunakan:

```powershell
Copy-Item .env.example .env
```

Periksa pengaturan database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=purwarasa
DB_USERNAME=root
DB_PASSWORD=
```

Pasang dependensi PHP (jika folder `vendor` belum tersedia):

```bash
composer install
```

Buat application key:

```bash
php artisan key:generate
```

## 4. Buat tabel dan data contoh

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel dan mengisi data contoh produk, mitra UMKM, pelanggan, pesanan, serta akun demo.

> **Penting:** `php artisan migrate:fresh --seed` akan menghapus seluruh tabel dan data pada database yang sedang dipakai. Gunakan hanya saat ingin mengulang database dari awal.

## 5. Siapkan file gambar dan jalankan

```bash
php artisan storage:link
php artisan serve
```

Buka browser di `http://127.0.0.1:8000`.

## 6. Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@purworasa.id` | `admin123` |
| Pelanggan | `nadia@purworasa.id` | `beli123` |

Pada halaman Login, pilih jenis akun **Admin** atau **Pelanggan** sesuai akun yang digunakan. Untuk mencoba registrasi, pilih Buat akun. Akun hasil registrasi otomatis menjadi pelanggan dan tidak dapat membuka halaman CRUD admin.

## 7. Pengujian fitur

- Pencarian katalog: cari produk melalui kolom pencarian dan ubah filter kategori. Hasil pencarian ditampilkan kembali oleh Laravel menggunakan Blade.
- Etalase: pengunjung tanpa login dapat mencari, memfilter, dan melihat detail produk. Pengunjung perlu login sebagai pelanggan untuk menambahkan produk ke keranjang, memesan, dan checkout. Admin diarahkan ke panel pengelolaan.
- Pelanggan: login sebagai Nadia atau buat akun baru untuk menambahkan produk ke keranjang, melakukan checkout, dan melihat riwayat Pesanan Saya. Fitur keranjang, checkout, dan riwayat pesanan hanya tersedia bagi pelanggan yang sudah login.
- Admin: login sebagai admin dan buka empat tab di header untuk menguji Create, Read, Update, Delete, pencarian, serta pagination.

## 8. Forgot password dalam mode lokal

Konfigurasi contoh menggunakan `MAIL_MAILER=log`. Tautan reset password ditulis ke `storage/logs/laravel.log`, bukan dikirim ke email sungguhan. Untuk produksi, atur SMTP pada file `.env`.

## 9. GitHub

Buat repository GitHub untuk kelompok, lalu jalankan:

```bash
git init
git add .
git commit -m "Initial PurwoRasa Laravel 13 project"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

Ganti URL remote dengan repository kelompok. Setiap anggota sebaiknya membuat branch atau commit sesuai modul CRUD yang menjadi tanggung jawabnya. Jangan unggah file `.env` atau password produksi.
