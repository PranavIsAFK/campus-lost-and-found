<?php
echo "MySQL Connection Test\n";
echo "====================\n\n";

$host = 'localhost';
$username = 'root';
$passwords = ['', 'root', 'admin', 'password', '1234', 'mysql', 'toor', 'google@123', 'Google@123'];

echo "Testing common passwords:\n";

foreach ($passwords as $password) {
    try {
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "✓ SUCCESS: Password is '$password'\n";
        echo "Database connection working!\n";
        exit(0);
    } catch (PDOException $e) {
        echo "✗ Failed with password: '$password'\n";
    }
}

echo "\nNone of the common passwords worked.\n";
echo "Please enter your MySQL root password manually:\n";
echo "Password: ";

$handle = fopen("php://stdin", "r");
$password = trim(fgets($handle));
fclose($handle);

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ SUCCESS: Password is '$password'\n";
    echo "Database connection working!\n";
} catch (PDOException $e) {
    echo "✗ Connection failed with that password too.\n";
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>