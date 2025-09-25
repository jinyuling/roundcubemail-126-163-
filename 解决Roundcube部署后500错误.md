# 解决Roundcube部署后出现500 Internal Server Error的详细方案

## 问题分析

根据错误日志分析，您遇到的500 Internal Server Error主要由以下几个原因导致：

1. **PHP扩展问题**：缺少IMAP扩展，且存在INTL扩展相关错误
2. **配置问题**：SMTP服务器配置不正确
3. **认证问题**：SMTP认证失败（535错误）
4. **连接问题**：无法连接到IMAP服务器

## 解决方案

### 1. 启用缺失的PHP扩展

从检查结果看，您的环境中缺少IMAP扩展：

```
✗ IMAP 支持 (imap) 未启用
```

**解决步骤：**

1. 打开php.ini文件：
   ```
   C:\phpstudy_pro\Extensions\php\php8.2.9nts\php.ini
   ```

2. 在文件中添加IMAP扩展：
   ```
   extension=php_imap.dll
   ```

3. 重启Web服务器（Apache/Nginx）

### 2. 修复INTL扩展相关错误

错误日志显示：
```
PHP Fatal error: Uncaught Error: Undefined constant "INTL_IDNA_VARIANT_UTS46"
```

虽然INTL扩展已加载，但在某些情况下仍会出现此错误。**解决方法：**

修改配置文件 `config/config.inc.php`，在文件开头添加：

```php
<?php

// 确保在使用常量前定义它
if (!defined('INTL_IDNA_VARIANT_UTS46')) {
    define('INTL_IDNA_VARIANT_UTS46', 1);
}

// ... 其余配置内容保持不变 ...
```

### 3. 修复SMTP配置问题

错误日志显示：
```
SMTP Error: Connection failed: No SMTP server found for IMAP host imap.163.com
```

**解决方法：**

修改 `config/config.inc.php` 中的SMTP配置部分：

```php
// SMTP server host (for sending mails).
$config['smtp_host'] = [
    'imap.163.com' => 'ssl://smtp.163.com:465',
    'imap.126.com' => 'ssl://smtp.126.com:465',
];

// SMTP username (if required) if you use %u as the username Roundcube
// will use the current username for login
$config['smtp_user'] = '%u';

// SMTP password (if required) if you use %p as the password Roundcube
// will use the current user's password for login
$config['smtp_pass'] = '%p';
```

### 4. 解决SMTP认证失败问题（535错误）

错误日志显示：
```
SMTP Error: Authentication failure: Error: authentication failed (Code: 535)
```

**原因：** 163和126邮箱需要使用授权码而非邮箱密码进行SMTP认证

**解决方法：**

1. 登录您的163或126邮箱
2. 进入"设置" -> "POP3/SMTP/IMAP"
3. 开启SMTP服务
4. 获取授权码（不是登录密码）
5. 在Roundcube登录时使用授权码作为密码

### 5. 修复IMAP连接问题

错误日志显示：
```
IMAP Error: Login failed for ... against localhost from ::1. Could not connect to localhost:143
```

**解决方法：**

检查 `config/config.inc.php` 中的IMAP配置：

```php
// IMAP host chosen to perform the log-in.
$config['default_host'] = [
    'ssl://imap.163.com:993' => '163.com',
    'ssl://imap.126.com:993' => '126.com',
];
```

### 6. 完整的配置文件修正

以下是修正后的完整配置文件示例：

```php
<?php

// 确保在使用常量前定义它
if (!defined('INTL_IDNA_VARIANT_UTS46')) {
    define('INTL_IDNA_VARIANT_UTS46', 1);
}

$config = [];

// 开启调试模式（生产环境应关闭）
$config['debug_level'] = 1;  // 1 = 基本调试信息，4 = 详细调试信息

// 数据库配置
$config['db_dsnw'] = 'mysql://root:root@localhost/roundcubemail';

// IMAP 服务器配置
$config['default_host'] = [
    'ssl://imap.163.com:993' => '163.com',
    'ssl://imap.126.com:993' => '126.com',
];

// SMTP 服务器配置
$config['smtp_host'] = [
    'ssl://imap.163.com:993' => 'ssl://smtp.163.com:465',
    'ssl://imap.126.com:993' => 'ssl://smtp.126.com:465',
];

$config['smtp_user'] = '%u';
$config['smtp_pass'] = '%p';

// 产品名称
$config['product_name'] = 'Roundcube Webmail';

// 加密密钥（请修改为随机字符串）
$config['des_key'] = 'rcmail-!24ByteDESkey*Str';

// 启用插件
$config['plugins'] = [
    'archive',
    'zipdownload',
    'imap_id',
];

// 使用 Elastic 主题
$config['skin'] = 'elastic';

// IMAP ID 扩展配置
$config['imap_id_enabled'] = true;
$config['imap_id_ident'] = [
    'name' => 'Roundcube Webmail',
    'version' => '1.6.11',
    'vendor' => 'Roundcube',
    'support-url' => 'https://roundcube.net',
];
```

## 验证修复结果

1. 重启Web服务器
2. 访问Roundcube登录页面
3. 使用163或126邮箱账号和授权码登录
4. 检查是否能正常收发邮件

## 其他注意事项

1. 确保防火墙未阻止IMAP和SMTP端口
2. 检查网络连接是否正常
3. 确认邮箱服务商未限制SMTP服务
4. 定期检查错误日志以便及时发现问题

通过以上步骤，应该能够解决您遇到的500 Internal Server Error问题。