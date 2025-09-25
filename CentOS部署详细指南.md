# Roundcube Webmail 在 CentOS 系统上的详细部署指南

## 一、系统环境要求

### 操作系统
- CentOS 7.6 或更高版本

### 软件依赖
- Apache HTTP Server 2.4+
- PHP 7.3 或更高版本
- MySQL 5.7 或 MariaDB 10.2+
- 必需的 PHP 扩展：
  - OpenSSL
  - Mbstring
  - PDO MySQL
  - Intl
  - IMAP (推荐)
  - Fileinfo (推荐)
  - Zip (推荐)

## 二、安装前准备

### 1. 更新系统
```bash
sudo yum update -y
```

### 2. 安装 EPEL 仓库
EPEL (Extra Packages for Enterprise Linux) 仓库提供了许多额外的软件包，包括较新版本的 PHP。
```bash
sudo yum install -y epel-release
```

## 三、安装 Apache Web 服务器

### 1. 安装 Apache
```bash
sudo yum install -y httpd
```

### 2. 启动并设置开机自启
```bash
sudo systemctl start httpd
sudo systemctl enable httpd
```

### 3. 配置防火墙
```bash
# 如果启用了 firewalld
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload
```

## 四、安装 PHP 和必需扩展

### 1. 安装 PHP 7.4（推荐版本）
CentOS 7 默认仓库中的 PHP 版本较旧，我们需要从第三方仓库安装较新版本。

```bash
# 安装 REMI 仓库
sudo yum install -y https://rpms.remirepo.net/enterprise/remi-release-7.rpm

# 启用 PHP 7.4 仓库
sudo yum-config-manager --enable remi-php74

# 安装 PHP 和必需扩展
sudo yum install -y php php-mysql php-openssl php-mbstring php-pdo php-intl php-imap php-fileinfo php-zip php-gd php-xml php-curl
```

### 2. 验证 PHP 安装
```bash
php -v
```

### 3. 配置 PHP
编辑 PHP 配置文件 `/etc/php.ini`：
```bash
sudo vi /etc/php.ini
```

修改以下配置项：
```ini
; 设置时区
date.timezone = Asia/Shanghai

; 设置上传文件大小限制
upload_max_filesize = 5M
post_max_size = 6M

; 设置内存限制
memory_limit = 128M
```

## 五、安装 MySQL/MariaDB

### 1. 安装 MariaDB
```bash
# 安装 MariaDB
sudo yum install -y mariadb-server mariadb

# 启动并设置开机自启
sudo systemctl start mariadb
sudo systemctl enable mariadb
```

### 2. 运行安全配置向导
```bash
sudo mysql_secure_installation
```

按照提示进行以下配置：
- 设置 root 密码
- 删除匿名用户
- 禁止 root 远程登录
- 删除 test 数据库
- 重新加载权限表

## 六、数据库配置

### 1. 创建数据库和用户
```bash
# 登录 MySQL
mysql -u root -p

# 在 MySQL 命令行中执行以下命令
CREATE DATABASE roundcubemail CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'roundcube'@'localhost' IDENTIFIED BY 'your_strong_password';
GRANT ALL PRIVILEGES ON roundcubemail.* TO 'roundcube'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 2. 初始化数据库表
将 Roundcube 代码上传到服务器后，执行数据库初始化：
```bash
# 进入 Roundcube 目录
cd /var/www/html/roundcubemail

# 初始化数据库表
mysql -u roundcube -p roundcubemail < SQL/mysql.initial.sql
```

## 七、部署 Roundcube

### 1. 上传代码到服务器
将 Roundcube 代码上传到服务器的 `/var/www/html/roundcubemail` 目录。

### 2. 设置目录权限
```bash
# 设置临时目录和日志目录权限
sudo chown -R apache:apache /var/www/html/roundcubemail/temp
sudo chown -R apache:apache /var/www/html/roundcubemail/logs
sudo chmod 755 /var/www/html/roundcubemail/temp
sudo chmod 755 /var/www/html/roundcubemail/logs

# 如果启用了 SELinux，还需要设置 SELinux 上下文
sudo setsebool -P httpd_can_network_connect 1
sudo chcon -R -t httpd_exec_t /var/www/html/roundcubemail/
```

### 3. 安装 PHP 依赖
```bash
# 进入 Roundcube 目录
cd /var/www/html/roundcubemail

# 重命名 composer.json-dist 为 composer.json
cp composer.json-dist composer.json

# 安装 PHP 依赖
composer install --no-dev
```

### 4. 安装 JavaScript 依赖
```bash
# 进入 Roundcube 目录
cd /var/www/html/roundcubemail

# 安装 JavaScript 依赖
bin/installto.sh /var/www/html/roundcubemail
```

## 八、配置 Apache 虚拟主机

### 1. 创建 Apache 配置文件
创建配置文件 `/etc/httpd/conf.d/roundcube.conf`：

```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /var/www/html/roundcubemail/public_html
    
    <Directory "/var/www/html/roundcubemail">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    <Directory "/var/www/html/roundcubemail/public_html">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    # 保护敏感目录
    <Directory "/var/www/html/roundcubemail/config">
        Require all denied
    </Directory>
    
    <Directory "/var/www/html/roundcubemail/temp">
        Require all denied
    </Directory>
    
    <Directory "/var/www/html/roundcubemail/logs">
        Require all denied
    </Directory>
    
    # 启用输出压缩
    <IfModule mod_deflate.c>
        SetOutputFilter DEFLATE
        AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
    </IfModule>
    
    # 设置缓存头
    <IfModule mod_expires.c>
        ExpiresActive On
        ExpiresDefault "access plus 1 month"
        ExpiresByType text/html "access plus 1 hour"
        ExpiresByType image/gif "access plus 1 month"
        ExpiresByType image/jpeg "access plus 1 month"
        ExpiresByType image/png "access plus 1 month"
        ExpiresByType text/css "access plus 1 month"
        ExpiresByType text/javascript "access plus 1 month"
        ExpiresByType application/javascript "access plus 1 month"
    </IfModule>
    
    ErrorLog /var/log/httpd/roundcube_error.log
    CustomLog /var/log/httpd/roundcube_access.log combined
</VirtualHost>
```

### 2. 重启 Apache
```bash
sudo systemctl restart httpd
```

## 九、不用配置 Roundcube  忽略此步 不用配置

### 1. 复制配置文件模板
```bash
# 进入配置目录
cd /var/www/html/roundcubemail/config

# 复制配置文件模板
cp config.inc.php.sample config.inc.php
```

### 2. 编辑配置文件
编辑配置文件 `/var/www/html/roundcubemail/config/config.inc.php`：

```php
<?php

$config = array();

// 数据库配置
$config['db_dsnw'] = 'mysql://roundcube:your_strong_password@localhost/roundcubemail';

// IMAP 服务器配置（支持 163.com 和 126.com）
$config['default_host'] = array(
    'ssl://imap.163.com:993' => '163.com',
    'ssl://imap.126.com:993' => '126.com',
);

// SMTP 服务器配置
$config['smtp_host'] = array(
    'ssl://imap.163.com:993' => 'ssl://smtp.163.com:465',
    'ssl://imap.126.com:993' => 'ssl://smtp.126.com:465',
);

$config['smtp_user'] = '%u';
$config['smtp_pass'] = '%p';

// 产品名称
$config['product_name'] = 'Roundcube Webmail';

// 加密密钥（请修改为随机字符串）
$config['des_key'] = 'rcmail-!24ByteDESkey*Str';

// 启用插件
$config['plugins'] = array(
    'archive',
    'zipdownload',
    'imap_id',
);

// 使用 Elastic 主题
$config['skin'] = 'elastic';

// IMAP ID 扩展配置
$config['imap_id_enabled'] = true;
$config['imap_id_ident'] = array(
    'name' => 'Roundcube Webmail',
    'version' => '1.6.11',
    'vendor' => 'Roundcube',
    'support-url' => 'https://roundcube.net',
);

// 启用调试（生产环境应关闭）
$config['imap_debug'] = false;
$config['smtp_debug'] = false;
```

## 十、启动服务

### 1. 重启 Apache
```bash
sudo systemctl restart httpd
```

### 2. 验证服务状态
```bash
sudo systemctl status httpd
sudo systemctl status mariadb
```

## 十一、验证部署

1. 在浏览器中访问 `http://your-domain.com`
2. 使用 163.com 或 126.com 邮箱账户登录
3. 验证邮件收发功能

## 十二、安全建议

1. 使用 HTTPS 加密传输
   - 安装 Let's Encrypt SSL 证书：
   ```bash
   # 安装 Certbot
   sudo yum install -y certbot python2-certbot-apache
   
   # 获取并安装 SSL 证书
   sudo certbot --apache -d your-domain.com
   ```

2. 定期更新 Roundcube 和服务器软件
   ```bash
   # 更新系统
   sudo yum update -y
   
   # 更新 Roundcube（需要手动下载新版本并替换文件）
   ```

3. 限制对配置文件的访问权限
   ```bash
   # 设置配置文件权限
   sudo chmod 640 /var/www/html/roundcubemail/config/config.inc.php
   sudo chown apache:apache /var/www/html/roundcubemail/config/config.inc.php
   ```

4. 定期备份数据库
   ```bash
   # 创建备份脚本
   #!/bin/bash
   mysqldump -u root -p your_password roundcubemail > /backup/roundcube_$(date +"%Y%m%d").sql
   
   # 设置定时任务
   crontab -e
   # 添加以下行（每天凌晨2点备份）
   0 2 * * * /path/to/backup_script.sh
   ```

5. 启用登录失败次数限制
   在配置文件中添加：
   ```php
   // 登录失败次数限制
   $config['login_rate_limit'] = 3;
   $config['login_rate_limit_window'] = 300; // 5分钟
   ```

## 十三、故障排除

### 常见问题

1. **500 Internal Server Error**
   - 检查 Apache 错误日志：`/var/log/httpd/error_log`
   - 检查 PHP 错误日志：`/var/log/httpd/roundcube_error.log`
   - 确保所有必需的 PHP 扩展已安装并启用
   - 检查文件权限设置
   - 验证 SELinux 设置（如果启用）

2. **数据库连接失败**
   - 检查数据库配置是否正确
   - 确认数据库服务正在运行：`sudo systemctl status mariadb`
   - 验证数据库用户权限
   - 检查防火墙设置

3. **IMAP 连接失败**
   - 确保使用邮箱授权码而非登录密码
   - 检查 IMAP 服务器地址和端口配置
   - 确认邮箱已开启 IMAP 服务
   - 检查网络连接和防火墙设置

4. **无法发送邮件**
   - 检查 SMTP 服务器配置
   - 确认 SMTP 认证信息正确
   - 验证邮箱的 SMTP 服务已开启
   - 检查网络连接和防火墙设置

### 日志查看
- Apache 错误日志：`/var/log/httpd/error_log`
- Apache 访问日志：`/var/log/httpd/access_log`
- Roundcube 错误日志：`/var/www/html/roundcubemail/logs/errors.log`
- 用户登录日志：`/var/www/html/roundcubemail/logs/userlogins.log`
- IMAP 日志：`/var/www/html/roundcubemail/logs/imap.log`
- SMTP 日志：`/var/www/html/roundcubemail/logs/smtp.log`

## 十四、性能优化

1. 启用 OPcache 扩展
   编辑 `/etc/php.d/10-opcache.ini`：
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.interned_strings_buffer=8
   opcache.max_accelerated_files=4000
   opcache.revalidate_freq=60
   opcache.fast_shutdown=1
   ```

2. 配置适当的 PHP 内存限制
   在 `/etc/php.ini` 中设置：
   ```ini
   memory_limit = 256M
   ```

3. 定期清理临时文件和日志
   创建清理脚本 `/usr/local/bin/cleanup_roundcube.sh`：
   ```bash
   #!/bin/bash
   # 清理旧的会话文件
   find /var/www/html/roundcubemail/temp/ -name "sess_*" -mtime +1 -delete
   
   # 清理旧的日志文件
   find /var/www/html/roundcubemail/logs/ -name "*.log" -mtime +30 -delete
   ```
   
   设置定时任务：
   ```bash
   crontab -e
   # 添加以下行（每天凌晨3点清理）
   0 3 * * * /usr/local/bin/cleanup_roundcube.sh
   ```

4. 使用 CDN 加速静态资源
   - 配置 CDN 服务（如阿里云CDN、腾讯云CDN等）
   - 将静态资源（CSS、JS、图片）指向 CDN 地址

## 十五、维护和升级

### 1. 定期维护任务
```bash
# 清理数据库（建议每周执行一次）
cd /var/www/html/roundcubemail
php bin/cleandb.sh
```

### 2. 升级 Roundcube
1. 备份当前版本
   ```bash
   # 备份文件
   cp -r /var/www/html/roundcubemail /backup/roundcubemail_$(date +"%Y%m%d")
   
   # 备份数据库
   mysqldump -u root -p roundcubemail > /backup/roundcubemail_db_$(date +"%Y%m%d").sql
   ```

2. 下载新版本并解压
   ```bash
   # 下载新版本
   wget https://github.com/roundcube/roundcubemail/releases/download/1.6.11/roundcubemail-1.6.11-complete.tar.gz
   
   # 解压
   tar -xzf roundcubemail-1.6.11-complete.tar.gz
   
   # 替换文件（保留配置文件）
   cp -r roundcubemail-1.6.11/* /var/www/html/roundcubemail/
   ```

3. 更新数据库
   ```bash
   # 运行升级脚本
   cd /var/www/html/roundcubemail
   php bin/update.sh
   ```

4. 重启服务
   ```bash
   sudo systemctl restart httpd
   ```

通过遵循本指南，您应该能够在 CentOS 系统上成功部署和运行 Roundcube Webmail。如果在部署过程中遇到任何问题，请参考故障排除部分或查看相关日志文件以获取更多信息。