<?php
// config/db.php

$host = 'localhost';
$dbname = 'coffee_house_db';
$username = 'root';
$password = ''; // Default XAMPP/WAMP password is often empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // If database not found (1049), redirect to setup
    if ($e->getCode() == 1049) {
        header("Location: setup_db.php");
        exit();
    }
    die("Connection failed: " . $e->getMessage());
}
?>