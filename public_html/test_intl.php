<?php
// Test script to check if Intl extension is working properly

echo "<h1>Intl Extension Test</h1>";

// Check if Intl extension is loaded
if (extension_loaded('intl')) {
    echo "<p style='color: green;'>✓ Intl extension is loaded</p>";
    
    // Check if the constant is defined
    if (defined('INTL_IDNA_VARIANT_UTS46')) {
        echo "<p style='color: green;'>✓ INTL_IDNA_VARIANT_UTS46 constant is defined</p>";
        echo "<p>Value: " . INTL_IDNA_VARIANT_UTS46 . "</p>";
    } else {
        echo "<p style='color: red;'>✗ INTL_IDNA_VARIANT_UTS46 constant is NOT defined</p>";
    }
    
    // Test IDN functions
    if (function_exists('idn_to_ascii')) {
        echo "<p style='color: green;'>✓ idn_to_ascii function is available</p>";
        $test_domain = 'localhost';
        $ascii_domain = idn_to_ascii($test_domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
        echo "<p>Test conversion: $test_domain -> $ascii_domain</p>";
    } else {
        echo "<p style='color: red;'>✗ idn_to_ascii function is NOT available</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Intl extension is NOT loaded</p>";
}

// Show all loaded extensions
echo "<h2>Loaded Extensions</h2>";
$extensions = get_loaded_extensions();
sort($extensions);
foreach ($extensions as $extension) {
    if (strpos(strtolower($extension), 'intl') !== false) {
        echo "<p style='color: green;'>$extension</p>";
    }
}

echo "<h2>PHP Info (Intl section)</h2>";
ob_start();
phpinfo(INFO_MODULES);
$phpinfo = ob_get_clean();
$lines = explode("\n", $phpinfo);
$in_intl_section = false;
foreach ($lines as $line) {
    if (strpos($line, 'intl') !== false) {
        $in_intl_section = true;
    }
    if ($in_intl_section) {
        echo htmlspecialchars($line) . "<br>";
        if (trim($line) === '') {
            $in_intl_section = false;
        }
    }
}
?>