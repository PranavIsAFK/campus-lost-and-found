<?php
$newPassword = 'admin123';
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
echo "Hashed password for '$newPassword': $hashedPassword\n";

// Update the admin password in database
try {
    $pdo = new PDO("mysql:host=localhost;dbname=lfis_db", "root", "Google@123");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $result = $stmt->execute([$hashedPassword]);
    
    if ($result) {
        echo "✓ Admin password successfully updated!\n";
        echo "New credentials: admin / admin123\n";
    } else {
        echo "✗ Failed to update admin password\n";
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>