<?php
session_start();

// CORRECTED PATH: Go up one directory (..) then into 'includes'
include '../includes/db_connection.php';

// Defensive check: If connection failed, redirect or show error
if (!isset($connection) || $connection->connect_error) {
    error_log("Database connection failed in delete_student.php: " . ($connection->connect_error ?? 'Connection object not set'));
    header("Location: http://localhost/Project/admin/admin_dashboard.php?message=Database connection error.&type=error");
    exit();
}

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== "yes") {
    header("Location: http://localhost/Project/admin/admin_login.php");
    exit();
}

$message = '';
$message_type = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $student_id = $connection->real_escape_string($_GET['id']);

    $delete_query = "DELETE FROM students WHERE ID = ?";
    $stmt = $connection->prepare($delete_query);
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        $message = "Student deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting student: " . $stmt->error;
        $message_type = "error";
    }
    $stmt->close();
} else {
    $message = "Invalid student ID provided.";
    $message_type = "error";
}

// IMPORTANT: Close the connection at the very end of the script
if (isset($connection) && $connection instanceof mysqli) {
    $connection->close();
}

// Redirect back to manage_students.php with a message
header("Location: manage_students.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
exit();
?>