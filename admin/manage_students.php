<?php
session_start();

// CORRECTED PATH: Go up one directory (..) then into 'includes'
include '../includes/db_connection.php';

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== "yes") {
    header("Location: http://localhost/Project/admin/admin_login.php"); // Absolute path for admin login
    exit();
}

$message = '';
$message_type = '';
$students = [];

$query_students = "SELECT ID, Name, Email, DateOfBirth, Gender, ContactNumber, Address, CourseProgram FROM students ORDER BY Name ASC";
$result_students = $connection->query($query_students);

if ($result_students) {
    while ($row = $result_students->fetch_assoc()) {
        $students[] = $row;
    }
} else {
    $message = "Error fetching students: " . $connection->error;
    $message_type = "error";
}

$connection->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Absolute path to style.css -->
    <style>
        /* ... (your existing CSS for manage_students.php) ... */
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
        .student-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .student-table th, .student-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .student-table th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        .student-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .student-table tr:hover {
            background-color: #f1f1f1;
        }
        .student-table .actions {
            text-align: center;
            white-space: nowrap;
        }
        .student-table .action-btn {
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
        .student-table .edit-btn {
            background: #3498db;
            color: white;
        }
        .student-table .edit-btn:hover {
            background: #2980b9;
        }
        .student-table .delete-btn {
            background: #e74c3c;
            color: white;
        }
        .student-table .delete-btn:hover {
            background: #c0392b;
        }

        @media (max-width: 768px) {
            .student-table, .student-table tbody, .student-table tr, .student-table th, .student-table td {
                display: block;
            }
            .student-table thead {
                display: none;
            }
            .student-table tr {
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            }
            .student-table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            .student-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: calc(50% - 20px);
                text-align: left;
                font-weight: bold;
                color: #555;
            }
            .student-table .actions {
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
        <h2 class="page-title">Manage Students</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($students)): ?>
            <p style="text-align: center; color: #777; padding: 50px;">No students found in the database.</p>
        <?php else: ?>
            <table class="student-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Contact Number</th>
                        <th>Address</th>
                        <th>Course/Program</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td data-label="ID"><?php echo htmlspecialchars($student['ID']); ?></td>
                            <td data-label="Name"><?php echo htmlspecialchars($student['Name']); ?></td>
                            <td data-label="Email"><?php echo htmlspecialchars($student['Email']); ?></td>
                            <td data-label="Date of Birth"><?php echo htmlspecialchars($student['DateOfBirth'] ?? 'N/A'); ?></td>
                            <td data-label="Gender"><?php echo htmlspecialchars($student['Gender'] ?? 'N/A'); ?></td>
                            <td data-label="Contact Number"><?php echo htmlspecialchars($student['ContactNumber'] ?? 'N/A'); ?></td>
                            <td data-label="Address"><?php echo htmlspecialchars($student['Address'] ?? 'N/A'); ?></td>
                            <td data-label="Course/Program"><?php echo htmlspecialchars($student['CourseProgram'] ?? 'N/A'); ?></td>
                            <td data-label="Actions" class="actions">
                                <a href="edit_student.php?id=<?php echo htmlspecialchars($student['ID']); ?>" class="action-btn edit-btn">Edit</a>
                                <a href="delete_student.php?id=<?php echo htmlspecialchars($student['ID']); ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>