<?php
session_start();

// Hardcoded credentials
$valid_user = "admin";
$valid_pass = "1234";

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === $valid_user && $password === $valid_pass) {
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
    exit();
} else {
    echo "Invalid login. <a href='login.php'>Try again</a>";
}
?>