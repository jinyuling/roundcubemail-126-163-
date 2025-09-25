<?php
// 测试 SMTP 配置是否正确

// 包含 Roundcube 配置
require_once 'config/config.inc.php';

echo "测试 SMTP 配置...\n\n";

// 检查 smtp_host 配置
if (isset($config['smtp_host'])) {
    echo "SMTP 主机配置:\n";
    if (is_array($config['smtp_host'])) {
        foreach ($config['smtp_host'] as $key => $value) {
            echo "  $key => $value\n";
        }
    } else {
        echo "  " . $config['smtp_host'] . "\n";
    }
} else {
    echo "SMTP 主机配置缺失\n";
}

// 检查 mail_domain 配置
if (isset($config['mail_domain'])) {
    echo "\n邮件域配置:\n";
    if (is_array($config['mail_domain'])) {
        foreach ($config['mail_domain'] as $key => $value) {
            echo "  $key => $value\n";
        }
    } else {
        echo "  " . $config['mail_domain'] . "\n";
    }
} else {
    echo "\n邮件域配置缺失\n";
}

// 模拟测试 SMTP 配置查找
echo "\n模拟测试 SMTP 配置查找:\n";

$test_hosts = ['imap.163.com', 'imap.126.com', 'localhost'];

foreach ($test_hosts as $host) {
    echo "测试主机: $host\n";
    
    if (is_array($config['smtp_host']) && array_key_exists($host, $config['smtp_host'])) {
        echo "  找到 SMTP 配置: " . $config['smtp_host'][$host] . "\n";
    } else {
        echo "  未找到 SMTP 配置\n";
    }
}

echo "\n配置测试完成。\n";
?>