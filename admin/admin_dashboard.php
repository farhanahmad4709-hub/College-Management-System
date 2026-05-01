<?php
session_start();

// Path to db_connection.php: Go up one directory (from admin/) then into 'includes'
include '../includes/db_connection.php';

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== "yes") {
    header("Location: http://localhost/Project/admin_login.php"); // Absolute path for admin login
    exit();
}

$admin_name = $_SESSION["admin_name"] ?? 'Administrator';
$admin_id = $_SESSION["admin_id"] ?? '';

$pending_edits_count = 0;
// Note: approve_edits.php is in 'auth/' folder, so the query should not be affected by admin/ path
$query_pending_edits = "SELECT COUNT(*) AS count FROM pending_student_edits WHERE status = 'pending'";
$result_pending_edits = $connection->query($query_pending_edits);
if ($result_pending_edits) {
    $row = $result_pending_edits->fetch_assoc();
    $pending_edits_count = $row['count'];
}

$pending_comments_count = 0;
// Note: manage_comments.php is in 'admin/' folder, but the table is direct
$query_pending_comments = "SELECT COUNT(*) AS count FROM blog_comments WHERE status = 'pending'";
$result_pending_comments = $connection->query($query_pending_comments);
if ($result_pending_comments) {
    $row = $result_pending_comments->fetch_assoc();
    $pending_comments_count = $row['count'];
}

$connection->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Absolute path to style.css -->
    <style>
        /* ... (your existing CSS for admin_dashboard.php) ... */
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
        .dashboard-container {
            flex-grow: 1;
            padding: 40px 20px;
            max-width: 1200px;
            margin: 20px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .welcome-message {
            text-align: center;
            color: #2980b9;
            margin-bottom: 40px;
            font-size: 2em;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            justify-content: center;
        }
        .dashboard-card {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .dashboard-card h3 {
            color: #34495e;
            margin-bottom: 15px;
            font-size: 1.5em;
        }
        .dashboard-card p {
            color: #555;
            font-size: 1em;
            margin-bottom: 20px;
        }
        .dashboard-card .card-link {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .dashboard-card .card-link:hover {
            background: #2980b9;
        }
        .pending-count {
            font-size: 1.8em;
            font-weight: bold;
            color: #e67e22;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header-bar">
        <h1>Admin Panel</h1>
        <div class="admin-info">
            Welcome, <?php echo htmlspecialchars($admin_name); ?>!
            <a href="http://localhost/Project/admin/admin_logout.php" class="logout-btn">Logout</a> <!-- Relative path within admin folder -->
        </div>
    </div>

    <div class="dashboard-container">
        <h2 class="welcome-message">Welcome to Your Dashboard</h2>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Manage Students</h3>
                <p>View, add, edit, or delete student accounts and information.</p>
                <a href="manage_students.php" class="card-link">Go to Student Management</a> <!-- Relative path within admin folder -->
            </div>

            <div class="dashboard-card">
                <h3>Approve Student Profile Edits</h3>
                <p>Review and approve pending profile changes requested by students.</p>
                <p class="pending-count">
                    <?php echo $pending_edits_count; ?> Pending Request<?php echo ($pending_edits_count !== 1) ? 's' : ''; ?>
                </p>
                <a href="http://localhost/Project/auth/approve_edits.php" class="card-link">Review Edits</a> <!-- Absolute path to auth folder -->
            </div>

            <div class="dashboard-card">
                <h3>Manage Blog Comments</h3>
                <p>Approve, reject, or delete comments submitted on the college blog.</p>
                <p class="pending-count">
                    <?php echo $pending_comments_count; ?> Pending Comment<?php echo ($pending_comments_count !== 1) ? 's' : ''; ?>
                </p>
                <a href="manage_comments.php" class="card-link">Manage Comments</a> <!-- Relative path within admin folder -->
            </div>

            <div class="dashboard-card">
                <h3>Manage Announcements</h3>
                <p>Post new announcements or edit/delete existing ones for the college website.</p>
                <a href="manage_announcements.php" class="card-link">Go to Announcements</a> <!-- Relative path within admin folder -->
                <a href="add_announcement.php" class="card-link" style="margin-top:10px; background-color:#28a745;">Post New</a> <!-- Relative path within admin folder -->
            </div>
        </div>
    </div>
</body>
</html>