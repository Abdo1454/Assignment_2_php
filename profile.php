<?php
session_start();

$username = trim($_POST["username"]);
$password = trim($_POST["password"]);
$email = trim($_POST["email"]);
$phone = trim($_POST["phone"]);
$facebook = trim($_POST["facebook"]);
$twitter = trim($_POST["twitter"]);
$instagram = trim($_POST["instagram"]);

if (empty($username)) {
    $_SESSION["error"] = "Enter username";
    header("Location: account.php");
    exit();
}

if (strlen($password) < 8) {
    $_SESSION["error"] = "Password must be at least 8 characters";
    header("Location: account.php");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["error"] = "Invalid email";
    header("Location: account.php");
    exit();
}

if (!preg_match("/^[0-9]{11}$/", $phone)) {
    $_SESSION["error"] = "Invalid phone number";
    header("Location: account.php");
    exit();
}

if (!filter_var($instagram, FILTER_VALIDATE_URL)) {
    $_SESSION["error"] = "Invalid Instagram URL";
    header("Location: account.php");
    exit();
}

$_SESSION["username"] = $username;
$_SESSION["password"] = $password;
$_SESSION["email"] = $email;
$_SESSION["phone"] = $phone;
$_SESSION["facebook"] = $facebook;
$_SESSION["twitter"] = $twitter;
$_SESSION["instagram"] = $instagram;

header("Location: index.php");
exit();