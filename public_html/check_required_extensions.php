<?php
// 检查 Roundcube 运行所必需的 PHP 扩展

echo "<h1>Roundcube 必需扩展检查</h1>";

$required_extensions = [
    'intl' => '国际化支持 (IDNA)',
    'mbstring' => '多字节字符串支持',
    'pdo_mysql' => 'PDO MySQL 支持',
    'openssl' => 'OpenSSL 支持',
    'json' => 'JSON 支持',
    'session' => '会话支持',
    'dom' => 'DOM 支持',
    'xml' => 'XML 支持',
    'imap' => 'IMAP 支持'
];

echo "<h2>必需扩展检查结果：</h2>";
$all_loaded = true;

foreach ($required_extensions as $extension => $description) {
    if (extension_loaded($extension)) {
        echo "<p style='color: green;'>✓ $description ($extension) 已启用</p>";
    } else {
        echo "<p style='color: red;'>✗ $description ($extension) 未启用</p>";
        $all_loaded = false;
    }
}

if ($all_loaded) {
    echo "<p style='color: green; font-weight: bold;'>所有必需扩展都已正确加载！</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>一些必需扩展未加载，Roundcube 可能无法正常工作。</p>";
}

// 特别检查 intl 扩展的 IDNA 常量
echo "<h2>Intl 扩展详细检查：</h2>";
if (extension_loaded('intl')) {
    if (defined('INTL_IDNA_VARIANT_UTS46')) {
        echo "<p style='color: green;'>✓ INTL_IDNA_VARIANT_UTS46 常量已定义</p>";
    } else {
        echo "<p style='color: red;'>✗ INTL_IDNA_VARIANT_UTS46 常量未定义</p>";
    }
    
    if (function_exists('idn_to_ascii')) {
        echo "<p style='color: green;'>✓ idn_to_ascii 函数可用</p>";
    } else {
        echo "<p style='color: red;'>✗ idn_to_ascii 函数不可用</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Intl 扩展未加载</p>";
}

// 显示所有已加载的扩展
echo "<h2>所有已加载的扩展：</h2>";
$extensions = get_loaded_extensions();
sort($extensions);
foreach ($extensions as $extension) {
    echo "<p>$extension</p>";
}
?>