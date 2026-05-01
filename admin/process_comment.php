<?php
// Path to db_connection.php: Go up one directory (from admin/) then into 'includes'
include '../includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $commenter_name = $connection->real_escape_string(trim($_POST['commenter_name'] ?? ''));
    $commenter_email = $connection->real_escape_string(trim($_POST['commenter_email'] ?? ''));
    $comment_text = $connection->real_escape_string(trim($_POST['comment_text'] ?? ''));

    // Basic validation
    if (empty($commenter_name) || empty($commenter_email) || empty($comment_text)) {
        header("Location: http://localhost/Project/blog.php?comment_status=error&message=All fields are required.");
        exit();
    }

    if (!filter_var($commenter_email, FILTER_VALIDATE_EMAIL)) {
        header("Location: http://localhost/Project/blog.php?comment_status=error&message=Invalid email format.");
        exit();
    }

    // Insert the comment into the database with 'pending' status
    // Using actual column names from blog_comments table for insertion
    $insert_query = "INSERT INTO blog_comments (comment_author_name, comment_author_email, comment_content, status) VALUES (?, ?, ?, 'pending')";
    $stmt = $connection->prepare($insert_query);
    $stmt->bind_param("sss", $commenter_name, $commenter_email, $comment_text);

    if ($stmt->execute()) {
        header("Location: http://localhost/Project/blog.php?comment_status=success&message=Your comment has been submitted for approval.");
    } else {
        header("Location: http://localhost/Project/blog.php?comment_status=error&message=Failed to submit comment: " . $stmt->error);
    }

    $stmt->close();
    $connection->close();
} else {
    // If accessed directly without POST request, redirect to blog page
    header("Location: http://localhost/Project/blog.php");
    exit();
}
?>