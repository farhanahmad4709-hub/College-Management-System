<?php 
    session_start();

    $_SESSION["user_logged_in"] = "no";
    if(isset($_COOKIE["remember_me"])){
        $timestamp = time();
        $expiry = $timestamp - 1000;
        setcookie("remember_me", "remember_me_delete", $expiry, "/"); // Delete the cookie
    }
    header ("Location: login.php");
    
?>