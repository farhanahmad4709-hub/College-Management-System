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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $connection->real_escape_string(trim($_POST['title'] ?? ''));
    $content = $connection->real_escape_string(trim($_POST['content'] ?? ''));
    $posted_by_admin_id = $_SESSION['admin_id'] ?? null;

    if (empty($title) || empty($content)) {
        $message = "Title and Content cannot be empty.";
        $message_type = "error";
    } else {
        $insert_query = "INSERT INTO announcements (title, content, posted_by_admin_id) VALUES (?, ?, ?)";
        $stmt = $connection->prepare($insert_query);
        $stmt->bind_param("ssi", $title, $content, $posted_by_admin_id);

        if ($stmt->execute()) {
            $message = "Announcement posted successfully!";
            $message_type = "success";
            $_POST['title'] = ''; // Clear form fields after successful submission
            $_POST['content'] = '';
        } else {
            $message = "Error posting announcement: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
}

// IMPORTANT: Close the connection at the very end of the script
if (isset($connection) && $connection instanceof mysqli) {
    $connection->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post New Announcement</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Absolute path to style.css -->
    <style>
        /* ... (your existing CSS for add_announcement.php) ... */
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
            max-width: 800px;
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
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-group input[type="text"],
        .form-group textarea {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box;
        }
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        .form-actions {
            margin-top: 30px;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1.1em;
            margin: 0 10px;
        }
        .btn:hover {
            background: #2980b9;
        }
        .btn-cancel {
            background: #6c757d;
        }
        .btn-cancel:hover {
            background: #5a6268;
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
        <h2 class="page-title">Post New Announcement</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="add_announcement.php" method="POST">
            <div class="form-group">
                <label for="title">Announcement Title:</label>
                <input type="text" id="title" name="title"
                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="content">Announcement Content:</label>
                <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Post Announcement</button>
                <a href="admin_dashboard.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>