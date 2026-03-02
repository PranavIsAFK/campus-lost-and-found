<?php
$password_hash = '$2y$10$lu9Lz9d61nsRRq5aXGOrmuik6tzhMif.AIQTmxgj4LTHf3M9hyGtW';
$test_passwords = ['admin123', 'admin', 'password', '123456', 'admin1234'];

echo "Testing admin password...\n";
foreach($test_passwords as $password) {
    if(password_verify($password, $password_hash)) {
        echo "✓ Correct password found: '$password'\n";
        break;
    } else {
        echo "✗ Failed with password: '$password'\n";
    }
}
?>