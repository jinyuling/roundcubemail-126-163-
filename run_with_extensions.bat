@echo off
echo Running PHP with required extensions for Roundcube...
echo ====================================================

REM 使用所有必要的扩展运行 PHP 命令
php -d extension=C:\phpstudy_pro\Extensions\php\php8.2.9nts\ext\php_pdo_mysql.dll -d extension=C:\phpstudy_pro\Extensions\php\php8.2.9nts\ext\php_mbstring.dll -d extension=C:\phpstudy_pro\Extensions\php\php8.2.9nts\ext\php_openssl.dll %*

echo.
echo Command completed.