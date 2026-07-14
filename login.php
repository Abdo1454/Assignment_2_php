<?php
session_start();

$email = trim($_POST["email"]);
$password = trim($_POST["password"]);

if (empty($email)) {
    $_SESSION["error"] = "Enter your email";
    header("Location: account.php");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["error"] = "Invalid email";
    header("Location: account.php");
    exit();
}

if (empty($password)) {
    $_SESSION["error"] = "Enter your password";
    header("Location: account.php");
    exit();
}

$_SESSION["email"] = $email;
$_SESSION["password"] = $password;

header("Location: products.php");
exit();
?>