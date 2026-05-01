<?php
session_start();

unset($_SESSION["admin_logged_in"]);
unset($_SESSION["admin_id"]);
unset($_SESSION["admin_name"]);
unset($_SESSION["admin_email"]);

session_destroy();

header("Location: http://localhost/Project/admin/admin_login.php"); // Absolute path
exit();
?>