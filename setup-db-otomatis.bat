@echo off
chcp 65001 >nul
title WMS BELIA - Setup Database MySQL via Terminal
color 0A
cd /d "%~dp0"

echo ╔══════════════════════════════════════════════════════════╗
echo ║       WMS BELIA - SETUP DATABASE MYSQL OTOMATIS           ║
echo ╚══════════════════════════════════════════════════════════╝
echo.
echo Pastikan MySQL Laragon sedang JALAN (hijau).
echo Tekan tombol apa saja untuk mulai...
pause >nul
echo.

echo ============================================================
echo  [1/6] Membuat database wms_belia di MySQL...
echo ============================================================
mysql -u root -e "CREATE DATABASE IF NOT EXISTS wms_belia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
if errorlevel 1 (
    echo  X GAGAL! MySQL belum jalan atau password root tidak kosong.
    echo  Solusi: Jalankan MySQL di Laragon, atau edit DB_PASSWORD di .env
    pause
    exit /b 1
)
echo  OK - Database wms_belia berhasil dibuat.
echo.

echo ============================================================
echo  [2/6] Verifikasi database...
echo ============================================================
mysql -u root -e "SHOW DATABASES LIKE 'wms_belia';"
echo.

echo ============================================================
echo  [3/6] Siapkan file .env...
echo ============================================================
if not exist ".env" (
    if exist ".env.example.laragon" (
        copy ".env.example.laragon" ".env" >nul
        echo  OK - .env dibuat dari template Laragon.
    ) else (
        copy ".env.example" ".env" >nul
        echo  OK - .env dibuat dari template default.
    )
) else (
    echo  File .env sudah ada.
)
echo.

echo ============================================================
echo  [4/6] Generate application key...
echo ============================================================
call php artisan key:generate --force
echo.

echo ============================================================
echo  [5/6] Install dependency (jika belum)...
echo ============================================================
if not exist "vendor\autoload.php" (
    echo  composer install sedang berjalan...
    echo  Abaikan pesan "Deprecation Notice" - itu AMAN.
    call composer install --no-interaction
) else (
    echo  Vendor sudah ada, melewati composer install.
)
if not exist "node_modules" (
    echo  npm install sedang berjalan...
    call npm install
) else (
    echo  Node modules sudah ada, melewati npm install.
)
call npm run build 2>nul
echo.

echo ============================================================
echo  [6/6] Migrasi database + isi data demo...
echo ============================================================
echo  Proses ini akan membuat semua tabel + data demo...
echo ------------------------------------------------------------
call php artisan migrate:fresh --seed
if errorlevel 1 (
    echo.
    echo  X MIGRASI GAGAL!
    echo  Periksa apakah MySQL sudah jalan dan database wms_belia ada.
    pause
    exit /b 1
)
echo.

echo ╔══════════════════════════════════════════════════════════╗
echo ║                    SELESAI!                               ║
echo ╠══════════════════════════════════════════════════════════╣
echo ║                                                          ║
echo ║  Database + tabel + data demo sudah siap.                ║
echo ║                                                          ║
echo ║  Sekarang jalankan aplikasi:                             ║
echo ║     php artisan serve                                   ║
echo ║                                                          ║
echo ║  Buka browser ke:                                        ║
echo ║     http://localhost:8000                                ║
echo ║                                                          ║
echo ║  Login:                                                  ║
echo ║     admin  /  password                                   ║
echo ║                                                          ║
echo ╚══════════════════════════════════════════════════════════╝
echo.
pause
