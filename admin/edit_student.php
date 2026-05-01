<?php
session_start();

// CORRECTED PATH: Go up one directory (..) then into 'includes'
include '../includes/db_connection.php';

// Defensive check: If connection failed, redirect or show error
if (!isset($connection) || $connection->connect_error) {
    error_log("Database connection failed in edit_student.php: " . ($connection->connect_error ?? 'Connection object not set'));
    header("Location: http://localhost/Project/admin/admin_dashboard.php?message=Database connection error.&type=error");
    exit();
}

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== "yes") {
    header("Location: http://localhost/Project/admin/admin_login.php");
    exit();
}

$message = '';
$message_type = '';
$student_data = [];
$student_id = $_GET['id'] ?? null;

// Handle form submission for updating student
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['student_id'])) {
    $student_id = $connection->real_escape_string($_POST['student_id']);
    $full_name = $connection->real_escape_string(trim($_POST['full_name'] ?? ''));
    $email = $connection->real_escape_string(trim($_POST['email'] ?? ''));
    $date_of_birth = $connection->real_escape_string(trim($_POST['date_of_birth'] ?? ''));
    $gender = $connection->real_escape_string(trim($_POST['gender'] ?? ''));
    $contact_number = $connection->real_escape_string(trim($_POST['contact_number'] ?? ''));
    $address = $connection->real_escape_string(trim($_POST['address'] ?? ''));
    $course_program = $connection->real_escape_string(trim($_POST['course_program'] ?? ''));

    if (empty($full_name) || empty($email)) {
        $message = "Full Name and Email cannot be empty.";
        $message_type = "error";
    } else {
        $update_query = "UPDATE students SET Name = ?, Email = ?, DateOfBirth = ?, Gender = ?, ContactNumber = ?, Address = ?, CourseProgram = ? WHERE ID = ?";
        $stmt = $connection->prepare($update_query);
        $stmt->bind_param("sssssssi", $full_name, $email, $date_of_birth, $gender, $contact_number, $address, $course_program, $student_id);

        if ($stmt->execute()) {
            $message = "Student profile updated successfully!";
            $message_type = "success";
            // Redirect back to manage students after successful update
            header("Location: manage_students.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
            exit();
        } else {
            $message = "Error updating student: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
}

// Fetch student data if ID is provided in GET request
if ($student_id && is_numeric($student_id)) {
    $fetch_query = "SELECT ID, Name, Email, DateOfBirth, Gender, ContactNumber, Address, CourseProgram FROM students WHERE ID = ?";
    $stmt_fetch = $connection->prepare($fetch_query);
    $stmt_fetch->bind_param("i", $student_id);
    $stmt_fetch->execute();
    $result_fetch = $stmt_fetch->get_result();

    if ($result_fetch->num_rows > 0) {
        $student_data = $result_fetch->fetch_assoc();
    } else {
        $message = "Student not found.";
        $message_type = "error";
        $student_id = null; // Invalidate ID if not found
    }
    $stmt_fetch->close();
} else if (!$student_id) {
    $message = "No student ID provided for editing.";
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
    <title>Edit Student</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Absolute path to style.css -->
    <style>
        /* ... (your existing CSS for edit_student.php) ... */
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
            max-width: 700px;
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
        .form-group input[type="email"],
        .form-group input[type="date"],
        .form-group input[type="tel"],
        .form-group select {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box;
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
        <h2 class="page-title">Edit Student Profile</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($student_id && !empty($student_data)): ?>
            <form action="edit_student.php" method="POST">
                <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student_data['ID']); ?>">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name"
                           value="<?php echo htmlspecialchars($student_data['Name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email"
                           value="<?php echo htmlspecialchars($student_data['Email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                           value="<?php echo htmlspecialchars($student_data['DateOfBirth'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="gender">Gender:</label>
                    <select id="gender" name="gender">
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo (isset($student_data['Gender']) && $student_data['Gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo (isset($student_data['Gender']) && $student_data['Gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo (isset($student_data['Gender']) && $student_data['Gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="contact_number">Contact Number:</label>
                    <input type="tel" id="contact_number" name="contact_number"
                           value="<?php echo htmlspecialchars($student_data['ContactNumber'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address"
                           value="<?php echo htmlspecialchars($student_data['Address'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="course_program">Course/Program:</label>
                    <input type="text" id="course_program" name="course_program"
                           value="<?php echo htmlspecialchars($student_data['CourseProgram'] ?? ''); ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Update Student</button>
                    <a href="manage_students.php" class="btn btn-cancel">Cancel</a>
                </div>
            </form>
        <?php else: ?>
            <p style="text-align: center; color: #777; padding: 50px;">
                <?php echo htmlspecialchars($message ?: "Student data could not be loaded."); ?>
            </p>
            <div class="form-actions">
                <a href="manage_students.php" class="btn btn-cancel">Back to Students</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>