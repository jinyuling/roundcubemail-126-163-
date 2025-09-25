<?php

/*
 +-----------------------------------------------------------------------+
 | Local configuration for the Roundcube Webmail installation.           |
 |                                                                       |
 | This is a sample configuration file only containing the minimum       |
 | setup required for a functional installation. Copy more options       |
 | from defaults.inc.php to this file to override the defaults.          |
 |                                                                       |
 | This file is part of the Roundcube Webmail client                     |
 | Copyright (C) The Roundcube Dev Team                                  |
 |                                                                       |
 | Licensed under the GNU General Public License version 3 or            |
 | any later version with exceptions for skins & plugins.                |
 | See the README file for a full license statement.                     |
 +-----------------------------------------------------------------------+
*/

$config = [];
// 开启调试模式
$config['debug_level'] = 4;  // 1 = 基本调试信息，4 = 详细调试信息
// 配置错误日志存储位置
$config['log_driver'] = 'file';
$config['log_date_format'] = 'Y-m-d H:i:s';
$config['log_logins'] = true;  // 记录登录事件
$config['log_session'] = true;  // 记录会话信息

// 可选：在浏览器中显示错误（仅在开发环境使用）
$config['show_errors'] = true;
ini_set('display_errors', 1);

// Database connection string (DSN) for read+write operations
// Format (compatible with PEAR MDB2): db_provider://user:password@host/database
// Currently supported db_providers: mysql, pgsql, sqlite, mssql, sqlsrv, oracle
// For examples see http://pear.php.net/manual/en/package.database.mdb2.intro-dsn.php
// NOTE: for SQLite use absolute path (Linux): 'sqlite:////full/path/to/sqlite.db?mode=0646'
//       or (Windows): 'sqlite:///C:/full/path/to/sqlite.db'
$config['db_dsnw'] = 'mysql://root:root@localhost/roundcubemail';

// IMAP host chosen to perform the log-in.
// See defaults.inc.php for the option description.
// For 163/126 email accounts, we use their IMAP servers directly
// Configure as array of arrays to enable automatic host selection based on email domain
$config['default_host'] = [
    'imap.163.com' => ['163.com'],
    'imap.126.com' => ['126.com'],
];

// Use the username_domain option to automatically detect the IMAP host based on the email domain
$config['username_domain'] = [
    'imap.163.com' => '163.com',
    'imap.126.com' => '126.com',
];

// SMTP server host (for sending mails).
// See defaults.inc.php for the option description.
$config['smtp_host'] = [
    'imap.163.com' => 'ssl://smtp.163.com:465',
    'imap.126.com' => 'ssl://smtp.126.com:465',
];

// SMTP username (if required) if you use %u as the username Roundcube
// will use the current username for login
$config['smtp_user'] = '%u';

// SMTP password (if required) if you use %p as the password Roundcube
// will use the current user's password for login
// 注意：对于 163/126 邮箱，需要使用授权码而不是邮箱密码
// 请在 https://mail.163.com 或 https://mail.126.com 中开启 SMTP 服务并获取授权码
$config['smtp_pass'] = '%p';

// SMTP authentication method (DIGEST-MD5, CRAM-MD5, LOGIN, PLAIN or empty)
// If empty, the most secure method will be selected automatically
$config['smtp_auth_type'] = 'LOGIN';

// SMTP HELO host 
// Use this SMTP HELO host with the smtp_host option
// 'hostname' is used for default HELO
$config['smtp_helo_host'] = 'localhost';

// SMTP connection timeout, in seconds. Default: 0 (use default_socket_timeout)
$config['smtp_timeout'] = 10;

// provide an URL where a user can get support for this Roundcube installation
// PLEASE DO NOT LINK TO THE ROUNDCUBE.NET WEBSITE HERE!
$config['support_url'] = '';

// Name your service. This is displayed on the login screen and in the window title
$config['product_name'] = 'Roundcube Webmail';

// This key is used to encrypt the users imap password which is stored
// in the session record. For the default cipher method it must be
// exactly 24 characters long.
// YOUR KEY MUST BE DIFFERENT THAN THE SAMPLE VALUE FOR SECURITY REASONS
$config['des_key'] = 'rcmail-!24ByteDESkey*Str';

// List of active plugins (in plugins/ directory)
$config['plugins'] = [
    'archive',
    'zipdownload',
    'imap_id',
];

// skin name: folder from skins/
$config['skin'] = 'elastic';

// IMAP debug settings
$config['imap_debug'] = true;
$config['smtp_debug'] = true;

// Enable IMAP ID extension support for 163/126 email accounts
$config['imap_conn_options'] = [
    'ssl' => [
        'verify_peer'  => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true,
    ],
];

// Set client identification for IMAP ID extension
// This is required for 163/126 email accounts
$config['imap_ident'] = [
    'name' => 'Roundcube Webmail',
    'version' => '1.6.11',
    'vendor' => 'Roundcube',
    'support-url' => 'https://roundcube.net',
];

// Enable IMAP ID extension
$config['imap_id_enabled'] = true;

// IMAP ID arguments for 163/126 email accounts
$config['imap_id_args'] = [
    'name' => 'Roundcube Webmail',
    'version' => '1.6.11',
    'vendor' => 'Roundcube',
    'support-url' => 'https://roundcube.net',
];

// Username domain mapping - this helps Roundcube determine which IMAP server to use
// based on the email domain the user enters
$config['username_domain'] = [
    'imap.163.com' => '163.com',
    'imap.126.com' => '126.com',
];

// Mail domain mapping - this helps Roundcube determine which SMTP server to use
// based on the email domain the user enters
$config['mail_domain'] = [
    'imap.163.com' => '163.com',
    'imap.126.com' => '126.com',
];
