<?php
// Test IMAP ID plugin
echo "Testing IMAP ID plugin...\n";

// Include Roundcube bootstrap
require_once 'program/include/iniset.php';

// Initialize Roundcube
$rcube = rcube::get_instance();

// Load the IMAP ID plugin
$plugin = $rcube->plugins->load_plugin('imap_id');

if ($plugin) {
    echo "IMAP ID plugin loaded successfully!\n";
    
    // Check if the plugin is properly initialized
    if (isset($plugin->imap_id_enabled)) {
        echo "IMAP ID enabled: " . ($plugin->imap_id_enabled ? 'Yes' : 'No') . "\n";
    }
    
    // Test the storage_connect hook
    $test_args = array(
        'host' => 'imap.163.com'
    );
    
    $result = $plugin->storage_connect($test_args);
    
    if (isset($result['preauth_ident']) && isset($result['ident'])) {
        echo "IMAP ID identification set for 163.com:\n";
        print_r($result['preauth_ident']);
    } else {
        echo "Failed to set IMAP ID identification.\n";
    }
} else {
    echo "Failed to load IMAP ID plugin.\n";
}
?>