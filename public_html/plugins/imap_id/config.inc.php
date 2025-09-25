<?php

// IMAP ID plugin configuration

// Enable IMAP ID extension
$config['imap_id_enabled'] = true;

// Default client identification information
$config['imap_id_ident'] = array(
    'name' => 'Roundcube Webmail',
    'version' => RCUBE_VERSION,
    'vendor' => 'Roundcube',
    'support-url' => 'https://roundcube.net',
);

// Specific identification for 163.com and 126.com
$config['imap_id_163'] = array(
    'name' => 'Roundcube Webmail',
    'version' => RCUBE_VERSION,
    'vendor' => 'Roundcube',
    'support-url' => 'https://roundcube.net',
);

$config['imap_id_126'] = array(
    'name' => 'Roundcube Webmail',
    'version' => RCUBE_VERSION,
    'vendor' => 'Roundcube',
    'support-url' => 'https://roundcube.net',
);