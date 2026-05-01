<?php
session_start();
// Check if admin is already logged in, redirect to dashboard if true
if (isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"] == "yes") {
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            background: rgb(235, 234, 234);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0px;
            padding: 0px;
        }
        .login-container {
            background: #2e2e2e;
            padding: 40px 30px 30px 30px;
            border-radius: 15px;
            box-shadow: 15px 8px 32px 9px rgba(31, 38, 135, 0.2);
            min-width: 350px;
            text-align: center;
        }
        h1 {
            color: #4e54c8;
            font-size: 2.5em;
            margin-bottom: 40px;
            letter-spacing: 1px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        label {
            font-size: 1.2em;
            color: #bbb;
            text-align: left;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            padding: 12px;
            border: 1px solid #444;
            border-radius: 8px;
            background-color: #3a3a3a;
            color: #eee;
            font-size: 1em;
            box-sizing: border-box; /* Ensures padding doesn't increase width */
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #4e54c8;
            outline: none;
            box-shadow: 0 0 8px rgba(78, 84, 200, 0.5);
        }
        input[type="submit"] {
            background: linear-gradient(45deg, #4e54c8, #8f94fb);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            margin-top: 20px;
        }
        input[type="submit"]:hover {
            background: linear-gradient(45deg, #8f94fb, #4e54c8);
            transform: translateY(-2px);
        }
        .error-message {
            color: red;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Admin Login</h1>

        <?php
        if (isset($_GET["error"])) {
            echo '<p class="error-message">Invalid Email or Password!</p>';
        }
        ?>

        <form method="post" action="http://localhost/Project/auth/login_data_received_admin.php">
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" required />

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required />

            <input type="submit" value="Login" />
        </form>
    </div>
</body>
</html>