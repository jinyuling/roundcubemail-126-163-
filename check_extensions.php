<?php
// 检查必要的 PHP 扩展是否已加载

echo "检查 Roundcube Webmail 所需的 PHP 扩展...\n\n";

$required_extensions = [
    'openssl' => 'OpenSSL 支持',
    'mbstring' => '多字节字符串支持',
    'pdo_mysql' => 'PDO MySQL 支持',
    'intl' => '国际化支持',
    'json' => 'JSON 支持',
    'session' => '会话支持',
    'dom' => 'DOM 支持',
    'xml' => 'XML 支持',
    'imap' => 'IMAP 支持'
];

$missing_extensions = [];

foreach ($required_extensions as $extension => $description) {
    if (extension_loaded($extension)) {
        echo "✓ $description ($extension) 已启用\n";
    } else {
        echo "✗ $description ($extension) 未启用\n";
        $missing_extensions[] = $extension;
    }
}

echo "\n";

if (empty($missing_extensions)) {
    echo "所有必需的扩展都已启用！\n";
} else {
    echo "以下扩展缺失：\n";
    foreach ($missing_extensions as $extension) {
        echo "- $extension\n";
    }
    echo "\n请确保在 php.ini 中启用这些扩展。\n";
}

// 检查 SMTP 和 IMAP 配置
echo "\n检查配置文件...\n";

$config_file = __DIR__ . '/config/config.inc.php';
if (file_exists($config_file)) {
    echo "✓ 配置文件存在\n";
    
    // 检查配置内容
    $config_content = file_get_contents($config_file);
    
    // 检查 SMTP 配置
    if (strpos($config_content, 'smtp_host') !== false) {
        echo "✓ SMTP 配置存在\n";
    } else {
        echo "✗ SMTP 配置缺失\n";
    }
    
    // 检查 IMAP 配置
    if (strpos($config_content, 'default_host') !== false) {
        echo "✓ IMAP 配置存在\n";
    } else {
        echo "✗ IMAP 配置缺失\n";
    }
} else {
    echo "✗ 配置文件不存在\n";
}
?>