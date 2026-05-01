<?php
session_start();

// Path to db_connection.php: Go up one directory (from auth/) then into 'includes'
include '../includes/db_connection.php';

if ($connection->connect_error) {
    die("Connection Failed: " . $connection->connect_error);
}

$email = $connection->real_escape_string($_POST['email'] ?? '');
$password = $connection->real_escape_string($_POST['password'] ?? '');

// CORRECTED: Changed 'ID' to 'admin_id'
$query = "SELECT admin_id, username, email FROM admins WHERE email = ? AND password = ?";
$stmt = $connection->prepare($query);

if ($stmt === false) {
    // Log the error for debugging, but show a generic message to the user
    error_log("Failed to prepare admin login query: " . $connection->error);
    header("Location: http://localhost/Project/admin/admin_login.php?error=1"); // Absolute path
    exit();
}

$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin_data = $result->fetch_assoc();
    $_SESSION["admin_logged_in"] = "yes";
    $_SESSION["admin_id"] = $admin_data["admin_id"]; // CORRECTED: Storing admin_id
    $_SESSION["admin_name"] = $admin_data["username"]; // Assuming 'username' is the admin's name
    $_SESSION["admin_email"] = $admin_data["email"];

    header("Location: http://localhost/Project/admin/admin_dashboard.php"); // Absolute path
    exit();
} else {
    $_SESSION['admin_login_error'] = "Invalid Email or Password.";
    header("Location: http://localhost/Project/admin/admin_login.php?error=1"); // Absolute path
    exit();
}

$stmt->close();
$connection->close();
?>
