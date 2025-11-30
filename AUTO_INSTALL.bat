@echo off
title SMK TI BADUNG - Auto Installation
color 0A

echo.
echo ============================================================
echo   SMK TI BADUNG News Portal - Automatic Installation
echo ============================================================
echo.

REM Check if Composer is installed
where composer >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Composer belum terinstall!
    echo.
    echo Silakan install Composer terlebih dahulu:
    echo 1. Download: https://getcomposer.org/Composer-Setup.exe
    echo 2. Install dengan PHP Path: C:\xampp\php\php.exe
    echo 3. Restart terminal dan jalankan script ini lagi
    echo.
    pause
    exit /b 1
)

REM Check if Node.js is installed
where node >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Node.js belum terinstall!
    echo.
    echo Silakan install Node.js terlebih dahulu:
    echo Download: https://nodejs.org/
    echo.
    pause
    exit /b 1
)

echo [OK] Composer terdeteksi
echo [OK] Node.js terdeteksi
echo.
echo Memulai instalasi...
echo.

REM Step 1: Install Laravel core
echo ============================================================
echo [1/9] Installing Laravel Core Dependencies...
echo ============================================================
call composer install
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal install Laravel core
    pause
    exit /b 1
)

REM Step 2: Copy .env
echo.
echo ============================================================
echo [2/9] Setting up environment configuration...
echo ============================================================
if not exist .env (
    copy .env.example .env
    echo [OK] .env file created
)

REM Step 3: Generate app key
echo.
echo ============================================================
echo [3/9] Generating application key...
echo ============================================================
php artisan key:generate

REM Step 4: Install additional packages
echo.
echo ============================================================
echo [4/9] Installing additional PHP packages...
echo ============================================================
call composer require laravel/breeze
call composer require spatie/laravel-permission
call composer require spatie/laravel-sluggable  
call composer require intervention/image
call composer require laravel/scout
call composer require meilisearch/meilisearch-php
call composer require livewire/livewire

REM Step 5: Install Breeze
echo.
echo ============================================================
echo [5/9] Installing Laravel Breeze...
echo ============================================================
php artisan breeze:install blade --dark

REM Step 6: Install NPM packages
echo.
echo ============================================================
echo [6/9] Installing NPM dependencies...
echo ============================================================
call npm install

REM Step 7: Setup database
echo.
echo ============================================================
echo [7/9] Setting up database...
echo ============================================================
echo.
echo PERHATIAN: Pastikan MySQL sudah running di XAMPP!
echo.
set /p DB_NAME="Masukkan nama database [portal_berita_sekolah]: " || set DB_NAME=portal_berita_sekolah
set /p DB_USER="Masukkan username MySQL [root]: " || set DB_USER=root
set /p DB_PASS="Masukkan password MySQL [kosong jika tidak ada]: "

REM Update .env file
powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=.*', 'DB_DATABASE=%DB_NAME%' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'DB_USERNAME=.*', 'DB_USERNAME=%DB_USER%' | Set-Content .env"
if defined DB_PASS (
    powershell -Command "(Get-Content .env) -replace 'DB_PASSWORD=.*', 'DB_PASSWORD=%DB_PASS%' | Set-Content .env"
)

REM Create database
echo.
echo Creating database...
C:\xampp\mysql\bin\mysql.exe -u%DB_USER% -p%DB_PASS% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

REM Step 8: Run migrations and seeders
echo.
echo ============================================================
echo [8/9] Running migrations and seeding data...
echo ============================================================
php artisan migrate --force
php artisan db:seed --force

REM Step 9: Finalize setup
echo.
echo ============================================================
echo [9/9] Finalizing setup...
echo ============================================================
php artisan storage:link
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo.
echo ============================================================
echo   INSTALLATION COMPLETE!
echo ============================================================
echo.
echo Aplikasi berhasil terinstall!
echo.
echo Login Credentials:
echo   Admin: admin@smktibadung.sch.id / password
echo   User:  user@smktibadung.sch.id / password
echo.
echo Untuk menjalankan aplikasi:
echo   1. Buka terminal baru
echo   2. Jalankan: cd c:\xampp\htdocs\portal_berita_sekolah
echo   3. Jalankan: php artisan serve
echo   4. Buka terminal lain dan jalankan: npm run dev
echo   5. Akses: http://localhost:8000
echo.
echo ============================================================
pause
