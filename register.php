<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO user (username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user, $email, $pass]);

       
        header("Location: view_user.php"); 
        exit(); 
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>