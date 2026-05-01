<?php
// Path to db_connection.php: Go up one directory (from auth/) then into 'includes'
include '../includes/db_connection.php';
session_start();

if($connection->connect_error){
    die("Connection Failed: " . $connection->connect_error);
}

$username = $_POST["username"] ?? '';
$email = $_POST["email"] ?? '';
$password = $_POST["password"] ?? '';

$query = "INSERT INTO students (Name, Email, Password) VALUES (?, ?, ?)";
$stmt = $connection->prepare($query);
$stmt->bind_param("sss", $username, $email, $password);

if($stmt->execute()){
    header("Location: http://localhost/Project/login.php");
    exit();
} else {
    header("Location: http://localhost/Project/sign_up.php?error=1");
    exit();
}

$stmt->close();
$connection->close();
?>