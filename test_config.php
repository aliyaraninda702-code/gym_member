<?php
// Simulate server variables for CLI
$_SERVER['HTTPS'] = 'off';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['PHP_SELF'] = '/gym_membership/test_config.php';

require_once 'config/database.php';

echo "BASE_URL: " . BASE_URL . "\n";

if (defined('BASE_URL')) {
    echo "BASE_URL is defined.\n";
} else {
    echo "BASE_URL is NOT defined.\n";
}
?>
