@echo off
setlocal
cd /d "%~dp0"
title SPK Zakat Al Muhajirin
set "PHPEXE=php\php.exe"
if not exist "%PHPEXE%" set "PHPEXE=php"

if not exist ".env" (
    copy /y ".env.masjid" ".env" >nul
    "%PHPEXE%" artisan key:generate --force
)
if not exist "database\database.sqlite" type nul > "database\database.sqlite"
"%PHPEXE%" artisan migrate --force
if errorlevel 1 (
    echo.
    echo Gagal menyiapkan database. Hubungi pengembang.
    pause
    exit /b 1
)

echo.
echo ============================================================
echo  SPK Zakat Al Muhajirin berjalan di http://127.0.0.1:8000
echo  Jangan tutup jendela ini selama aplikasi dipakai.
echo  Untuk berhenti, tutup jendela ini.
echo ============================================================
echo.
if not defined SPK_NO_BROWSER start "" "http://127.0.0.1:8000"
"%PHPEXE%" artisan serve --host=127.0.0.1 --port=8000
pause
