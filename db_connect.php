<?php
$host = '127.0.0.1:3307';
$username = 'root';
$password = '';
$dbname = 'registration_db';

try {
    // Must include :3307 because your XAMPP MySQL is on 3307
$pdo = new PDO("mysql:host=127.0.0.1:3307;dbname=registration_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>