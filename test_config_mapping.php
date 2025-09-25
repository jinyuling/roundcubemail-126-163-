<?php
// 测试配置映射是否正确

require_once 'program/include/rcmail.php';

echo "测试配置映射...\n\n";

// 模拟不同的存储主机
$test_hosts = [
    'imap.163.com',
    'imap.126.com'
];

// 加载配置
$config_file = 'config/config.inc.php';
if (file_exists($config_file)) {
    include $config_file;
} else {
    die("配置文件不存在: $config_file\n");
}

echo "SMTP 主机配置:\n";
if (isset($config['smtp_host']) && is_array($config['smtp_host'])) {
    foreach ($config['smtp_host'] as $key => $value) {
        echo "  $key => $value\n";
    }
} else {
    echo "  未找到 SMTP 主机配置或配置格式不正确\n";
}

echo "\n邮箱域名配置:\n";
if (isset($config['mail_domain']) && is_array($config['mail_domain'])) {
    foreach ($config['mail_domain'] as $key => $value) {
        echo "  $key => $value\n";
    }
} else {
    echo "  未找到邮箱域名配置或配置格式不正确\n";
}

echo "\n用户名域名配置:\n";
if (isset($config['username_domain']) && is_array($config['username_domain'])) {
    foreach ($config['username_domain'] as $key => $value) {
        echo "  $key => $value\n";
    }
} else {
    echo "  未找到用户名域名配置或配置格式不正确\n";
}

echo "\n测试映射查找:\n";
foreach ($test_hosts as $host) {
    echo "存储主机: $host\n";
    
    // 检查 SMTP 映射
    if (isset($config['smtp_host'][$host])) {
        echo "  SMTP 服务器: " . $config['smtp_host'][$host] . "\n";
    } else {
        echo "  未找到 SMTP 服务器映射\n";
    }
    
    // 检查邮箱域名映射
    if (isset($config['mail_domain'][$host])) {
        echo "  邮箱域名: " . $config['mail_domain'][$host] . "\n";
    } else {
        echo "  未找到邮箱域名映射\n";
    }
    
    echo "\n";
}

echo "配置测试完成。\n";
echo "请确保上述映射正确无误，特别是对于 126 邮箱应该映射到 imap.126.com 和 smtp.126.com。\n";
?>