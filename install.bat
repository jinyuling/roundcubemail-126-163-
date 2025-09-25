@echo off
title Roundcube Webmail Installation

echo Roundcube Webmail Installation Script
echo =====================================

REM Check if PHP is available
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo Error: PHP is not installed or not in PATH
    echo Please install PHP 7.3 or higher and make sure it's in your PATH
    pause
    exit /b 1
)

REM Check if Composer is available
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo Error: Composer is not installed or not in PATH
    echo Please install Composer and make sure it's in your PATH
    pause
    exit /b 1
)

REM Install PHP dependencies
echo Installing PHP dependencies...
composer install --no-dev
if %errorlevel% neq 0 (
    echo Error: Failed to install PHP dependencies
    pause
    exit /b 1
)

echo PHP dependencies installed successfully

REM Set permissions for temp and logs directories
echo Setting directory permissions...
if exist "temp\" (
    icacls "temp" /grant Everyone:(OI)(CI)F /T >nul
    echo Set permissions for temp directory
)

if exist "logs\" (
    icacls "logs" /grant Everyone:(OI)(CI)F /T >nul
    echo Set permissions for logs directory
)

REM Initialize database
echo Initializing database...
php SQL/init_db.php
if %errorlevel% neq 0 (
    echo Error: Failed to initialize database
    pause
    exit /b 1
)

echo Database initialized successfully

REM Check configuration file
if not exist "config\config.inc.php" (
    echo Creating configuration file from sample...
    copy "config\config.inc.php.sample" "config\config.inc.php" >nul
    echo Configuration file created
)

echo.
echo Installation completed successfully!
echo.
echo Next steps:
echo 1. Make sure your web server is configured to serve the Roundcube directory
echo 2. Point your browser to http://your-server/installer/ to complete the installation
echo 3. After installation, remove the installer directory for security
echo 4. For 163/126 email support, the IMAP ID plugin is already enabled
echo.
pause