@echo off
setlocal
cd /d "%~dp0"

echo ===============================================
echo  PIVOT ANALYTICS - START PROJECT
echo ===============================================
echo.

where php >nul 2>nul
if errorlevel 1 (
  echo [ERROR] PHP tidak ditemukan di PATH.
  echo Buka terminal XAMPP atau tambahkan folder PHP ke PATH.
  pause
  exit /b 1
)

for /f "tokens=*" %%i in ('php -r "echo PHP_VERSION;"') do set PHPVER=%%i
echo [OK] PHP %PHPVER%

php -r "exit(version_compare(PHP_VERSION,'8.2.0','>=') && version_compare(PHP_VERSION,'8.5.0','<') ? 0 : 1);"
if errorlevel 1 (
  echo [ERROR] Project membutuhkan PHP 8.2 - 8.4.
  pause
  exit /b 1
)

if not exist ".env" (
  copy /Y ".env.example" ".env" >nul
  echo [OK] .env dibuat dari .env.example
)

if not exist "vendor\autoload.php" (
  echo [INFO] Folder vendor belum ada. Menjalankan composer install...
  where composer >nul 2>nul
  if errorlevel 1 (
    echo [ERROR] Composer tidak ditemukan di PATH.
    echo Jalankan: composer install
    echo Setelah berhasil, jalankan START_PROJECT.bat lagi.
    pause
    exit /b 1
  )
  composer install --no-interaction
  if errorlevel 1 (
    echo [ERROR] composer install gagal. Lihat pesan Composer di atas.
    pause
    exit /b 1
  )
)

echo [OK] vendor/autoload.php tersedia.

php artisan optimize:clear
if errorlevel 1 (
  echo [ERROR] Laravel gagal bootstrap. Lihat pesan di atas.
  pause
  exit /b 1
)

php -r "try{$pdo=new PDO('mysql:host=127.0.0.1;port=3306','root','');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$pdo->exec('CREATE DATABASE IF NOT EXISTS pivot_analytics_nologin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');echo '[OK] Database pivot_analytics_nologin siap.'.PHP_EOL;}catch(Throwable $e){fwrite(STDERR,'[ERROR] MySQL belum siap: '.$e->getMessage().PHP_EOL);exit(1);}"
if errorlevel 1 (
  echo.
  echo Pastikan MySQL XAMPP sudah START dan port 3306 aktif.
  pause
  exit /b 1
)

php artisan migrate --force
if errorlevel 1 (
  echo [ERROR] Migrasi database gagal. Lihat pesan di atas.
  pause
  exit /b 1
)

echo.
echo ===============================================
echo  SERVER: http://127.0.0.1:8000
echo  CALCULATOR: http://127.0.0.1:8000/pivot
echo ===============================================
echo Tekan Ctrl+C untuk menghentikan server.
echo.
php artisan serve --host=127.0.0.1 --port=8000
pause
