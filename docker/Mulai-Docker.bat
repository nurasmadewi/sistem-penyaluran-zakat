@echo off
setlocal
cd /d "%~dp0"
title Sistem Penyaluran Zakat Al Muhajirin (Docker)

docker info >nul 2>&1
if errorlevel 1 (
    echo Docker belum berjalan. Buka aplikasi Docker Desktop, tunggu sampai siap, lalu jalankan berkas ini lagi.
    pause
    exit /b 1
)

echo Menyalakan Sistem Penyaluran Zakat Al Muhajirin...
docker compose up -d --build
if errorlevel 1 (
    echo.
    echo Gagal menyalakan aplikasi. Hubungi pengembang.
    pause
    exit /b 1
)

echo.
echo Aplikasi berjalan di http://127.0.0.1:8000
echo Untuk berhenti, jalankan Berhenti-Docker.bat
if not defined SPK_NO_BROWSER (
    timeout /t 4 /nobreak >nul
    start "" "http://127.0.0.1:8000"
)
pause
