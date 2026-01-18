<?php
// config/db.php

$host = 'localhost';
$db_name = 'skillstream_db';
$username = 'skill_admin';
$password = 'secure_password'; // This matches the password you just set in the terminal

try {
    // Create a new connection
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);

    // Set error mode (shows us specific errors if something breaks)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // If it fails, stop and show the error
    die("Connection failed: " . $e->getMessage());
}
?>
