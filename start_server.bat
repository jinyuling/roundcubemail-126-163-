@echo off
echo Starting Roundcube Webmail Server...
echo ====================================

REM 启动 PHP 内置服务器，使用正确的扩展目录并显式加载必需扩展
php -d extension_dir="C:\phpstudy_pro\Extensions\php\php8.2.9nts\ext" -d extension=intl -d extension=mbstring -d extension=pdo_mysql -d extension=openssl -d extension=imap -S localhost:8080 -t public_html/

echo.
echo Server started at http://localhost:8080
echo Press Ctrl+C to stop the server