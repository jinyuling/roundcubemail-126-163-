@echo off
echo Fixing php.ini file...

REM Backup the original php.ini file
copy "C:\phpstudy_pro\Extensions\php\php8.2.9nts\php.ini" "C:\phpstudy_pro\Extensions\php\php8.2.9nts\php.ini.backup"

REM Create a new php.ini file with correct configuration
(
echo [MemCache]
echo extension=php_memcache
echo [OPCache]
echo zend_extension=php_opcache
echo opcache.enable=1
echo opcache.enable_cli=1
echo opcache.memory_consumption=128
echo opcache.interned_strings_buffer=8
echo opcache.max_accelerated_files=10000
echo opcache.max_wasted_percentage=5
echo opcache.revalidate_freq=60
echo opcache.use_cwd=1
echo opcache.validate_timestamps=1
echo opcache.save_comments=1
echo opcache.enable_file_override=Off
echo opcache.fast_shutdown=1
echo opcache.mmap_base=0x20000000
echo [PHP]
echo extension=php_zip
echo memory_limit=512M
echo upload_max_filesize=25M
echo post_max_size=25M
echo display_errors=Off
echo display_startup_errors=Off
echo log_errors=On
echo track_errors=Off
echo html_errors=On
echo allow_url_fopen=On
echo allow_url_include=Off
echo [Redis]
echo extension=php_redis
echo [SourceGuardian]
echo extension=php_ixed
echo [WinCache]
echo extension=php_wincache
echo [Xdebug]
echo zend_extension=C:/phpstudy_pro/Extensions/php/php8.2.9nts/ext/php_xdebug.dll
echo xdebug.collect_params=1
echo xdebug.collect_return=1
echo xdebug.auto_trace=Off
echo xdebug.trace_output_dir=C:/phpstudy_pro/Extensions/php_log/php8.2.9nts.xdebug.trace
echo xdebug.profiler_enable=Off
echo xdebug.profiler_output_dir=C:/phpstudy_pro/Extensions/php_log/php8.2.9nts.xdebug.profiler
echo xdebug.remote_enable=Off
echo xdebug.remote_host=localhost
echo xdebug.remote_port=9000
echo xdebug.remote_handler=dbgp
echo [ZendLoader]
echo zend_extension=C:/phpstudy_pro/Extensions/php/php8.2.9nts/ext/php_ZendLoader.dll
echo zend_loader.enable=On
echo zend_loader.disable_licensing=Off
echo zend_loader.obfuscation_level_support=3
echo [ionCube]
echo zend_extension=php_ioncube_loader
echo extension=php_openssl
echo extension=php_mbstring
echo extension=php_pdo_mysql
echo extension=php_intl
) > "C:\phpstudy_pro\Extensions\php\php8.2.9nts\php.ini"

echo php.ini file has been fixed!
pause