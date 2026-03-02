<?php
// Test script to verify admin password
$password_hash = '$2y$10$lu9Lz9d61nsRRq5aXGOrmuik6tzhMif.AIQTmxgj4LTHf3M9hyGtW';

echo "Testing common admin passwords:\n\n";

$test_passwords = ['admin123', 'admin', 'password', '123456', 'administrator'];

foreach($test_passwords as $password) {
    if(password_verify($password, $password_hash)) {
        echo "✓ Found match: $password\n";
        break;
    } else {
        echo "✗ $password\n";
    }
}
?>