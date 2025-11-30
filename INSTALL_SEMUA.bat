@echo off
title SMK TI BADUNG - Instalasi Otomatis
color 0A
cls

echo.
echo ============================================================
echo   INSTALASI OTOMATIS - SMK TI BADUNG NEWS PORTAL
echo ============================================================
echo.
echo Script ini akan membantu Anda install semua yang diperlukan
echo.
pause

REM Check Composer
echo.
echo [1/2] Checking Composer...
where composer >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Composer sudah terinstall!
    composer --version
) else (
    echo [!] Composer belum terinstall
    echo.
    echo Membuka halaman download Composer...
    echo Ikuti langkah ini:
    echo   1. Pilih PHP: C:\xampp\php\php.exe
    echo   2. Klik Next sampai selesai
    echo   3. RESTART PowerShell/CMD
    echo   4. Jalankan script ini lagi
    echo.
    start https://getcomposer.org/Composer-Setup.exe
    pause
    exit /b 1
)

REM Check Node.js
echo.
echo [2/2] Checking Node.js...
where node >nul 2>nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Node.js sudah terinstall!
    node --version
    npm --version
) else (
    echo [!] Node.js belum terinstall
    echo.
    echo Membuka halaman download Node.js...
    echo Ikuti langkah ini:
    echo   1. Download LTS version
    echo   2. Install dengan setting default
    echo   3. RESTART PowerShell/CMD
    echo   4. Jalankan script ini lagi
    echo.
    start https://nodejs.org/
    pause
    exit /b 1
)

echo.
echo ============================================================
echo   Semua prerequisites sudah terpenuhi!
echo   Lanjut ke instalasi Laravel...
echo ============================================================
echo.
pause

REM Cek composer.json
if not exist composer.json (
    echo [ERROR] File composer.json tidak ditemukan!
    echo Sepertinya Laravel belum di-setup.
    echo.
    echo Saya akan create Laravel project fresh...
    echo.
    
    cd ..
    
    echo Backup folder lama...
    if exist portal_berita_sekolah_old (
        rmdir /s /q portal_berita_sekolah_old
    )
    
    if exist portal_berita_sekolah (
        echo Copying files to backup...
        xcopy portal_berita_sekolah portal_berita_sekolah_backup /E /I /Y >nul
    )
    
    echo.
    echo Installing fresh Laravel...
    call composer create-project laravel/laravel portal_berita_sekolah_new
    
    echo.
    echo Copying custom files...
    xcopy portal_berita_sekolah_backup\app portal_berita_sekolah_new\app /E /I /Y >nul
    xcopy portal_berita_sekolah_backup\database portal_berita_sekolah_new\database /E /I /Y >nul
    xcopy portal_berita_sekolah_backup\routes portal_berita_sekolah_new\routes /E /I /Y >nul
    xcopy portal_berita_sekolah_backup\config portal_berita_sekolah_new\config /E /I /Y >nul
    xcopy portal_berita_sekolah_backup\resources portal_berita_sekolah_new\resources /E /I /Y >nul
    xcopy portal_berita_sekolah_backup\bootstrap portal_berita_sekolah_new\bootstrap /E /I /Y >nul
    copy portal_berita_sekolah_backup\tailwind.config.js portal_berita_sekolah_new\ >nul
    copy portal_berita_sekolah_backup\vite.config.js portal_berita_sekolah_new\ >nul
    copy portal_berita_sekolah_backup\postcss.config.js portal_berita_sekolah_new\ >nul
    copy portal_berita_sekolah_backup\package.json portal_berita_sekolah_new\ >nul
    
    cd portal_berita_sekolah_new
) else (
    echo [OK] composer.json ditemukan, melanjutkan instalasi...
)

echo.
echo ============================================================
echo [STEP 1/8] Installing Laravel Dependencies...
echo ============================================================
call composer install
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Gagal install Laravel dependencies
    pause
    exit /b 1
)

echo.
echo ============================================================
echo [STEP 2/8] Setting up Environment...
echo ============================================================
if not exist .env (
    copy .env.example .env
    echo [OK] .env file created
)

php artisan key:generate

echo.
echo ============================================================
echo [STEP 3/8] Installing Additional Packages...
echo ============================================================
call composer require laravel/breeze --dev
call composer require spatie/laravel-sluggable
call composer require intervention/image
call composer require laravel/scout

echo.
echo ============================================================
echo [STEP 4/8] Installing Breeze...
echo ============================================================
php artisan breeze:install blade --dark

echo.
echo ============================================================
echo [STEP 5/8] Installing NPM Dependencies...
echo ============================================================
call npm install

echo.
echo ============================================================
echo [STEP 6/8] Database Setup...
echo ============================================================
echo.
echo MYSQL INFO:
echo Default XAMPP: username=root, password=(kosong)
echo.
set /p DB_NAME="Nama database [portal_berita_sekolah]: " || set DB_NAME=portal_berita_sekolah

REM Update .env
powershell -Command "(Get-Content .env) -replace 'DB_DATABASE=.*', 'DB_DATABASE=%DB_NAME%' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'DB_USERNAME=.*', 'DB_USERNAME=root' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'DB_PASSWORD=.*', 'DB_PASSWORD=' | Set-Content .env"

echo Creating database...
C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE IF NOT EXISTS %DB_NAME%"

echo.
echo ============================================================
echo [STEP 7/8] Running Migrations and Seeders...
echo ============================================================
php artisan migrate:fresh --seed

echo.
echo ============================================================
echo [STEP 8/8] Final Setup...
echo ============================================================
php artisan storage:link
php artisan config:clear
php artisan cache:clear
call npm run build

echo.
echo ============================================================
echo   INSTALASI SELESAI!
echo ============================================================
echo.
echo Login Credentials:
echo   Admin: admin@smktibadung.sch.id / password
echo   User:  user@smktibadung.sch.id / password
echo.
echo Untuk menjalankan:
echo   1. Buka terminal: php artisan serve
echo   2. Buka browser: http://localhost:8000
echo.
echo Press any key to start server...
pause >nul

echo.
echo Starting Laravel server...
echo Tekan Ctrl+C untuk stop
echo.
php artisan serve

pause
