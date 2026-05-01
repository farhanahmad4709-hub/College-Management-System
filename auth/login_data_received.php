<?php
// Path to db_connection.php: Go up one directory (from auth/) then into 'includes'
include '../includes/db_connection.php';
session_start();

if ($connection->connect_error) {
    die("Connection Failed: " . $connection->connect_error);
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$query = "SELECT ID, Name, Email FROM students WHERE Email = ? AND Password = ?";
$stmt = $connection->prepare($query);

if ($stmt === false) {
    header("Location: http://localhost/Project/login.php?error=1");
    exit();
}

$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user_data = $result->fetch_assoc();
    $_SESSION["user_logged_in"] = "yes";
    $_SESSION["user_id"] = $user_data["ID"];
    $_SESSION["user_name"] = $user_data["Name"];
    $_SESSION["user_email"] = $user_data["Email"];

    if (isset($_POST["remember_me"]) && $_POST["remember_me"] == "on") {
        $timestamp = time();
        $remember_key = hash('sha256', $user_data["ID"] . "_" . $timestamp);
        $expiry = $timestamp + (60 * 60 * 24 * 30);
        setcookie("remember_me", $remember_key, $expiry, "/");

        $update_remember_key_query = "UPDATE students SET Remember_login_key = ? WHERE ID = ?";
        $stmt_update_key = $connection->prepare($update_remember_key_query);
        $stmt_update_key->bind_param("si", $remember_key, $user_data["ID"]);
        $stmt_update_key->execute();
        $stmt_update_key->close();
    }

    // Redirect to student profile page (absolute path)
    header("Location: http://localhost/Project/student/student_profile.php");
    exit();
} else {
    header("Location: http://localhost/Project/login.php?error=1");
    exit();
}

$stmt->close();
$connection->close();
?>