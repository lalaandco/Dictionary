<?php
$servername = "localhost";
$username = "root";  // Default phpMyAdmin user
$password = "";      // Default empty password
$dbname = "mini_dictionary";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
