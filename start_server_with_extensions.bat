@echo off
REM 启动 Roundcube Webmail 服务器并确保所有必要的 PHP 扩展都已加载

echo 正在启动 Roundcube Webmail 服务器...
echo 确保以下 PHP 扩展已启用:
echo - openssl
echo - mbstring
echo - pdo_mysql
echo - intl
echo - imap

REM 切换到项目目录
cd /d "C:\Users\Administrator\Desktop\roundcubemail-1.6.11"

REM 启动 PHP 内置服务器并手动加载必要的扩展
php -d extension_dir="C:\phpstudy_pro\Extensions\php\php8.2.9nts\ext" -d extension=openssl -d extension=mbstring -d extension=pdo_mysql -d extension=intl -d extension=imap -S localhost:8080 -t public_html

pause