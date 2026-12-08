# Perbaikan `php artisan serve`

Penyebab utama bila muncul:

```text
Failed opening required 'vendor/autoload.php'
```

adalah folder `vendor` belum dibuat. ZIP project Laravel tidak menyertakan dependency Composer.

## Cara termudah

1. Pastikan **Apache tidak wajib**, tetapi **MySQL XAMPP harus Start**.
2. Buka folder project.
3. Jalankan `START_PROJECT.bat`.

Launcher akan:
- memeriksa PHP;
- menjalankan `composer install` jika `vendor` belum ada;
- membersihkan cache Laravel;
- membuat database `pivot_analytics_nologin` bila belum ada;
- menjalankan migration;
- membuka server Laravel di `127.0.0.1:8000`.

## Manual

```powershell
composer install
php artisan optimize:clear
php artisan migrate
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000/pivot
```

### Catatan PHP
`composer.json` dikunci dengan platform PHP **8.2.12** agar Composer tidak memilih dependency yang hanya kompatibel dengan PHP versi lebih baru.
