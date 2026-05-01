<?php
session_start();

// Path to db_connection.php: Go up one directory (from student/) then into 'includes'
include '../includes/db_connection.php';

// Check if the user is logged in, otherwise redirect to login page (absolute path)
if (!isset($_SESSION["user_name"]) || !isset($_SESSION["user_email"])) {
    header("Location: http://localhost/Project/login.php");
    exit();
}

$student_id = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : "N/A";
$student_data = [];
$pending_edit_data = null; // To store pending changes if any

// --- Fetch Current Student Data for Display ---
$fetch_query = "SELECT ID, Name, Email, DateOfBirth, Gender, ContactNumber, Address, CourseProgram FROM students WHERE ID = ?";
$stmt_fetch = $connection->prepare($fetch_query);
$stmt_fetch->bind_param("i", $student_id);
$stmt_fetch->execute();
$result_fetch = $stmt_fetch->get_result();
if ($result_fetch->num_rows > 0) {
    $student_data = $result_fetch->fetch_assoc();
}
$stmt_fetch->close();

// --- Check for Pending Edits ---
// CORRECTED: Changed 'id' to 'edit_id'
$fetch_pending_query = "SELECT `proposed_data` FROM pending_student_edits WHERE student_id = ? AND status = 'pending'";
$stmt_fetch_pending = $connection->prepare($fetch_pending_query);
$stmt_fetch_pending->bind_param("i", $student_id);
$stmt_fetch_pending->execute();
$result_pending = $stmt_fetch_pending->get_result();
if ($result_pending->num_rows > 0) {
    $row_pending = $result_pending->fetch_assoc();
    $pending_edit_data = json_decode($row_pending['proposed_data'], true); // Decode JSON
}
$stmt_fetch_pending->close();

$connection->close(); // Close connection after fetching data

$full_name = $student_data['Name'] ?? $_SESSION["user_name"] ?? 'N/A';
$email = $student_data['Email'] ?? $_SESSION["user_email"] ?? 'N/A';
$date_of_birth = $student_data['DateOfBirth'] ?? 'N/A';
$gender = $student_data['Gender'] ?? 'N/A';
$contact_number = $student_data['ContactNumber'] ?? 'N/A';
$address = $student_data['Address'] ?? 'N/A';
$course_program = $student_data['CourseProgram'] ?? 'Not Specified';

// Retrieve and clear session message
$message = $_SESSION['profile_message'] ?? '';
$message_type = $_SESSION['profile_message_type'] ?? '';
unset($_SESSION['profile_message']);
unset($_SESSION['profile_message_type']);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <link rel="stylesheet" href="http://localhost/Project/style.css"> <!-- Link to your main style.css -->
    <style>
        /* ... (your existing CSS styles for student_profile.php) ... */
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        .page_name {
            text-align: center;
            color: #2c3e50;
            margin-top: 30px;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        .welcome_message {
            text-align: center;
            color: #34495e;
            margin-bottom: 30px;
            font-size: 1.5em;
        }
        .profile_container {
            background: #fff;
            max-width: 800px;
            width: 90%;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(44,62,80,0.1);
            padding: 30px 40px;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: space-between;
        }
        .profile_section {
            flex: 1 1 45%;
            min-width: 280px;
        }
        .profile_section h3 {
            color: #2980b9;
            margin-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 8px;
        }
        .profile_section p {
            font-size: 16px;
            margin: 12px 0;
            line-height: 1.5;
        }
        .profile_section strong {
            color: #555;
        }
        .btn {
            display: inline-block;
            margin-right: 15px;
            margin-top: 15px;
            padding: 10px 22px;
            background: #2980b9;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #1c5980;
        }
        .btn-logout {
            background: #e74c3c;
        }
        .btn-logout:hover {
            background: #c0392b;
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
        .pending-message-display {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .profile_section {
                flex: 1 1 100%;
            }
            .profile_container {
                padding: 20px 25px;
            }
        }
    </style>
</head>
<body>
    <h1 class="page_name">Student Profile</h1>
    <h2 class="welcome_message">Welcome <?php echo htmlspecialchars($full_name);?> to your Profile!</h2>

    <div class="profile_container">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($pending_edit_data): ?>
            <div class="pending-message-display">
                <p>You have a pending profile update request. Your profile will be updated once an administrator approves it.</p>
                <p><strong>Proposed Changes (awaiting approval):</strong></p>
                <ul>
                    <?php
                    // Display proposed changes from pending_edit_data
                    foreach ($pending_edit_data as $key => $value) {
                        // Only show if the proposed value is different from the current value
                        if (isset($student_data[$key]) && $student_data[$key] !== $value) {
                            echo "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($value) . " (Current: " . htmlspecialchars($student_data[$key]) . ")</li>";
                        } else if (!isset($student_data[$key])) {
                             echo "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($value) . "</li>";
                        }
                    }
                    ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="profile_section profile_info">
            <h3>Personal Information</h3>
            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student_id); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($date_of_birth); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($gender); ?></p>
        </div>
        <div class="profile_section profile_academic">
            <h3>Academic Information</h3>
            <p><strong>Program/Course:</strong> <?php echo htmlspecialchars($course_program); ?></p>
            <p><strong>Enrollment Date:</strong> N/A</p> <!-- Enrollment date is not in your current DB schema for students -->
        </div>
        <div class="profile_section profile_contact">
            <h3>Contact Details</h3>
            <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($contact_number); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
        </div>
        <div class="profile_section profile_actions">
            <h3>Account Actions</h3>
            <!-- Link to edit_profile.php (relative path within 'student/' folder) -->
            <a href="edit_profile.php" class="btn">Edit Profile</a>
            <!-- Link to logout.php (absolute path) -->
            <a href="http://localhost/Project/logout.php" class="btn btn-logout">Logout</a>
        </div>
    </div>
</body>
</html>