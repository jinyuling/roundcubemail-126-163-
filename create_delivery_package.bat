@echo off
chcp 65001 >nul
setlocal enabledelayedexpansion

echo Creating Roundcube Webmail delivery package...

REM Set the package name
set PACKAGE_NAME=roundcubemail-delivery-package.zip
set TEMP_DIR=%TEMP%\roundcube_delivery

echo Current directory: %CD%
echo Package name: %PACKAGE_NAME%
echo Temp directory: %TEMP_DIR%

REM Remove existing package and temp directory if they exist
if exist "%PACKAGE_NAME%" (
    echo Deleting existing package...
    del "%PACKAGE_NAME%"
)
if exist "%TEMP_DIR%" (
    echo Deleting existing temp directory...
    rd /s /q "%TEMP_DIR%"
)

REM Create temporary directory structure
echo Creating temporary directory structure...
mkdir "%TEMP_DIR%"
mkdir "%TEMP_DIR%\roundcubemail"
mkdir "%TEMP_DIR%\roundcubemail\config"
mkdir "%TEMP_DIR%\roundcubemail\plugins"
mkdir "%TEMP_DIR%\roundcubemail\SQL"
mkdir "%TEMP_DIR%\roundcubemail\skins"
mkdir "%TEMP_DIR%\roundcubemail\public_html"

REM Copy main files and directories
echo Copying main files and directories...
xcopy ".\composer.json" "%TEMP_DIR%\roundcubemail\" /Y >nul
xcopy ".\composer.lock" "%TEMP_DIR%\roundcubemail\" /Y >nul
xcopy ".\index.php" "%TEMP_DIR%\roundcubemail\" /Y >nul
xcopy ".\README.md" "%TEMP_DIR%\roundcubemail\" /Y >nul
xcopy ".\INSTALL" "%TEMP_DIR%\roundcubemail\" /Y >nul
xcopy ".\CHANGELOG.md" "%TEMP_DIR%\roundcubemail\" /Y >nul
xcopy ".\UPGRADING" "%TEMP_DIR%\roundcubemail\" /Y >nul
xcopy ".\LICENSE" "%TEMP_DIR%\roundcubemail\" /Y >nul

REM Copy config directory
echo Copying config directory...
xcopy ".\config\*" "%TEMP_DIR%\roundcubemail\config\" /E /Y >nul

REM Copy plugins directory (only necessary plugins)
echo Copying plugins directory...
mkdir "%TEMP_DIR%\roundcubemail\plugins\imap_id"
xcopy ".\plugins\imap_id\*" "%TEMP_DIR%\roundcubemail\plugins\imap_id\" /E /Y >nul

REM Copy archive and zipdownload plugins (standard plugins)
mkdir "%TEMP_DIR%\roundcubemail\plugins\archive"
xcopy ".\plugins\archive\*" "%TEMP_DIR%\roundcubemail\plugins\archive\" /E /Y >nul

mkdir "%TEMP_DIR%\roundcubemail\plugins\zipdownload"
xcopy ".\plugins\zipdownload\*" "%TEMP_DIR%\roundcubemail\plugins\zipdownload\" /E /Y >nul

REM Copy SQL directory
echo Copying SQL directory...
xcopy ".\SQL\mysql.initial.sql" "%TEMP_DIR%\roundcubemail\SQL\" /Y >nul
xcopy ".\SQL\init_db.php" "%TEMP_DIR%\roundcubemail\SQL\" /Y >nul

REM Copy skins directory (only elastic skin)
echo Copying skins directory...
mkdir "%TEMP_DIR%\roundcubemail\skins\elastic"
xcopy ".\skins\elastic\*" "%TEMP_DIR%\roundcubemail\skins\elastic\" /E /Y >nul

REM Copy public_html directory
echo Copying public_html directory...
xcopy ".\public_html\*" "%TEMP_DIR%\roundcubemail\public_html\" /E /Y >nul

REM Copy documentation files using short names to avoid encoding issues
echo Copying documentation files...
copy ".\二次开发说明.md" "%TEMP_DIR%\roundcubemail\二次开发说明.md" /Y >nul
copy ".\部署说明.md" "%TEMP_DIR%\roundcubemail\部署说明.md" /Y >nul
copy ".\用户手册.md" "%TEMP_DIR%\roundcubemail\用户手册.md" /Y >nul
copy ".\final_test_plan.md" "%TEMP_DIR%\roundcubemail\final_test_plan.md" /Y >nul
copy ".\PROJECT_SUMMARY.md" "%TEMP_DIR%\roundcubemail\PROJECT_SUMMARY.md" /Y >nul

REM Copy utility scripts
echo Copying utility scripts...
copy ".\install.bat" "%TEMP_DIR%\roundcubemail\install.bat" /Y >nul
copy ".\install.sh" "%TEMP_DIR%\roundcubemail\install.sh" /Y >nul
copy ".\start_server_with_extensions.bat" "%TEMP_DIR%\roundcubemail\start_server_with_extensions.bat" /Y >nul
copy ".\check_extensions.php" "%TEMP_DIR%\roundcubemail\check_extensions.php" /Y >nul
copy ".\diagnose_smtp.php" "%TEMP_DIR%\roundcubemail\diagnose_smtp.php" /Y >nul

REM Create the zip package
echo Creating zip package...
cd /d "%TEMP_DIR%"
echo Current directory after cd: %CD%
powershell -command "Add-Type -AssemblyName System.IO.Compression.FileSystem; [System.IO.Compression.ZipFile]::CreateFromDirectory('%TEMP_DIR%\roundcubemail', '%TEMP_DIR%\%PACKAGE_NAME%')"

REM Check if the package was created
if exist "%TEMP_DIR%\%PACKAGE_NAME%" (
    echo Package created successfully in temp directory
) else (
    echo Failed to create package in temp directory
)

REM Copy the package to the main directory
echo Copying package to main directory...
copy "%TEMP_DIR%\%PACKAGE_NAME%" ".\%PACKAGE_NAME%" /Y

REM Check if the package was copied successfully
if exist ".\%PACKAGE_NAME%" (
    echo Package copied successfully to main directory
    echo Package size:
    for %%A in (".\%PACKAGE_NAME%") do echo %%~zA bytes
) else (
    echo Failed to copy package to main directory
)

REM Clean up temporary directory
echo Cleaning up...
cd /d "."
rd /s /q "%TEMP_DIR%"

echo.
echo Delivery package creation process completed.
echo Package name: %PACKAGE_NAME%
echo.

pause