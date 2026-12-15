# PurwoRasa — Etalase Oleh-Oleh Khas Purworejo

Aplikasi untuk menampilkan katalog dan mengelola produk oleh-oleh khas Purworejo. Proyek menggunakan **Laravel 13**, **Blade**, **Tailwind CSS**, dan **JavaScript** untuk interaksi halaman. Tidak menggunakan Livewire, Vue.js, atau package engine lain.

## Fitur

- Etalase produk dengan pencarian, filter kategori, dan detail produk. Pengunjung tanpa login hanya dapat melihat katalog, sedangkan pelanggan yang sudah login dapat menambahkan produk ke keranjang, memesan langsung, dan melakukan checkout.
- Autentikasi kelompok: daftar pelanggan, login dengan pilihan jenis akun, lupa password, reset password, dan logout.
- Dua jenis akun: admin dan pelanggan. Pendaftaran mandiri hanya membuat akun pelanggan, sedangkan akun admin disediakan melalui data seeder.
- Empat modul CRUD terpisah pada area admin: Produk, Mitra UMKM, Pesanan, dan Pelanggan. Setiap halaman index menampilkan tabel, pencarian, dan pagination.
- Area admin hanya digunakan untuk pengelolaan data dan tidak menampilkan navigasi ke etalase maupun checkout.
- Pelanggan dapat melihat daftar pesanan yang sudah tercatat pada akunnya. Akses keranjang, checkout, dan riwayat pesanan dibatasi khusus untuk akun pelanggan yang sudah login; admin hanya mengakses panel pengelolaan.

## Pembagian modul individu (contoh untuk kelompok)

1. Mahasiswa 1: CRUD Produk.
2. Mahasiswa 2: CRUD Mitra UMKM.
3. Mahasiswa 3: CRUD Pesanan.
4. Mahasiswa 4 (bila ada): CRUD Pelanggan.

Untuk kelompok 3 orang, pilih tiga modul CRUD berbeda. Fitur autentikasi merupakan bagian kelompok, bukan pengganti bagian CRUD individu.

## Persyaratan lokal

- PHP 8.3 atau lebih baru, Composer, dan MySQL/MariaDB (misalnya XAMPP atau Laragon).
- Ekstensi PHP umum Laravel, termasuk `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, dan `ctype`.
- Browser dengan koneksi internet untuk memuat Tailwind CSS dan Google Fonts melalui CDN.

Lihat `PANDUAN_MENJALANKAN.md` untuk langkah instalasi.
