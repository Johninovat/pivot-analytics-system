# Pivot Analytics — Laravel 12 + MySQL Tanpa Login

Aplikasi tugas besar/magang untuk menghitung, menyimpan, mengelola, dan melaporkan analisis **Pivot Point** dan **Fibonacci Retracement/Extension**. Sistem sengaja **tidak memakai login**: membuka `/` langsung diarahkan ke Dashboard.

## Stack

- PHP **8.2+**
- Laravel **12.x**
- MySQL / MariaDB
- Blade Template
- Eloquent ORM
- HTML5, CSS3, JavaScript vanilla
- Composer
- Laragon/XAMPP (opsional, untuk lingkungan lokal)

## Modul utama

1. **Dashboard analitik**
   - total kalkulasi, Pivot, Fibonacci, dan kalkulasi bulan berjalan;
   - grafik tren Pivot vs Fibonacci selama 6 bulan;
   - grafik instrumen yang paling sering dianalisis;
   - data dan activity log terbaru.
2. **Kalkulator Pivot & Fibonacci terpadu**
   - tab Pivot dan Fibonacci dalam satu tampilan seperti halaman referensi;
   - Pivot memakai input Open, High, Low, Close (rumus menggunakan H/L/C);
   - hasil P, R1-R3, S1-S3 tampil langsung tanpa menyimpan terlebih dahulu;
   - Fibonacci mendukung Uptrend / Downtrend, retracement 0%-100%, dan extension sampai 261.8%;
   - tombol Hitung, Reset, Unduh CSV, Unduh PDF/print, dan Simpan Histori;
   - tabel harga harian referensi dapat dipakai untuk mengisi form Pivot.
3. **Penyimpanan kalkulasi**
   - hasil Pivot/Fibonacci dapat disimpan ke MySQL;
   - Open disimpan untuk kalkulasi Pivot;
   - detail hasil tetap tersedia pada Histori dan Laporan.
4. **Master Instrumen (CRUD)**
   - tambah, baca, edit, hapus;
   - aktif/nonaktif;
   - menghitung jumlah histori per instrumen.
5. **Histori Perhitungan**
   - pencarian;
   - filter jenis, instrumen, dan tanggal;
   - detail hasil;
   - update catatan analisis;
   - delete histori.
6. **Laporan**
   - filter periode, instrumen, dan jenis;
   - ringkasan statistik;
   - print laporan;
   - export CSV UTF-8.
7. **Activity Log**
   - mencatat kalkulasi, CRUD instrumen, edit catatan, delete histori, dan export laporan;
   - pencarian/filter activity log;
   - menyimpan IP address dan timestamp.

## Struktur database

Tabel inti:

- `instruments`
- `calculations`
- `activity_logs`

Tidak ada tabel `users` dan tidak ada `user_id` pada data bisnis. Lihat `database/ERD.md`.

## Instalasi Windows

### 1. Pastikan versi PHP

```powershell
php -v
```

PHP 8.2.12 Anda kompatibel dengan project ini.

### 2. Install dependency

Dari folder project:

```powershell
composer install
```

Jika project belum memiliki `composer.lock`, Composer akan melakukan resolution dependency terlebih dahulu. Itu bukan error.

### 3. Buat file `.env`

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 4. Buat database

Di phpMyAdmin/HeidiSQL/MySQL:

```sql
CREATE DATABASE pivot_analytics_nologin
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Pastikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pivot_analytics_nologin
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migration dan seeder

Untuk instalasi baru:

```powershell
php artisan migrate --seed
```

Jika sebelumnya Anda pernah menjalankan versi project yang masih memiliki login/user, gunakan database development yang boleh di-reset lalu jalankan:

```powershell
php artisan migrate:fresh --seed
```

**Perintah `migrate:fresh` menghapus seluruh tabel/data pada database yang dipilih. Jangan gunakan pada database yang berisi data penting.**

### 6. Jalankan aplikasi

```powershell
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

Anda langsung masuk ke Dashboard, tanpa login atau register.

## Alur arsitektur

```text
Browser / Blade Form
        ↓
Laravel Route
        ↓
Form Request Validation
        ↓
Controller
        ↓
Calculation Service
        ↓
Eloquent Model
        ↓
MySQL
        ↓
Blade Dashboard / History / Report
```

### Kenapa Laravel tetap digunakan walaupun tanpa login?

Laravel tidak hanya untuk autentikasi. Pada project ini Laravel menangani routing, request validation, MVC, service layer, Eloquent ORM, migrations, seeding, pagination, filtering, database transaction flow, CSRF, dan struktur modular aplikasi.

## Keamanan dan batas penggunaan

Karena tidak ada autentikasi, seluruh CRUD dapat diakses oleh siapa pun yang dapat membuka aplikasi. Desain ini cocok untuk:

- aplikasi internal satu komputer;
- jaringan lokal terbatas;
- demonstrasi proyek magang/tugas besar.

Jika nanti aplikasi dipublikasikan ke internet, autentikasi/otorisasi sebaiknya ditambahkan kembali.

## Testing rumus

```powershell
php tests/formula_check.php
```

Setelah dependency tersedia:

```powershell
php artisan test
```


## Update tampilan Pivot & Fibonacci

Halaman `/pivot` dan `/fibonacci` sekarang menggunakan satu tampilan kalkulator terpadu. Tab awal mengikuti URL yang dibuka. Tombol **Hitung** bekerja langsung di browser untuk preview hasil, sedangkan **Simpan Histori** menjalankan validasi Laravel dan menyimpan hasil ke database.

Untuk database project yang **sudah pernah dimigrasikan sebelumnya**, jalankan:

```powershell
php artisan migrate
```

Migration baru akan menambahkan kolom `open` pada tabel `calculations` tanpa mereset data lama.

Tombol **Unduh PDF** menggunakan dialog print browser. Pilih printer **Save as PDF / Simpan sebagai PDF**.
