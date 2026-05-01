<?php
    session_start();
    if(isset($_SESSION["user_logged_in"]) && $_SESSION["user_logged_in"] == "yes"){
        header ("Location: http://localhost/Project/student_profile.php");
        return 0;
    }
?>

<html>
    <head>
        <title>Login Form</title>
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
            gap: 20px;
            }
            label {
            font-size: 1.2em;
            color: #000000;
            font-weight: 600;
            margin-bottom: 5px;
            text-align: left;
            }
            input[type="text"],
            input[type="password"] {
            padding: 12px;
            border: 1px solid #000000;
            border-radius: 7px;
            font-size: 1em;
            background: #f7f7f7;
            transition: border 0.2s;
            }
            input[type="text"]:focus,
            input[type="password"]:focus {
            border: 1.5px solid #4e54c8;
            outline: none;
            background: #eef2fb;
            }
            input[type="submit"] {
            background: linear-gradient(90deg, #4e54c8 0%, #8f94fb 100%);
            color: #fff;
            border: none;
            border-radius: 90px;
            padding: 10px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            margin-top: 20px;
            }
            input[type="submit"]:hover {
            background: linear-gradient(90deg, #f30808 0%, #0915ff 100%);
            transform: translateY(-2px) scale(1.03);
            }
             body { 
            background: rgb(235, 234, 234);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0px;
            padding: 0px;
            background-image: linear-gradient(rgba(4, 9, 30, 0.7), rgba(4, 9, 30, 0.7)), url(images/about.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            }
            .remember-me {
            display: block;
            text-align: center; 
            margin-top: 10px;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h1>Login</h1>
            
            <?php if(isset($_GET["error"])):?>
            <?php $errorCode = $_GET["error"];?>
            <?php if($errorCode):?>
                <h4 style="color: red;">Invalid Username or Password</h4>
            <?php endif;?>
        <?php endif;?>

            <form method="post" action="http://localhost/Project/auth/login_data_received.php">
                <label for = "username">User Name/Email</label>
                <input type = "text" name = "username" id = "username" required />

                <label for = "password">Password</label>
                <input type = "password" name = "password" id = "password" required />
                
                <input type="submit" value="Login" />

                <div class="remember-me">
                <input type = "checkbox" name = "remember_me"/>
                <label>Remember Me</label>
                </div>

                <label style="text-align: center; margin-top: 10px;">Don't have an account <a href="sign_up.php">Sign Up</a></label>
            </form>
        </div>
    </body>
</html>