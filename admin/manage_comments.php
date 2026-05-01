<?php
session_start();

// CORRECTED PATH: Go up one directory (..) then into 'includes'
include '../includes/db_connection.php';

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== "yes") {
    header("Location: http://localhost/Project/admin/admin_login.php");
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    // Use 'comment_id' from POST
    $comment_id = $connection->real_escape_string($_POST['comment_id'] ?? '');
    $action = $_POST['action'];

    if (!empty($comment_id) && is_numeric($comment_id)) {
        if ($action === 'approve') {
            // Use 'comment_id' in UPDATE query
            $update_query = "UPDATE blog_comments SET status = 'approved' WHERE comment_id = ?";
            $stmt = $connection->prepare($update_query);
            $stmt->bind_param("i", $comment_id);
            if ($stmt->execute()) {
                $message = "Comment approved successfully.";
                $message_type = "success";
            } else {
                $message = "Error approving comment: " . $stmt->error;
                $message_type = "error";
            }
            $stmt->close();
        } elseif ($action === 'reject') {
            // Use 'comment_id' in UPDATE query
            $update_query = "UPDATE blog_comments SET status = 'rejected' WHERE comment_id = ?";
            $stmt = $connection->prepare($update_query);
            $stmt->bind_param("i", $comment_id);
            if ($stmt->execute()) {
                $message = "Comment rejected successfully.";
                $message_type = "success";
            } else {
                $message = "Error rejecting comment: " . $stmt->error;
                $message_type = "error";
            }
            $stmt->close();
        } elseif ($action === 'delete') {
            // Use 'comment_id' in DELETE query
            $delete_query = "DELETE FROM blog_comments WHERE comment_id = ?";
            $stmt = $connection->prepare($delete_query);
            $stmt->bind_param("i", $comment_id);
            if ($stmt->execute()) {
                $message = "Comment deleted successfully.";
                $message_type = "success";
            } else {
                $message = "Error deleting comment: " . $stmt->error;
                $message_type = "error";
            }
            $stmt->close();
        } else {
            $message = "Invalid action.";
            $message_type = "error";
        }
    } else {
        $message = "Invalid comment ID.";
        $message_type = "error";
    }
}

$comments = [];
// CORRECTED: Select 'comment_author_name', 'comment_author_email', 'comment_content'
$query_comments = "SELECT comment_id, comment_author_name, comment_author_email, comment_content, created_at, status FROM blog_comments ORDER BY created_at DESC";
$result_comments = $connection->query($query_comments);

if ($result_comments) {
    while ($row = $result_comments->fetch_assoc()) {
        // Map database column names to expected array keys for consistency in display
        $comment = [
            'comment_id' => $row['comment_id'],
            'commenter_name' => $row['comment_author_name'],
            'commenter_email' => $row['comment_author_email'],
            'comment_text' => $row['comment_content'],
            'created_at' => $row['created_at'],
            'status' => $row['status']
        ];
        $comments[] = $comment;
    }
} else {
    $message = "Error fetching comments: " . $connection->error;
    $message_type = "error";
}

// IMPORTANT: Close the connection at the very end of the script
// after all database operations.
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Blog Comments</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Absolute path to style.css -->
    <style>
        /* ... (your existing CSS for manage_comments.php) ... */
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .header-bar {
            background: #2c3e50;
            color: #fff;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .header-bar h1 {
            margin: 0;
            font-size: 1.8em;
        }
        .header-bar .admin-info {
            font-size: 1.1em;
        }
        .header-bar .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s ease;
        }
        .header-bar .logout-btn:hover {
            background: #c0392b;
        }
        .container {
            flex-grow: 1;
            padding: 40px 20px;
            max-width: 1200px;
            margin: 20px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .page-title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 2.2em;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .comment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .comment-table th, .comment-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        .comment-table th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        .comment-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .comment-table tr:hover {
            background-color: #f1f1f1;
        }
        .comment-table .actions {
            text-align: center;
            white-space: nowrap;
        }
        .comment-table .action-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            margin: 0 3px;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .approve-btn {
            background: #28a745;
            color: white;
        }
        .approve-btn:hover {
            background: #218838;
        }
        .reject-btn {
            background: #ffc107;
            color: #333;
        }
        .reject-btn:hover {
            background: #e0a800;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        .delete-btn:hover {
            background: #c82333;
        }
        .status-pending {
            color: #e67e22;
            font-weight: bold;
        }
        .status-approved {
            color: #28a745;
            font-weight: bold;
        }
        .status-rejected {
            color: #dc3545;
            font-weight: bold;
        }
        @media (max-width: 768px) {
            .comment-table, .comment-table tbody, .comment-table tr, .comment-table th, .comment-table td {
                display: block;
            }
            .comment-table thead {
                display: none;
            }
            .comment-table tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            }
            .comment-table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            .comment-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: calc(50% - 20px);
                text-align: left;
                font-weight: bold;
                color: #555;
            }
            .comment-table .actions {
                text-align: left;
                padding-left: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="header-bar">
        <h1>Admin Panel</h1>
        <div class="admin-info">
            Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"] ?? 'Administrator'); ?>!
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2 class="page-title">Manage Blog Comments</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($comments)): ?>
            <p style="text-align: center; color: #777; padding: 50px;">No blog comments found.</p>
        <?php else: ?>
            <table class="comment-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comments as $comment): ?>
                        <tr>
                            <td data-label="ID"><?php echo htmlspecialchars($comment['comment_id']); ?></td>
                            <td data-label="Name"><?php echo htmlspecialchars($comment['commenter_name']); ?></td>
                            <td data-label="Email"><?php echo htmlspecialchars($comment['commenter_email']); ?></td>
                            <td data-label="Comment"><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></td>
                            <td data-label="Date"><?php echo date('Y-m-d H:i', strtotime($comment['created_at'])); ?></td>
                            <td data-label="Status" class="status-<?php echo htmlspecialchars($comment['status']); ?>">
                                <?php echo ucfirst(htmlspecialchars($comment['status'])); ?>
                            </td>
                            <td data-label="Actions" class="actions">
                                <form method="POST" style="display: inline-block;">
                                    <input type="hidden" name="comment_id" value="<?php echo htmlspecialchars($comment['comment_id']); ?>">
                                    <?php if (isset($comment['status']) && ($comment['status'] === 'pending' || $comment['status'] === 'rejected')): ?>
                                        <button type="submit" name="action" value="approve" class="action-btn approve-btn">Approve</button>
                                    <?php endif; ?>
                                    <?php if (isset($comment['status']) && ($comment['status'] === 'pending' || $comment['status'] === 'approved')): ?>
                                        <button type="submit" name="action" value="reject" class="action-btn reject-btn">Reject</button>
                                    <?php endif; ?>
                                    <button type="submit" name="action" value="delete" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this comment?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
// IMPORTANT: Close the connection at the very end of the script
if (isset($connection) && $connection instanceof mysqli) {
    $connection->close();
}
?>