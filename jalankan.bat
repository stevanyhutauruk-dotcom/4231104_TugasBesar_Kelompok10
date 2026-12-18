@echo off
cd /d "%~dp0"
set "PHP=php"
where php >nul 2>nul || set "PHP=C:\xampp\php\php.exe"
"%PHP%" -v >nul 2>nul || (echo PHP tidak ditemukan. Pasang XAMPP dengan PHP 8.2 atau lebih baru. & pause & exit /b 1)
if not exist .env (
    copy .env.example .env >nul
    "%PHP%" artisan key:generate --force
)
"%PHP%" siapkan-database.php || (pause & exit /b 1)
echo.
echo Website berjalan di http://127.0.0.1:8000  (jangan tutup jendela ini)
start "" http://127.0.0.1:8000
"%PHP%" artisan serve
pause
