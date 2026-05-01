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
$announcements = [];

// Fetch all announcements
$query_announcements = "SELECT id, title, content, created_at FROM announcements ORDER BY created_at DESC";
$result_announcements = $connection->query($query_announcements);

if ($result_announcements) {
    while ($row = $result_announcements->fetch_assoc()) {
        $announcements[] = $row;
    }
} else {
    $message = "Error fetching announcements: " . $connection->error;
    $message_type = "error";
}

// IMPORTANT: Close the connection at the very end of the script
if (isset($connection) && $connection instanceof mysqli) {
    $connection->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Announcements</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Absolute path to style.css -->
    <style>
        /* ... (your existing CSS for manage_announcements.php) ... */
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
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .add-announcement-btn {
            display: block;
            width: fit-content;
            margin: 0 auto 30px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
            font-size: 1.1em;
        }
        .add-announcement-btn:hover {
            background: #2980b9;
        }
        .announcement-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .announcement-table th, .announcement-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        .announcement-table th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        .announcement-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .announcement-table tr:hover {
            background-color: #f1f1f1;
        }
        .announcement-table .actions {
            text-align: center;
            white-space: nowrap;
        }
        .announcement-table .action-btn {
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
        .announcement-table .edit-btn {
            background: #3498db;
            color: white;
        }
        .announcement-table .edit-btn:hover {
            background: #2980b9;
        }
        .announcement-table .delete-btn {
            background: #e74c3c;
            color: white;
        }
        .announcement-table .delete-btn:hover {
            background: #c0392b;
        }

        @media (max-width: 768px) {
            .announcement-table, .announcement-table tbody, .announcement-table tr, .announcement-table th, .announcement-table td {
                display: block;
            }
            .announcement-table thead {
                display: none;
            }
            .announcement-table tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            }
            .announcement-table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            .announcement-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: calc(50% - 20px);
                text-align: left;
                font-weight: bold;
                color: #555;
            }
            .announcement-table .actions {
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
        <h2 class="page-title">Manage Announcements</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <a href="add_announcement.php" class="add-announcement-btn">Add New Announcement</a>

        <?php if (empty($announcements)): ?>
            <p style="text-align: center; color: #777; padding: 50px;">No announcements found.</p>
        <?php else: ?>
            <table class="announcement-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Posted On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($announcements as $announcement): ?>
                        <tr>
                            <td data-label="ID"><?php echo htmlspecialchars($announcement['id']); ?></td>
                            <td data-label="Title"><?php echo htmlspecialchars($announcement['title']); ?></td>
                            <td data-label="Content"><?php echo nl2br(htmlspecialchars(substr($announcement['content'], 0, 100))) . (strlen($announcement['content']) > 100 ? '...' : ''); ?></td>
                            <td data-label="Posted On"><?php echo date('Y-m-d H:i', strtotime($announcement['created_at'])); ?></td>
                            <td data-label="Actions" class="actions">
                                <a href="edit_announcement.php?id=<?php echo htmlspecialchars($announcement['id']); ?>" class="action-btn edit-btn">Edit</a>
                                <a href="delete_announcement.php?id=<?php echo htmlspecialchars($announcement['id']); ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this announcement?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>