<?php
// setup_db.php

$host = 'localhost';
$rootUser = 'root';
$rootPass = '';
$dbname = 'coffee_house_db';

try {
    // Connect to MySQL Server
    $pdo = new PDO("mysql:host=$host", $rootUser, $rootPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server successfully.<br>";

    // Read SQL file
    $sqlFile = __DIR__ . '/database.sql';
    if (!file_exists($sqlFile)) {
        die("Error: database.sql not found!");
    }

    $sql = file_get_contents($sqlFile);

    // Execute SQL
    $pdo->exec($sql);

    echo "Database and tables set up successfully.<br>";
    echo "<h1>Coffee House Setup Complete!</h1>";
    echo "<p>You can now login as Admin:</p>";
    echo "<ul><li>Email: <strong>admin@coffeehouse.com</strong></li>";
    echo "<li>Password: <strong>admin123</strong></li></ul>";
    echo "<p><a href='index.php'>Go to Homepage</a></p>";
    echo "<p><a href='login.php'>Go to Login</a></p>";

} catch (PDOException $e) {
    die("Setup failed: " . $e->getMessage());
}
?>