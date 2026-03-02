<?php
// Database setup script
echo "Lost and Found System - Database Setup\n";
echo "=====================================\n\n";

// Database configuration
$host = 'localhost';
$username = 'root';
$password = ''; // Try empty first
$database = 'lfis_db';

// Try to connect with different passwords
$passwords_to_try = ['', 'root', 'admin', 'password', '1234'];

$pdo = null;
$connected = false;

foreach ($passwords_to_try as $try_password) {
    try {
        $pdo = new PDO("mysql:host=$host", $username, $try_password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $password = $try_password;
        $connected = true;
        echo "✓ Connected to MySQL with password: " . ($password ? "'$password'" : '(no password)') . "\n";
        break;
    } catch (PDOException $e) {
        // Try next password
        continue;
    }
}

if (!$connected) {
    echo "Could not connect to MySQL. Please enter your root password:\n";
    // Read password from command line (this is a simplified approach)
    echo "Enter MySQL root password: ";
    $handle = fopen("php://stdin", "r");
    $password = trim(fgets($handle));
    fclose($handle);
    
    try {
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "✓ Connected to MySQL\n";
    } catch (PDOException $e) {
        die("Error: Could not connect to MySQL - " . $e->getMessage() . "\n");
    }
}
    
    echo "✓ Connected to MySQL successfully\n";
    
    // Check if database exists
    $stmt = $pdo->prepare("SHOW DATABASES LIKE ?");
    $stmt->execute([$database]);
    
    if ($stmt->rowCount() > 0) {
        echo "✓ Database '$database' already exists\n";
        echo "Do you want to recreate it? (y/n): ";
        $handle = fopen("php://stdin", "r");
        $line = fgets($handle);
        if (trim($line) != 'y') {
            echo "Using existing database.\n";
            exit;
        }
        // Drop existing database
        $pdo->exec("DROP DATABASE `$database`");
        echo "✓ Dropped existing database\n";
    }
    
    // Create database
    $pdo->exec("CREATE DATABASE `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Created database '$database'\n";
    
    // Select database
    $pdo->exec("USE `$database`");
    
    // Read SQL file
    $sqlFile = __DIR__ . '/database/lfis_db.sql';
    if (!file_exists($sqlFile)) {
        die("Error: SQL file not found at $sqlFile\n");
    }
    
    $sql = file_get_contents($sqlFile);
    
    // Split SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $success = 0;
    $errors = 0;
    
    foreach ($statements as $statement) {
        if (empty($statement)) continue;
        
        try {
            $pdo->exec($statement);
            $success++;
        } catch (PDOException $e) {
            echo "Warning: " . $e->getMessage() . "\n";
            $errors++;
        }
    }
    
    echo "\nDatabase setup completed!\n";
    echo "Successful statements: $success\n";
    echo "Errors: $errors\n";
    echo "\nDefault admin credentials:\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "\nYou can now run the application!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>