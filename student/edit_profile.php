<?php
session_start(); // Start the session

// Corrected path: Go up one directory (..) from 'student/' then into 'includes'
include '../includes/db_connection.php';

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION["user_id"])) {
    // Redirect to the login page in the root 'Project' directory
    header("Location: http://localhost/Project/login.php");
    exit();
}

$student_id = $_SESSION["user_id"];
$message = '';
$message_type = '';

// --- Handle Form Submission (if POST request) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $full_name = $connection->real_escape_string($_POST['full_name'] ?? '');
    $email = $connection->real_escape_string($_POST['email'] ?? '');
    $date_of_birth = $connection->real_escape_string($_POST['date_of_birth'] ?? '');
    $gender = $connection->real_escape_string($_POST['gender'] ?? '');
    $contact_number = $connection->real_escape_string($_POST['contact_number'] ?? '');
    $address = $connection->real_escape_string($_POST['address'] ?? '');
    $course_program = $connection->real_escape_string($_POST['course_program'] ?? '');

    // Create an associative array of the proposed new data
    $proposed_data = [
        'Name' => $full_name,
        'Email' => $email,
        'DateOfBirth' => $date_of_birth,
        'Gender' => $gender,
        'ContactNumber' => $contact_number,
        'Address' => $address,
        'CourseProgram' => $course_program
    ];

    // Convert the array to a JSON string
    $proposed_data_json = json_encode($proposed_data);

    // Check if there's already a pending edit for this student
    $check_query = "SELECT edit_id FROM pending_student_edits WHERE student_id = ? AND status = 'pending'";
    $stmt_check = $connection->prepare($check_query);
    $stmt_check->bind_param("i", $student_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        // If a pending edit exists, update it
        $row = $result_check->fetch_assoc();
        $pending_edit_id = $row['edit_id'];
        $update_query = "UPDATE pending_student_edits SET `proposed_data` = ?, created_at = CURRENT_TIMESTAMP WHERE edit_id = ?";
        $stmt_update = $connection->prepare($update_query);
        $stmt_update->bind_param("si", $proposed_data_json, $pending_edit_id);

        if ($stmt_update->execute()) {
            $_SESSION['profile_message'] = "Your profile update request has been updated and is awaiting admin approval.";
            $_SESSION['profile_message_type'] = "success";
            header("Location: student_profile.php"); // Redirect to student profile
            exit();
        } else {
            $message = "Error updating your profile request: " . $stmt_update->error;
            $message_type = "error";
        }
        $stmt_update->close();
    } else {
        // If no pending edit exists, insert a new one
        $insert_query = "INSERT INTO pending_student_edits (student_id, `proposed_data`, status) VALUES (?, ?, 'pending')";
        $stmt_insert = $connection->prepare($insert_query);
        $stmt_insert->bind_param("is", $student_id, $proposed_data_json);

        if ($stmt_insert->execute()) {
            $_SESSION['profile_message'] = "Your profile update request has been submitted and is awaiting admin approval.";
            $_SESSION['profile_message_type'] = "success";
            header("Location: student_profile.php"); // Redirect to student profile
            exit();
        } else {
            $message = "Error submitting your profile request: " . $stmt_insert->error;
            $message_type = "error";
        }
        $stmt_insert->close();
    }
    $stmt_check->close();
    // Removed: // No redirect here, so the form can display the message
}

// --- Fetch Current Student Data for the Form ---
$current_student_data = [];
$fetch_current_query = "SELECT Name, Email, DateOfBirth, Gender, ContactNumber, Address, CourseProgram FROM students WHERE ID = ?";
$stmt_fetch_current = $connection->prepare($fetch_current_query);
$stmt_fetch_current->bind_param("i", $student_id);
$stmt_fetch_current->execute();
$result_current = $stmt_fetch_current->get_result();
if ($result_current->num_rows > 0) {
    $current_student_data = $result_current->fetch_assoc();
}
$stmt_fetch_current->close();

// --- Fetch Pending Edit Data (if any) ---
$pending_edit_data = null;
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

$connection->close(); // Close connection after all queries are done
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your main style.css -->
    <style>
        /* Specific styles for the edit profile page */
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
        .page_title {
            text-align: center;
            color: #2c3e50;
            margin-top: 30px;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        .edit_container {
            background: #fff;
            max-width: 700px;
            width: 90%;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(44,62,80,0.1);
            padding: 30px 40px;
        }
        .edit_container h3 {
            color: #2980b9;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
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
            width: calc(100% - 20px); /* Adjust for padding */
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box; /* Include padding in width */
        }
        .form-actions {
            margin-top: 30px;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: #2980b9;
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
            background: #1c5980;
        }
        .btn-cancel {
            background: #6c757d; /* Grey for cancel */
        }
        .btn-cancel:hover {
            background: #5a6268;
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
        .pending-message {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Responsive adjustments */
        @media (max-width: 600px) {
            .edit_container {
                padding: 20px;
            }
            .form-group input[type="text"],
            .form-group input[type="email"],
            .form-group input[type="date"],
            .form-group input[type="tel"],
            .form-group select {
                width: 100%;
            }
            .btn {
                width: 100%;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <h1 class="page_title">Edit Profile</h1>

    <div class="edit_container">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($pending_edit_data): ?>
            <div class="pending-message">
                <p>You have a pending profile update request. Your current profile won't change until an administrator approves it.</p>
                <p><strong>Proposed Changes:</strong></p>
                <ul>
                    <?php
                    foreach ($pending_edit_data as $key => $value) {
                        // Only show if the proposed value is different from the current value
                        if (isset($current_student_data[$key]) && $current_student_data[$key] !== $value) {
                            echo "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($value) . " (Current: " . htmlspecialchars($current_student_data[$key]) . ")</li>";
                        } else if (!isset($current_student_data[$key])) {
                             echo "<li><strong>" . htmlspecialchars($key) . ":</strong> " . htmlspecialchars($value) . "</li>";
                        }
                    }
                    ?>
                </ul>
            </div>
        <?php endif; ?>

        <h3>Update Your Information</h3>
        <form action="edit_profile.php" method="POST">
            <div class="form-group">
                <label for="full_name">Full Name:</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?php echo htmlspecialchars($current_student_data['Name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($current_student_data['Email'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth:</label>
                <input type="date" id="date_of_birth" name="date_of_birth"
                       value="<?php echo htmlspecialchars($current_student_data['DateOfBirth'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" <?php echo (isset($current_student_data['Gender']) && $current_student_data['Gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo (isset($current_student_data['Gender']) && $current_student_data['Gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo (isset($current_student_data['Gender']) && $current_student_data['Gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="contact_number">Contact Number:</label>
                <input type="tel" id="contact_number" name="contact_number"
                       value="<?php echo htmlspecialchars($current_student_data['ContactNumber'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="address"
                       value="<?php echo htmlspecialchars($current_student_data['Address'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="course_program">Course/Program:</label>
                <input type="text" id="course_program" name="course_program"
                       value="<?php echo htmlspecialchars($current_student_data['CourseProgram'] ?? ''); ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Submit Changes</button>
                <!-- This path is correct as it's relative to the current file within the 'student' folder -->
                <a href="student_profile.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>