@echo off
set PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;C:\laragon\bin\composer;%PATH%
cd /d "%~dp0"
echo Starting Absensi Security GPA...
php artisan serve --host=127.0.0.1 --port=8000
