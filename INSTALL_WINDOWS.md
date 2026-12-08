# Instalasi Windows — Laravel 12 + PHP 8.2 + MySQL

## 1. Ekstrak project

Contoh folder:

```text
C:\Users\John Inovat Sough D\pivot_analytics_laravel_no_login
```

Buka PowerShell pada folder tersebut.

## 2. Cek PHP dan Composer

```powershell
php -v
composer --version
```

PHP 8.2.12 sudah sesuai.

## 3. Install dependency

```powershell
composer install
```

Project memakai Laravel 12 karena Laravel 12 kompatibel dengan PHP 8.2.

## 4. Siapkan `.env`

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

## 5. Buat database baru

Nyalakan MySQL pada XAMPP/Laragon, lalu jalankan SQL:

```sql
CREATE DATABASE pivot_analytics_nologin
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Default `.env.example` sudah menggunakan:

```env
DB_DATABASE=pivot_analytics_nologin
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username/password jika MySQL Anda berbeda.

## 6. Buat tabel dan master data

```powershell
php artisan migrate --seed
```

Tabel utama yang terbentuk:

```text
instruments
calculations
activity_logs
```

Tidak ada tabel user/login.

## 7. Jalankan

```powershell
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

URL `/` otomatis menuju Dashboard. Tidak ada halaman login/register.

## Troubleshooting

### `could not find driver`
Aktifkan extension `pdo_mysql` pada `php.ini`, kemudian restart terminal/server.

### `Access denied for user 'root'`
Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`.

### Database tidak ditemukan
Pastikan `pivot_analytics_nologin` sudah dibuat dan nama di `.env` sama persis.

### Konfigurasi `.env` berubah tetapi Laravel masih membaca yang lama

```powershell
php artisan optimize:clear
```
