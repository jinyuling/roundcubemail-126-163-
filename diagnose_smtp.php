<?php
// SMTP 连接诊断脚本

echo "SMTP 连接诊断\n";
echo "==============\n\n";

// 加载配置
$config_file = 'config/config.inc.php';
if (file_exists($config_file)) {
    include $config_file;
    echo "✓ 配置文件加载成功\n\n";
} else {
    die("✗ 配置文件不存在: $config_file\n");
}

// 检查必要的配置项
echo "配置检查:\n";

// 检查 SMTP 主机配置
echo "1. SMTP 主机配置:\n";
if (isset($config['smtp_host']) && is_array($config['smtp_host'])) {
    foreach ($config['smtp_host'] as $key => $value) {
        echo "   $key => $value\n";
    }
} else {
    echo "   ✗ 未找到 SMTP 主机配置或配置格式不正确\n";
}

// 检查邮箱域名配置
echo "\n2. 邮箱域名配置:\n";
if (isset($config['mail_domain']) && is_array($config['mail_domain'])) {
    foreach ($config['mail_domain'] as $key => $value) {
        echo "   $key => $value\n";
    }
} else {
    echo "   ✗ 未找到邮箱域名配置或配置格式不正确\n";
}

// 检查 IMAP 主机配置
echo "\n3. IMAP 主机配置:\n";
if (isset($config['default_host']) && is_array($config['default_host'])) {
    foreach ($config['default_host'] as $key => $value) {
        echo "   $key => $value\n";
    }
} else {
    echo "   ✗ 未找到 IMAP 主机配置或配置格式不正确\n";
}

// 模拟连接测试
echo "\n\n连接测试:\n";
echo "==========\n";

// 测试 163 邮箱连接
echo "测试 163 邮箱连接:\n";
$imap_163 = 'imap.163.com';
$smtp_163 = isset($config['smtp_host'][$imap_163]) ? $config['smtp_host'][$imap_163] : '未找到';
echo "  IMAP 主机: $imap_163\n";
echo "  SMTP 主机: $smtp_163\n";

// 测试 126 邮箱连接
echo "\n测试 126 邮箱连接:\n";
$imap_126 = 'imap.126.com';
$smtp_126 = isset($config['smtp_host'][$imap_126]) ? $config['smtp_host'][$imap_126] : '未找到';
echo "  IMAP 主机: $imap_126\n";
echo "  SMTP 主机: $smtp_126\n";

// 检查网络连接
echo "\n\n网络连接检查:\n";
echo "==============\n";

function check_port_connectivity($host, $port, $timeout = 5) {
    $connection = @fsockopen($host, $port, $errno, $errstr, $timeout);
    if (is_resource($connection)) {
        fclose($connection);
        return true;
    }
    return false;
}

// 检查 163 SMTP 连接
echo "检查 smtp.163.com:465 连接:\n";
if (check_port_connectivity('smtp.163.com', 465)) {
    echo "  ✓ 可以连接到 smtp.163.com:465\n";
} else {
    echo "  ✗ 无法连接到 smtp.163.com:465\n";
}

// 检查 126 SMTP 连接
echo "\n检查 smtp.126.com:465 连接:\n";
if (check_port_connectivity('smtp.126.com', 465)) {
    echo "  ✓ 可以连接到 smtp.126.com:465\n";
} else {
    echo "  ✗ 无法连接到 smtp.126.com:465\n";
}

// 检查 IMAP 连接
echo "\n检查 imap.163.com:993 连接:\n";
if (check_port_connectivity('imap.163.com', 993)) {
    echo "  ✓ 可以连接到 imap.163.com:993\n";
} else {
    echo "  ✗ 无法连接到 imap.163.com:993\n";
}

echo "\n检查 imap.126.com:993 连接:\n";
if (check_port_connectivity('imap.126.com', 993)) {
    echo "  ✓ 可以连接到 imap.126.com:993\n";
} else {
    echo "  ✗ 无法连接到 imap.126.com:993\n";
}

echo "\n\n诊断建议:\n";
echo "==========\n";
echo "1. 确保您的防火墙或网络设置允许出站连接到 SMTP 端口(465)\n";
echo "2. 确保您的邮箱地址与 SMTP 服务器匹配:\n";
echo "   - @163.com 邮箱应使用 smtp.163.com\n";
echo "   - @126.com 邮箱应使用 smtp.126.com\n";
echo "3. 确认您使用的是授权码而不是邮箱密码\n";
echo "4. 检查您的网络是否可以正常访问上述服务器和端口\n";
echo "5. 如果问题仍然存在，请检查 logs/smtp.log 获取更详细的错误信息\n";

?>