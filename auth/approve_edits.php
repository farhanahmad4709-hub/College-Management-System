<?php
session_start();

// CORRECTED PATH: Go up one directory (..) then into 'includes'
include '../includes/db_connection.php';

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== "yes") {
    header("Location: http://localhost/Project/admin/admin_login.php"); // Absolute path
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $edit_id = $connection->real_escape_string($_POST['edit_id'] ?? '');
    $action = $_POST['action'];

    if (!empty($edit_id) && is_numeric($edit_id)) {
        // CORRECTED: Changed 'id' to 'edit_id' in SELECT query
        $fetch_edit_query = "SELECT student_id, proposed_data FROM pending_student_edits WHERE edit_id = ? AND status = 'pending'";
        $stmt_fetch_edit = $connection->prepare($fetch_edit_query);
        $stmt_fetch_edit->bind_param("i", $edit_id);
        $stmt_fetch_edit->execute();
        $result_edit = $stmt_fetch_edit->get_result();

        if ($result_edit->num_rows > 0) {
            $edit_data = $result_edit->fetch_assoc();
            $student_id_to_update = $edit_data['student_id'];
            $proposed_data = json_decode($edit_data['proposed_data'], true);

            if ($action === 'approve') {
                $update_fields = [];
                $update_values = [];
                $types = '';

                foreach ($proposed_data as $key => $value) {
                    // Ensure column names are properly quoted if they might contain special characters or be reserved words
                    $update_fields[] = "`" . $key . "` = ?";
                    $update_values[] = $value;
                    $types .= 's';
                }

                if (!empty($update_fields)) {
                    $update_student_query = "UPDATE students SET " . implode(', ', $update_fields) . " WHERE ID = ?";
                    $stmt_update_student = $connection->prepare($update_student_query);

                    $update_values[] = $student_id_to_update;
                    $types .= 'i';

                    $stmt_update_student->bind_param($types, ...$update_values);

                    if ($stmt_update_student->execute()) {
                        // CORRECTED: Changed 'id' to 'edit_id' in UPDATE query and 'created_at' to 'requested_at'
                        $update_pending_status = "UPDATE pending_student_edits SET status = 'approved', requested_at = CURRENT_TIMESTAMP WHERE edit_id = ?";
                        $stmt_update_pending = $connection->prepare($update_pending_status);
                        $stmt_update_pending->bind_param("i", $edit_id);
                        $stmt_update_pending->execute();
                        $stmt_update_pending->close();

                        $message = "Student profile updated and request approved successfully!";
                        $message_type = "success";
                    } else {
                        $message = "Error updating student profile: " . $stmt_update_student->error;
                        $message_type = "error";
                    }
                    $stmt_update_student->close();
                } else {
                    $message = "No valid data to update.";
                    $message_type = "error";
                }

            } elseif ($action === 'reject') {
                // CORRECTED: Changed 'id' to 'edit_id' in UPDATE query and 'created_at' to 'requested_at'
                $update_pending_status = "UPDATE pending_student_edits SET status = 'rejected', requested_at = CURRENT_TIMESTAMP WHERE edit_id = ?";
                $stmt_update_pending = $connection->prepare($update_pending_status);
                $stmt_update_pending->bind_param("i", $edit_id);
                if ($stmt_update_pending->execute()) {
                    $message = "Student profile edit request rejected.";
                    $message_type = "success";
                } else {
                    $message = "Error rejecting request: " . $stmt_update_pending->error;
                    $message_type = "error";
                }
                $stmt_update_pending->close();
            } elseif ($action === 'delete') { // Added delete action for pending edits
                // CORRECTED: Changed 'id' to 'edit_id' in DELETE query
                $delete_query = "DELETE FROM pending_student_edits WHERE edit_id = ?";
                $stmt_delete = $connection->prepare($delete_query);
                $stmt_delete->bind_param("i", $edit_id);
                if ($stmt_delete->execute()) {
                    $message = "Student profile edit request deleted.";
                    $message_type = "success";
                } else {
                    $message = "Error deleting request: " . $stmt_delete->error;
                    $message_type = "error";
                }
                $stmt_delete->close();
            }
        } else {
            $message = "Pending edit not found or already processed.";
            $message_type = "error";
        }
        $stmt_fetch_edit->close();
    } else {
        $message = "Invalid request ID.";
        $message_type = "error";
    }
}

$pending_edits = [];
// CORRECTED: Changed 'p.id' to 'p.edit_id' in SELECT query and 'created_at' to 'requested_at'
// Also, explicitly select 'status' to ensure it's always available in the $edit array
$query_pending_edits = "
    SELECT p.edit_id, p.student_id, p.proposed_data, p.status, s.Name AS current_name, s.Email AS current_email
    FROM pending_student_edits p
    JOIN students s ON p.student_id = s.ID
    WHERE p.status = 'pending'
    ORDER BY p.requested_at ASC";
$result_pending_edits = $connection->query($query_pending_edits);

if ($result_pending_edits) {
    while ($row = $result_pending_edits->fetch_assoc()) {
        $row['proposed_data'] = json_decode($row['proposed_data'], true);
        $pending_edits[] = $row;
    }
} else {
    $message = "Error fetching pending edits: " . $connection->error;
    $message_type = "error";
}

// IMPORTANT: Move $connection->close() to the very end of the script
// after all database operations, including the loop for displaying pending edits.
// This ensures the $connection object is still active when needed.
// $connection->close(); // REMOVED from here
?>

<!DOCTYPE html>
<html>
<head>
    <title>Approve Student Edits</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Absolute path to style.css -->
    <style>
        /* ... (your existing CSS for approve_edits.php) ... */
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
            max-width: 1000px;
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
            border: 1px solid #c3e6cb; /* Corrected border thickness */
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .no-requests {
            text-align: center;
            color: #777;
            font-size: 1.2em;
            padding: 50px;
        }
        .edit-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 25px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            background-color: #fdfdfd;
        }
        .edit-card h4 {
            color: #2980b9;
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.3em;
        }
        .edit-card p {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        .edit-card strong {
            color: #333;
        }
        .changes-list {
            list-style: none;
            padding: 0;
            margin-top: 10px;
            border-top: 1px dashed #eee;
            padding-top: 10px;
        }
        .changes-list li {
            margin-bottom: 5px;
            color: #555;
        }
        .changes-list li strong {
            color: #000;
        }
        .action-buttons {
            margin-top: 20px;
            text-align: right;
        }
        .action-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            margin-left: 10px;
            transition: background 0.3s ease;
        }
        .action-buttons .approve-btn {
            background: #28a745;
            color: white;
        }
        .action-buttons .approve-btn:hover {
            background: #218838;
        }
        .action-buttons .reject-btn {
            background: #ffc107;
            color: #333;
        }
        .action-buttons .reject-btn:hover {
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
            <a href="http://localhost/Project/admin/admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2 class="page-title">Approve Student Profile Edits</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($pending_edits)): ?>
            <div class="no-requests">
                <p>No pending student profile edit requests at this time.</p>
            </div>
        <?php else: ?>
            <?php foreach ($pending_edits as $edit): ?>
                <div class="edit-card">
                    <h4>Edit Request for Student ID: <?php echo htmlspecialchars($edit['student_id']); ?></h4>
                    <p><strong>Current Name:</strong> <?php echo htmlspecialchars($edit['current_name']); ?></p>
                    <p><strong>Current Email:</strong> <?php echo htmlspecialchars($edit['current_email']); ?></p>

                    <p><strong>Proposed Changes:</strong></p>
                    <ul class="changes-list">
                        <?php
                        // Re-establish connection for this nested query if needed, or pass $connection
                        // IMPORTANT: The $connection object is still open because $connection->close() was moved.
                        // So, you don't need to re-include db_connection.php or re-connect here.
                        $current_student_details = [];
                        $stmt_current_details = $connection->prepare("SELECT Name, Email, DateOfBirth, Gender, ContactNumber, Address, CourseProgram FROM students WHERE ID = ?");
                        $stmt_current_details->bind_param("i", $edit['student_id']);
                        $stmt_current_details->execute();
                        $result_current_details = $stmt_current_details->get_result();
                        if ($result_current_details->num_rows > 0) {
                            $current_student_details = $result_current_details->fetch_assoc();
                        }
                        $stmt_current_details->close();

                        foreach ($edit['proposed_data'] as $key => $value) {
                            $current_value = $current_student_details[$key] ?? 'N/A';
                            // Only show if the proposed value is different from the current value
                            if ($current_value !== $value) {
                                echo "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($value) . " (Current: " . htmlspecialchars($current_value) . ")</li>";
                            }
                        }
                        ?>
                    </ul>

                    <div class="action-buttons">
                        <form method="POST" style="display: inline-block;">
                            <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($edit['edit_id']); ?>">
                            <?php
                            // Defensive check for 'status' key
                            $edit_status = $edit['status'] ?? '';
                            if ($edit_status === 'pending' || $edit_status === 'rejected'): ?>
                                <button type="submit" name="action" value="approve" class="approve-btn">Approve</button>
                            <?php endif; ?>
                            <?php if ($edit_status === 'pending' || $edit_status === 'approved'): ?>
                                <button type="submit" name="action" value="reject" class="reject-btn">Reject</button>
                            <?php endif; ?>
                        </form>
                        <form method="POST" style="display: inline-block;">
                            <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($edit['edit_id']); ?>">
                            <button type="submit" name="action" value="delete" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this request?');">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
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