<html>
    <head>
        <title>Sign Up Form</title>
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
            width: 450px;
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
            color: #000000;
            font-weight: 600;
            margin-bottom: 1px;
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
            .terms_conditions {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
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
        </style>
    </head>
    <body>
        <div class="login-container">
            <h1>Sign Up</h1>

            <?php if(isset($_GET["error"])):?>
            <?php $errorCode = $_GET["error"];?>
            <?php if($errorCode):?>
                <h4 style="color: red;">Error while Sign Up! Please Try Again</h4>
            <?php endif;?>
        <?php endif;?>

            <form method="post" action="http://localhost/Project/auth/sign_up_data_received.php">
                <label for = "username">User Name</label>
                <input type = "text" name = "username" id = "username" required />

                <label for = "email">Email</label>
                <input type = "text" name = "email" id = "email" required />

                <label for = "password">Password</label>
                <input type = "password" name = "password" id = "password" required />

                <div class="terms_conditions">
                <input type = "checkbox" name = "terms" id = "terms" required />
                <label for = "terms" style="margin-left: 5px;">I agree to the <a href="Terms&Conditions.php">terms&conditions</a></label>
                </div>
                
                <input type="submit" value="Sign Up" />

                <label style="text-align: center; margin-top: 10px;">Already have an account <a href="login.php">Login in</a></label>
            </form>
        </div>
    </body>
</html>