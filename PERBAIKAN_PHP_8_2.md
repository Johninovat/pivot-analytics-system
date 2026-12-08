# Kompatibilitas PHP 8.2

Versi project ini menggunakan:

- PHP `^8.2`
- Laravel `^12.0`
- PHPUnit `^11.5.3`

Dengan PHP 8.2.12, gunakan:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Project ini **tidak memakai login**. URL `/` langsung menuju `/dashboard`.
