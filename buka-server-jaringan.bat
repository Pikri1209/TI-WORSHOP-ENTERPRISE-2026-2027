@echo off
cd /D "%~dp0"
cls
echo ====================================================================
echo   2TAK-ORI MARKETPLACE - SERVER AKSES MULTI-PERANGKAT (LAN / WIFI)
echo ====================================================================
echo.
echo Pastikan HP / Laptop lain terhubung ke Wi-Fi yang SAMA
echo (atau nyalakan Mobile Hotspot laptop dan sambungkan HP ke hotspot).
echo.
echo Alamat yang bisa dibuka dari perangkat lain:
powershell -NoProfile -Command "Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.IPAddress -ne '127.0.0.1' -and $_.PrefixOrigin -ne 'WellKnown' -and $_.InterfaceAlias -notlike '*Loopback*' } | ForEach-Object { Write-Host ('  -> http://' + $_.IPAddress + ':8000  (' + $_.InterfaceAlias + ')') -ForegroundColor Cyan }"
echo.
echo Alamat di laptop ini sendiri:
echo   -^> http://127.0.0.1:8000
echo.
echo Jangan tutup jendela ini selama perangkat lain sedang mengakses web.
echo ====================================================================
echo.
if exist "C:\xampp\apache\bin\httpd.exe" if exist "%~dp0storage\framework\server\httpd.conf" (
    "C:\xampp\apache\bin\httpd.exe" -f "%~dp0storage\framework\server\httpd.conf"
) else (
    php -d extension=gd -d zend_extension=php_opcache.dll -d opcache.enable=1 artisan serve --host=0.0.0.0 --port=8000
)
pause
