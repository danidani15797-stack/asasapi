# PERPUS API — Sistem Informasi Pengelolaan Data Buku

Aplikasi PHP native, PDO, MySQL/MariaDB, Bootstrap 5, Fetch API, SweetAlert2, PhpSpreadsheet, dan Dompdf. URL lokal yang dituju: `http://localhost/perpus_api/`.

## Rancangan dan struktur

`koneksi.php` membuka koneksi PDO dan memuat helper autentikasi; `config/auth.php` menyediakan proteksi sesi, CSRF, dan escaping HTML. `login.php`/`logout.php` mengatur autentikasi. `dashboard.php` menghitung statistik langsung dari database. `buku.php` berisi antarmuka; `data_json.php` menyajikan JSON, sedangkan `tambah.php`, `edit.php`, dan `hapus.php` adalah endpoint CRUD. Ekspor memakai `export_excel.php` dan `export_pdf.php`. SQL serta sepuluh buku contoh ada di `database/perpus_api.sql`.

```text
perpus_api/
├── index.php, login.php, logout.php, dashboard.php, buku.php
├── koneksi.php, data_json.php, tambah.php, edit.php, hapus.php
├── export_excel.php, export_pdf.php, style.css, script.js, composer.json
├── config/auth.php
├── database/perpus_api.sql
└── vendor/                 (dibuat Composer)
```

## Instalasi XAMPP

1. Salin folder proyek sebagai `C:\xampp\htdocs\perpus_api`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), pilih **Import**, lalu impor `database/perpus_api.sql`. File SQL membuat dan memakai database `db_api22`. Akun database default di `koneksi.php` adalah `root` tanpa password; sesuaikan jika konfigurasi lokal berbeda.
4. Pasang Composer (dan aktifkan ekstensi PHP `gd`, `mbstring`, `xml`, `zip` serta `fileinfo` bila diperlukan). Dari terminal pada folder proyek jalankan `composer install`. Pastikan Composer menggunakan PHP XAMPP, misalnya `C:\xampp\php\php.exe` di PATH.
5. Kunjungi `http://localhost/perpus_api/`.

**Akun demo:** `admin` / `password`. SQL menyimpan hash, bukan password teks. Untuk akun produksi, ubah password dan gunakan HTTPS serta rahasia database yang aman.

## Uji fitur

- Login salah/benar, akses `dashboard.php` tanpa sesi, dan logout.
- Dashboard: cocokkan empat statistik dan grafik dengan isi tabel SQL.
- Data buku: cari, filter kategori, ubah sorting, navigasi halaman, tambah/edit/hapus. Coba juga kode buku duplikat dan input tidak valid.
- API: buka `http://localhost/perpus_api/data_json.php`; hasilnya JSON array.
- Ekspor dari halaman data buku; cek `data_buku.xlsx` dan `laporan_data_buku.pdf`.
- Pastikan semua aksi perubahan menolak token CSRF yang tidak sesuai.

## Pemecahan masalah

- **Koneksi database gagal:** pastikan MySQL hidup, database telah diimpor, dan host/user/password `koneksi.php` cocok.
- **Composer/ekspor gagal:** cek Composer, `vendor/autoload.php`, ekstensi PHP yang dibutuhkan, lalu jalankan kembali `composer install`.
- **Halaman putih:** aktifkan `display_errors` hanya untuk debugging lokal dan periksa log Apache/PHP di XAMPP.
- **404:** pastikan folder bernama `perpus_api` berada tepat di `htdocs` dan URL tidak salah.
- **CSS/ikon/CDN tidak muncul:** UI mengambil Bootstrap, Font Awesome, Chart.js, SweetAlert2, dan font Google dari CDN; pastikan koneksi internet tersedia.
