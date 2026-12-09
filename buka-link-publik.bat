@echo off
cd /D "%~dp0"
cls
echo ====================================================================
echo   2TAK-ORI MARKETPLACE - BUAT LINK PUBLIK INTERNET (HTTPS CEPAT)
echo ====================================================================
echo.
echo Menjalankan web server multi-thread di latar belakang (port 8000)...
if exist "C:\xampp\apache\bin\httpd.exe" if exist "%~dp0storage\framework\server\httpd.conf" (
    start "Apache Server 2TAK-ORI" /MIN cmd /C "C:\xampp\apache\bin\httpd.exe -f "%~dp0storage\framework\server\httpd.conf""
) else (
    start "Laravel Server 2TAK-ORI" /MIN cmd /C "php -d extension=gd -d zend_extension=php_opcache.dll -d opcache.enable=1 artisan serve --host=0.0.0.0 --port=8000"
)
timeout /t 2 /nobreak >nul
echo.
if exist "C:\Program Files (x86)\cloudflared\cloudflared.exe" (
    echo Menghubungkan ke Cloudflare Tunnel ^(stabil ^& cepat^)...
    echo Salin link https://....trycloudflare.com yang muncul di bawah!
    echo Jangan tutup jendela ini selama website diakses dari perangkat lain.
    echo ====================================================================
    echo.
    "C:\Program Files (x86)\cloudflared\cloudflared.exe" tunnel --url http://127.0.0.1:8000
) else (
    echo Menghubungkan ke tunnel publik localhost.run...
    echo Salin link https://... yang muncul di bawah untuk dikirim ke device lain!
    echo ====================================================================
    echo.
    ssh -o StrictHostKeyChecking=no -o ServerAliveInterval=30 -R 80:127.0.0.1:8000 nokey@localhost.run
)
pause
